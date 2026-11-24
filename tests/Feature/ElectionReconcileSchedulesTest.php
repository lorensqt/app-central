<?php

namespace Tests\Feature;

use App\Models\Election;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ElectionReconcileSchedulesTest extends TestCase
{
    use RefreshDatabase;

    public function test_expired_active_election_is_automatically_closed(): void
    {
        $election = Election::create([
            'title' => 'Expired Active Election',
            'status' => 'active',
            'start_date' => now()->subDays(3),
            'end_date' => now()->subMinute(),
        ]);

        $this->artisan('elections:reconcile-schedules')
            ->expectsOutputToContain("Closed election #{$election->id}")
            ->assertSuccessful();

        $this->assertEquals('closed', $election->fresh()->status);
    }

    public function test_ongoing_active_election_remains_active(): void
    {
        $election = Election::create([
            'title' => 'Ongoing Active Election',
            'status' => 'active',
            'start_date' => now()->subHour(),
            'end_date' => now()->addHour(),
        ]);

        $this->artisan('elections:reconcile-schedules')
            ->assertSuccessful();

        $this->assertEquals('active', $election->fresh()->status);
    }

    public function test_eligible_draft_election_is_automatically_started(): void
    {
        $election = Election::create([
            'title' => 'Ready Scheduled Election',
            'status' => 'draft',
            'start_date' => now()->subMinute(),
            'end_date' => now()->addDay(),
        ]);

        // Add required ballot position and candidate
        $pos = $election->positions()->create([
            'name' => 'President',
            'max_votes' => 1,
            'sort_order' => 1,
        ]);

        $pos->candidates()->create([
            'name' => 'Candidate Alpha',
        ]);

        $this->artisan('elections:reconcile-schedules')
            ->expectsOutputToContain("Started election #{$election->id}")
            ->assertSuccessful();

        $this->assertEquals('active', $election->fresh()->status);
    }

    public function test_empty_draft_election_without_positions_is_not_started(): void
    {
        $election = Election::create([
            'title' => 'Empty Draft Election',
            'status' => 'draft',
            'start_date' => now()->subMinute(),
            'end_date' => now()->addDay(),
        ]);

        $this->artisan('elections:reconcile-schedules')
            ->assertSuccessful();

        $this->assertEquals('draft', $election->fresh()->status);
    }

    public function test_paused_election_with_previous_votes_is_not_restarted(): void
    {
        $election = Election::create([
            'title' => 'Deliberately Paused Election',
            'status' => 'draft',
            'start_date' => now()->subDays(2),
            'end_date' => now()->addDays(2),
        ]);

        $election->positions()->create([
            'name' => 'Governor',
            'max_votes' => 1,
            'sort_order' => 1,
        ]);

        // Simulate existing vote cast
        $election->voters()->create([
            'email' => 'voter@mlhuillier.com',
            'voted_at' => now()->subDay(),
        ]);

        $this->artisan('elections:reconcile-schedules')
            ->assertSuccessful();

        $this->assertEquals('draft', $election->fresh()->status);
    }

    public function test_future_draft_election_remains_draft(): void
    {
        $election = Election::create([
            'title' => 'Future Election',
            'status' => 'draft',
            'start_date' => now()->addDays(2),
            'end_date' => now()->addDays(5),
        ]);

        $election->positions()->create([
            'name' => 'Secretary',
            'max_votes' => 1,
            'sort_order' => 1,
        ]);

        $this->artisan('elections:reconcile-schedules')
            ->assertSuccessful();

        $this->assertEquals('draft', $election->fresh()->status);
    }
}
