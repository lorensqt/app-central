<?php

namespace Tests\Feature;

use App\Models\Election;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ElectionSetupScrollToUnlockTest extends TestCase
{
    use RefreshDatabase;

    public function test_voter_setup_page_renders_scroll_to_unlock_elements(): void
    {
        $election = Election::create([
            'title' => 'Sample Election 2026',
            'status' => 'active',
            'start_date' => now()->subHour(),
            'end_date' => now()->addHour(),
        ]);

        $voter = $election->voters()->create([
            'name' => 'Alice Voter',
            'email' => 'alice@example.com',
        ]);

        $response = $this->withSession([
            'voter_otp_verified_' . $election->id => true,
            'voter_email' => 'alice@example.com',
        ])->get(route('elections.voter.setup', $election->slug));

        $response->assertStatus(200);

        // Verify progress bar & percentage text
        $response->assertSee('Policy Review Progress');
        $response->assertSee('id="scroll-progress-bar"', false);
        $response->assertSee('id="scroll-percentage"', false);

        // Verify scroll container & floating button
        $response->assertSee('id="terms-scroll-container"', false);
        $response->assertSee('id="scroll-to-bottom-btn"', false);
        $response->assertSee('Scroll to end');

        // Verify unlock status badge
        $response->assertSee('id="unlock-badge"', false);
        $response->assertSee('Please scroll through the policy above to unlock the agreement checkbox.');

        // Verify locked checkbox and disabled submit button
        $response->assertSee('id="terms_consent"', false);
        $response->assertSee('disabled', false);
        $response->assertSee('id="terms-next-btn"', false);
    }
}
