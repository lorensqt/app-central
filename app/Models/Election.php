<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Support\Str;

class Election extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'description',
        'status', // draft, active, closed
        'auto_start',
        'start_date',
        'end_date',
    ];

    protected $casts = [
        'auto_start' => 'boolean',
        'start_date' => 'datetime',
        'end_date' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function (Election $election) {
            if (empty($election->slug) && !empty($election->title)) {
                $election->slug = static::generateUniqueSlug($election->title);
            }
        });

        static::updating(function (Election $election) {
            if ($election->isDirty('title') && (empty($election->slug) || $election->isDirty('slug') === false)) {
                $election->slug = static::generateUniqueSlug($election->title, $election->id);
            }
        });
    }

    /**
     * Generate a unique slug for the election.
     */
    public static function generateUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($title) ?: 'election';
        $slug = $baseSlug;
        $counter = 1;

        while (static::where('slug', $slug)->when($ignoreId, fn($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        return $slug;
    }

    /**
     * Route model binding by slug or ID fallback.
     */
    public function resolveRouteBinding($value, $field = null)
    {
        if (is_numeric($value)) {
            return $this->where('id', $value)->first() ?? $this->where('slug', $value)->firstOrFail();
        }

        return $this->where('slug', $value)->first() ?? $this->where('id', $value)->firstOrFail();
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * Get the positions defined for this election.
     */
    public function positions(): HasMany
    {
        return $this->hasMany(ElectionPosition::class)->orderBy('sort_order');
    }

    /**
     * Get the candidates for this election through positions.
     */
    public function candidates(): HasManyThrough
    {
        return $this->hasManyThrough(ElectionCandidate::class, ElectionPosition::class, 'election_id', 'position_id');
    }

    /**
     * Get the voters registered/voted for this election.
     */
    public function voters(): HasMany
    {
        return $this->hasMany(ElectionVoter::class);
    }

    /**
     * Check if a specific user has voted in this election.
     */
    public function hasVoted(int $userId): bool
    {
        return $this->voters()
            ->where('user_id', $userId)
            ->whereNotNull('voted_at')
            ->exists();
    }

    /* ---------------------------------------------------------------------
     |  Lifecycle & Schedule Helpers
     | ------------------------------------------------------------------ */

    /**
     * Determine if voting is currently open and accepting ballots in real-time.
     * Evaluates schedule boundaries and self-heals state transitions on the fly.
     */
    public function isOpenForVoting(): bool
    {
        // If marked closed, voting is permanently sealed
        if ($this->status === 'closed') {
            return false;
        }

        // Self-healing auto-close: If active but end_date has elapsed, close immediately
        if ($this->status === 'active' && $this->end_date && now()->gte($this->end_date)) {
            $this->update(['status' => 'closed']);
            return false;
        }

        // Two-way automated start: If draft and pre-flight checks pass, immediately self-promote to active
        if ($this->status === 'draft' && $this->canAutoStart()) {
            $this->update(['status' => 'active']);
            return true;
        }

        if ($this->status !== 'active') {
            return false;
        }

        if ($this->start_date && now()->lt($this->start_date)) {
            return false;
        }

        if ($this->end_date && now()->gte($this->end_date)) {
            return false;
        }

        return true;
    }

    /**
     * Check if the election has officially concluded.
     * Evaluates true if marked closed OR if active but end_date has elapsed.
     */
    public function isEnded(): bool
    {
        if ($this->status === 'closed') {
            return true;
        }

        if ($this->status === 'active' && $this->end_date && now()->gte($this->end_date)) {
            return true;
        }

        return false;
    }

    /**
     * Check if the election has not started yet (scheduled in the future).
     */
    public function isUpcoming(): bool
    {
        return $this->start_date !== null && now()->lt($this->start_date);
    }

    /**
     * Check if the election is in draft or manually paused by the committee.
     */
    public function isPaused(): bool
    {
        return $this->status === 'draft' && !$this->isUpcoming();
    }

    /**
     * Pre-flight Automated Check:
     * Validates whether a draft election is 100% ready to launch on schedule.
     */
    public function canAutoStart(): bool
    {
        if ($this->status !== 'draft') {
            return false;
        }

        // Auto-start must be enabled (defaults to true)
        if ($this->auto_start === false) {
            return false;
        }

        // Start schedule must be defined and reached
        if (!$this->start_date || now()->lt($this->start_date)) {
            return false;
        }

        // End schedule must not have passed
        if ($this->end_date && now()->gte($this->end_date)) {
            return false;
        }

        // Pre-flight: Must have at least 1 ballot position configured
        if (!$this->positions()->exists()) {
            return false;
        }

        // Pre-flight: Must have at least 1 nominated candidate configured
        if (!$this->candidates()->exists()) {
            return false;
        }

        // Guard against resuming an election that was deliberately paused after voting had already started
        if ($this->voters()->whereNotNull('voted_at')->exists()) {
            return false;
        }

        return true;
    }

    /**
     * Get detailed pre-flight launch readiness diagnostic information.
     */
    public function getLaunchReadinessAttribute(): array
    {
        $hasSchedule = $this->start_date !== null;
        $hasPositions = $this->positions()->exists();
        $hasCandidates = $this->candidates()->exists();
        $autoStart = $this->auto_start !== false;
        $scheduleArrived = $hasSchedule && now()->gte($this->start_date);
        $scheduleExpired = $this->end_date && now()->gte($this->end_date);
        $hasVotes = $this->voters()->whereNotNull('voted_at')->exists();

        $blockingReasons = [];
        if (!$autoStart) {
            $blockingReasons[] = 'Auto-start on schedule is disabled (manual launch only).';
        }
        if (!$hasSchedule) {
            $blockingReasons[] = 'No start schedule configured.';
        }
        if (!$hasPositions) {
            $blockingReasons[] = 'No ballot positions configured.';
        } elseif (!$hasCandidates) {
            $blockingReasons[] = 'No candidates nominated under configured positions.';
        }
        if ($scheduleExpired) {
            $blockingReasons[] = 'Scheduled end time has already elapsed.';
        }
        if ($hasVotes && $this->status === 'draft') {
            $blockingReasons[] = 'Election was manually paused after votes were cast.';
        }

        $isReady = $autoStart && $hasSchedule && $hasPositions && $hasCandidates && !$scheduleExpired && (!$hasVotes || $this->status === 'active');

        return [
            'has_schedule' => $hasSchedule,
            'has_positions' => $hasPositions,
            'has_candidates' => $hasCandidates,
            'auto_start' => $autoStart,
            'schedule_arrived' => $scheduleArrived,
            'schedule_expired' => $scheduleExpired,
            'is_ready' => $isReady,
            'blocking_reasons' => $blockingReasons,
        ];
    }

    /**
     * Provide a clear, human-readable reason why an election is not accepting votes.
     */
    public function votingStatusMessage(): ?string
    {
        if ($this->isOpenForVoting()) {
            return null;
        }

        if ($this->isEnded()) {
            return 'Voting has officially concluded for this election.';
        }

        if ($this->isUpcoming()) {
            return 'Voting has not started yet. The ballot booth opens on ' . $this->start_date->format('M d, Y h:i A') . '.';
        }

        if ($this->status === 'draft') {
            if ($this->start_date && now()->gte($this->start_date)) {
                if (!$this->positions()->exists() || !$this->candidates()->exists()) {
                    return 'Ballot setup is in progress. Positions and candidates are being finalized by the election committee.';
                }
                if ($this->auto_start === false) {
                    return 'This election is scheduled for manual launch by the election committee.';
                }
            }
            return 'This election is currently in draft preparation or has been paused by the election committee.';
        }

        return 'This election is currently not accepting votes.';
    }

    /**
     * Get the formatted schedule date range string.
     */
    public function getFormattedDateRangeAttribute(): string
    {
        if (!$this->start_date && !$this->end_date) {
            return 'No schedule set';
        }

        $startStr = $this->start_date ? $this->start_date->format('M d, Y, h:i A') : 'Open';
        $endStr = $this->end_date ? $this->end_date->format('M d, Y, h:i A') : 'Open';

        return "{$startStr} - {$endStr}";
    }

    /* ---------------------------------------------------------------------
     |  Dashboard query helpers (used by the Elections Dashboard index)
     | ------------------------------------------------------------------ */

    /**
     * Adds `positions_count` and `voters_count`.
     * `voters_count` only counts voters who actually cast a vote (voted_at set),
     * so the card's "Votes Cast" stays accurate even if voters are registered up front.
     */
    public function scopeWithDashboardCounts(Builder $query): Builder
    {
        return $query->withCount([
            'positions',
            'voters' => fn (Builder $q) => $q->whereNotNull('voted_at'),
        ]);
    }

    /**
     * Filter by status. Anything other than draft/active/closed (e.g. "all") is ignored.
     */
    public function scopeFilterStatus(Builder $query, ?string $status): Builder
    {
        return in_array($status, ['draft', 'active', 'closed'], true)
            ? $query->where('status', $status)
            : $query;
    }

    /**
     * Search title and description.
     */
    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        $term = trim((string) $term);
        if ($term === '') {
            return $query;
        }

        // Escape LIKE wildcards so a search for "100%" or "_" behaves literally
        $like = '%' . addcslashes($term, '%_\\') . '%';

        return $query->where(function (Builder $q) use ($like) {
            $q->where('title', 'like', $like)
              ->orWhere('description', 'like', $like);
        });
    }

    /**
     * Sort options used by the dashboard dropdown: latest (default), ending, votes.
     * "votes" needs scopeWithDashboardCounts() applied first.
     */
    public function scopeSortBy(Builder $query, ?string $sort): Builder
    {
        return match ($sort) {
            'ending' => $query->orderByRaw('end_date IS NULL')->orderBy('end_date'),
            'votes'  => $query->orderByDesc('voters_count')->latest(),
            default  => $query->latest(),
        };
    }

    /**
     * Counts for the dashboard stats strip and filter pills, in a single query.
     * Always unfiltered, so the numbers don't change while a filter is applied.
     *
     * @return array{all:int, active:int, draft:int, closed:int}
     */
    public static function statusCounts(): array
    {
        $rows = static::query()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return [
            'all'    => (int) $rows->sum(),
            'active' => (int) ($rows['active'] ?? 0),
            'draft'  => (int) ($rows['draft'] ?? 0),
            'closed' => (int) ($rows['closed'] ?? 0),
        ];
    }
}