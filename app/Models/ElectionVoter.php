<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ElectionVoter extends Model
{
    protected $fillable = [
        'election_id',
        'user_id',
        'name',
        'email',
        'division',
        'gender',
        'age',
        'voted_at',
        'ip_address',
        'ballot_reference',
    ];

    protected $casts = [
        'voted_at' => 'datetime',
    ];

    protected $appends = [
        'display_name',
        'ballot_reference',
    ];

    /**
     * Generate an official unique ballot reference in format: COOP-YYYY-XXXX-XXXX-XXXX
     */
    public static function generateBallotReference(int $electionId, int $voterId, ?\DateTimeInterface $votedAt = null): string
    {
        $votedAt = $votedAt ?? now();
        $year = $votedAt->format('Y');
        $raw = hash('sha256', "SAKO_COOP_{$electionId}_{$voterId}_{$votedAt->format('YmdHisu')}_" . bin2hex(random_bytes(4)));
        $cleanHash = strtoupper(substr($raw, 0, 12));

        return sprintf(
            'COOP-%s-%s-%s-%s',
            $year,
            substr($cleanHash, 0, 4),
            substr($cleanHash, 4, 4),
            substr($cleanHash, 8, 4)
        );
    }

    /**
     * Get the ballot reference code, generating a deterministic fallback if empty.
     */
    public function getBallotReferenceAttribute(): ?string
    {
        if (!empty($this->attributes['ballot_reference'])) {
            return $this->attributes['ballot_reference'];
        }

        if ($this->voted_at) {
            $year = $this->voted_at->format('Y');
            $raw = hash('sha256', "SAKO_COOP_{$this->election_id}_{$this->id}_{$this->voted_at->timestamp}");
            $cleanHash = strtoupper(substr($raw, 0, 12));
            return sprintf(
                'COOP-%s-%s-%s-%s',
                $year,
                substr($cleanHash, 0, 4),
                substr($cleanHash, 4, 4),
                substr($cleanHash, 8, 4)
            );
        }

        return null;
    }

    /**
     * Get the display name for the voter.
     */
    public function getDisplayNameAttribute(): string
    {
        if (!empty($this->name)) {
            return $this->name;
        }

        if ($this->user && !empty($this->user->name)) {
            return $this->user->name;
        }

        if (!empty($this->email)) {
            $parts = explode('@', $this->email);
            return ucwords(str_replace(['.', '_', '-'], ' ', $parts[0]));
        }

        return 'Anonymous Voter';
    }

    /**
     * Get the election.
     */
    public function election(): BelongsTo
    {
        return $this->belongsTo(Election::class);
    }

    /**
     * Get the user.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the votes cast by this voter.
     */
    public function votes(): HasMany
    {
        return $this->hasMany(ElectionVote::class, 'voter_id');
    }
}
