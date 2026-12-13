<?php

namespace Tests\Feature;

use App\Models\Election;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ElectionVoterSupportModalTest extends TestCase
{
    use RefreshDatabase;

    public function test_voter_login_page_renders_support_button_and_contact_modal(): void
    {
        $election = Election::create([
            'title' => 'Sample Election 2026',
            'status' => 'active',
            'start_date' => now()->subHour(),
            'end_date' => now()->addHour(),
        ]);

        $response = $this->get(route('elections.voter.login', $election->slug));

        $response->assertStatus(200);

        // Verify trigger button & card
        $response->assertSee('No access to registered email?');
        $response->assertSee('Contact Election Committee & Staff');
        $response->assertSee('openContactSupportModal()', false);

        // Verify modal container and ID
        $response->assertSee('id="contact-support-modal"', false);
        $response->assertSee('Voter Assistance Desk');
        $response->assertSee('Email & Masterlist Support');

        // Verify 3 Election Committee Members
        $response->assertSee('Election Committee Members (ELECOM)');
        $response->assertSee('Maria Santos');
        $response->assertSee('+63 917 123 4567');
        $response->assertSee('tel:+639171234567', false);

        $response->assertSee('Juan Dela Cruz');
        $response->assertSee('+63 918 234 5678');
        $response->assertSee('tel:+639182345678', false);

        $response->assertSee('Roberto Reyes');
        $response->assertSee('+63 920 345 6789');
        $response->assertSee('tel:+639203456789', false);

        // Verify SAKO Staff Member
        $response->assertSee('SAKO Cooperative Staff');
        $response->assertSee('Elena Bautista');
        $response->assertSee('+63 922 456 7890');
        $response->assertSee('tel:+639224567890', false);
    }

    public function test_masterlist_error_includes_link_to_contact_support_modal(): void
    {
        $election = Election::create([
            'title' => 'Sample Election 2026',
            'status' => 'active',
            'start_date' => now()->subHour(),
            'end_date' => now()->addHour(),
        ]);

        $response = $this->withSession([
            'masterlist_error' => 'Your email is not on the voter masterlist.'
        ])->get(route('elections.voter.login', $election->slug));

        $response->assertStatus(200);
        $response->assertSee('Not on Official Masterlist');
        $response->assertSee('View Election Committee & Staff Contacts');
        $response->assertSee('openContactSupportModal()', false);
    }
}
