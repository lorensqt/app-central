<?php

namespace Tests\Feature;

use App\Models\Election;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ElectionTwoWayScheduleTest extends TestCase
{
    use RefreshDatabase;

    public function test_draft_election_self_activates_on_visit_when_preflight_checks_pass(): void
    {
        $election = Election::create([
            'title' => 'Scheduled OPEC Election',
            'status' => 'draft',
            'auto_start' => true,
            'start_date' => now()->subMinute(),
            'end_date' => now()->addHours(5),
        ]);

        $position = $election->positions()->create([
            'name' => 'National Director',
            'max_votes' => 1,
            'sort_order' => 1,
        ]);

        $position->candidates()->create([
            'name' => 'Candidate Alpha',
        ]);

        // Pre-condition: Election is currently in draft
        $this->assertEquals('draft', $election->status);

        // Act: Voter visits the public landing page after scheduled start_date
        $response = $this->get(route('elections.public_show', $election->slug));

        $response->assertStatus(200);
        $response->assertSee('Live Official Election');
        $response->assertSee('Ready to Cast Your Vote?');

        // Assert: Database row automatically self-promoted to active
        $this->assertEquals('active', $election->fresh()->status);
        $this->assertTrue($election->fresh()->isOpenForVoting());
    }

    public function test_draft_election_does_not_activate_if_candidates_are_missing(): void
    {
        $election = Election::create([
            'title' => 'Incomplete Draft Election',
            'status' => 'draft',
            'auto_start' => true,
            'start_date' => now()->subMinute(),
            'end_date' => now()->addHours(5),
        ]);

        // Position exists, but NO candidates exist
        $election->positions()->create([
            'name' => 'President',
            'max_votes' => 1,
        ]);

        $response = $this->get(route('elections.public_show', $election->slug));

        $response->assertStatus(200);
        $response->assertSee('Ballot Booth Standby');
        $this->assertEquals('draft', $election->fresh()->status);
        $this->assertFalse($election->fresh()->isOpenForVoting());
    }

    public function test_draft_election_does_not_activate_if_auto_start_is_disabled(): void
    {
        $election = Election::create([
            'title' => 'Manual Draft Election',
            'status' => 'draft',
            'auto_start' => false, // Explicitly manual
            'start_date' => now()->subMinute(),
            'end_date' => now()->addHours(5),
        ]);

        $position = $election->positions()->create([
            'name' => 'President',
            'max_votes' => 1,
        ]);

        $position->candidates()->create([
            'name' => 'Candidate Beta',
        ]);

        $response = $this->get(route('elections.public_show', $election->slug));

        $response->assertStatus(200);
        $response->assertSee('Ballot Booth Standby');
        $this->assertEquals('draft', $election->fresh()->status);
    }

    public function test_active_election_self_closes_on_visit_when_end_date_has_elapsed(): void
    {
        $election = Election::create([
            'title' => 'Expired Active Election',
            'status' => 'active',
            'start_date' => now()->subDays(2),
            'end_date' => now()->subMinute(),
        ]);

        $this->assertEquals('active', $election->status);

        // Act: Voter visits public page after deadline
        $response = $this->get(route('elections.public_show', $election->slug));

        $response->assertStatus(200);
        $response->assertSee('Voting Has Concluded');

        // Assert: Database row self-promoted to closed
        $this->assertEquals('closed', $election->fresh()->status);
        $this->assertTrue($election->fresh()->isEnded());
        $this->assertFalse($election->fresh()->isOpenForVoting());
    }

    public function test_launch_readiness_attribute_reports_accurate_diagnostics(): void
    {
        $election = Election::create([
            'title' => 'Diagnostic Election',
            'status' => 'draft',
            'auto_start' => true,
            'start_date' => now()->addDays(2),
            'end_date' => now()->addDays(5),
        ]);

        // Initially no positions or candidates
        $readiness = $election->launch_readiness;
        $this->assertFalse($readiness['is_ready']);
        $this->assertFalse($readiness['has_positions']);
        $this->assertFalse($readiness['has_candidates']);

        // Add position
        $pos = $election->positions()->create([
            'name' => 'Auditor',
            'max_votes' => 1,
        ]);

        // Still not ready (needs candidates)
        $this->assertFalse($election->fresh()->launch_readiness['is_ready']);

        // Add candidate
        $pos->candidates()->create(['name' => 'Auditor Candidate']);

        // Now fully pre-flight ready
        $this->assertTrue($election->fresh()->launch_readiness['is_ready']);
    }
}
