<?php

namespace Tests\Unit;

use App\Models\Election;
use App\Models\ElectionPosition;
use App\Models\ElectionVoter;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ElectionLifecycleTest extends TestCase
{
    use RefreshDatabase;

    public function test_is_open_for_voting_when_active_and_no_dates(): void
    {
        $election = new Election([
            'status' => 'active',
            'start_date' => null,
            'end_date' => null,
        ]);

        $this->assertTrue($election->isOpenForVoting());
        $this->assertFalse($election->isEnded());
        $this->assertNull($election->votingStatusMessage());
    }

    public function test_is_open_for_voting_when_active_and_within_schedule(): void
    {
        $election = new Election([
            'status' => 'active',
            'start_date' => now()->subHour(),
            'end_date' => now()->addHour(),
        ]);

        $this->assertTrue($election->isOpenForVoting());
        $this->assertFalse($election->isEnded());
        $this->assertFalse($election->isUpcoming());
    }

    public function test_is_not_open_when_end_date_has_passed(): void
    {
        $election = new Election([
            'status' => 'active',
            'start_date' => now()->subHours(5),
            'end_date' => now()->subMinute(),
        ]);

        $this->assertFalse($election->isOpenForVoting());
        $this->assertTrue($election->isEnded());
        $this->assertEquals('Voting has officially concluded for this election.', $election->votingStatusMessage());
    }

    public function test_is_not_open_when_start_date_is_in_future(): void
    {
        $election = new Election([
            'status' => 'active',
            'start_date' => now()->addHours(2),
            'end_date' => now()->addHours(10),
        ]);

        $this->assertFalse($election->isOpenForVoting());
        $this->assertFalse($election->isEnded());
        $this->assertTrue($election->isUpcoming());
        $this->assertStringContainsString('Voting has not started yet', $election->votingStatusMessage());
    }

    public function test_is_not_open_when_status_is_draft_or_closed(): void
    {
        $draft = new Election([
            'status' => 'draft',
            'start_date' => null,
            'end_date' => null,
        ]);

        $this->assertFalse($draft->isOpenForVoting());
        $this->assertTrue($draft->isPaused());

        $closed = new Election([
            'status' => 'closed',
            'start_date' => null,
            'end_date' => null,
        ]);

        $this->assertFalse($closed->isOpenForVoting());
        $this->assertTrue($closed->isEnded());
    }

    public function test_can_auto_start_validates_positions_and_timing(): void
    {
        $election = Election::create([
            'title' => 'Scheduled OPEC Election',
            'status' => 'draft',
            'start_date' => now()->subMinute(),
            'end_date' => now()->addHours(5),
        ]);

        // Cannot auto-start without positions
        $this->assertFalse($election->canAutoStart());

        // Add position without candidate
        $position = $election->positions()->create([
            'name' => 'President',
            'max_votes' => 1,
            'sort_order' => 1,
        ]);

        // Still cannot auto-start without candidates
        $this->assertFalse($election->canAutoStart());

        // Nominate candidate
        $position->candidates()->create([
            'name' => 'Jane Doe',
        ]);

        $this->assertTrue($election->canAutoStart());

        // Cannot auto-start if already ended
        $election->end_date = now()->subMinute();
        $this->assertFalse($election->canAutoStart());
    }

    public function test_can_auto_start_prevents_restarting_paused_election_with_votes(): void
    {
        $election = Election::create([
            'title' => 'Live Paused Election',
            'status' => 'draft',
            'start_date' => now()->subHours(2),
            'end_date' => now()->addHours(5),
        ]);

        $election->positions()->create([
            'name' => 'Representative',
            'max_votes' => 1,
            'sort_order' => 1,
        ]);

        // Simulate a vote had already been cast prior to pausing
        $election->voters()->create([
            'email' => 'voter@mlhuillier.com',
            'voted_at' => now()->subHour(),
        ]);

        // Since votes were cast, it is deliberately paused and must not auto-resume
        $this->assertFalse($election->canAutoStart());
    }
}
