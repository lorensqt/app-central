<?php

namespace Tests\Feature;

use App\Models\Election;
use App\Models\ElectionPosition;
use App\Models\ElectionCandidate;
use App\Models\ElectionVoter;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ElectionVoteConfirmationReceiptTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class);
    }

    public function test_voter_is_redirected_to_receipt_after_submitting_ballot(): void
    {
        Mail::fake();

        $election = Election::create([
            'title' => '2026 Annual Regular General Assembly',
            'status' => 'active',
            'start_date' => now()->subHour(),
            'end_date' => now()->addHour(),
        ]);

        $position = $election->positions()->create([
            'name' => 'Board of Directors',
            'max_votes' => 1,
        ]);

        $candidate = $position->candidates()->create([
            'name' => 'Candidate Alpha',
        ]);

        $voter = $election->voters()->create([
            'name' => 'John Doe',
            'email' => 'john.doe@example.com',
        ]);

        $response = $this->withSession([
            'voter_otp_verified_' . $election->id => true,
            'voter_email' => 'john.doe@example.com',
            'voter_accepted_terms_' . $election->id => true,
        ])->postJson(route('elections.ballot.submit', $election->slug), [
            'votes' => [
                $position->id => [$candidate->id],
            ],
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'redirect' => route('elections.voter.receipt', $election->slug),
        ]);

        $voter->refresh();
        $this->assertNotNull($voter->voted_at);
        $this->assertNotNull($voter->ballot_reference);
        $this->assertStringStartsWith('COOP-2026-', $voter->ballot_reference);

        Mail::assertSent(\App\Mail\ElectionReceipt::class, function ($mail) use ($voter) {
            return $mail->hasTo($voter->email);
        });
    }

    public function test_receipt_page_renders_official_cda_format_and_cooperative_details(): void
    {
        $election = Election::create([
            'title' => '2026 Annual Regular General Assembly',
            'status' => 'active',
            'start_date' => now()->subHour(),
            'end_date' => now()->addHour(),
        ]);

        $voter = $election->voters()->create([
            'name' => 'Maria Clara',
            'email' => 'maria.clara@example.com',
            'voted_at' => now(),
            'ballot_reference' => 'COOP-2026-8F9A-3C12-90B4',
        ]);

        $response = $this->withSession([
            'voter_otp_verified_' . $election->id => true,
            'voter_email' => 'maria.clara@example.com',
        ])->get(route('elections.voter.receipt', $election->slug));

        $response->assertStatus(200);

        // Cooperative Header Information
        $response->assertSee('Samahang Kooperatiba ng M. Lhuillier Pawnshop Employees');
        $response->assertSee('(032) 233-9657');
        $response->assertSee('0947-999-2492');
        $response->assertSee('202-671-660-000');
        $response->assertSee('9520-07013883');

        // Document Title & Metadata
        $response->assertSee('OFFICIAL ELECTRONIC VOTE CONFIRMATION RECEIPT');
        $response->assertSee('2026 Annual Regular General Assembly');
        $response->assertSee('Maria Clara');
        $response->assertSee('COOP-2026-8F9A-3C12-90B4');
        $response->assertSee('RECORDED AND ENCRYPTED');

        // Confidentiality & Integrity Notice
        $response->assertSee('CONFIDENTIALITY &amp; INTEGRITY NOTICE:', false);
        $response->assertSee('In compliance with Cooperative Development Authority (CDA) guidelines on the secrecy of the ballot');
        $response->assertSee('your specific candidate selections are encrypted and are not displayed on this confirmation slip');

        // Signoff
        $response->assertSee('ELECTION COMMITTEE (ELECOM)');
    }

    public function test_already_voted_voter_is_redirected_to_receipt_when_visiting_login_or_ballot(): void
    {
        $election = Election::create([
            'title' => '2026 Annual Regular General Assembly',
            'status' => 'active',
            'start_date' => now()->subHour(),
            'end_date' => now()->addHour(),
        ]);

        $voter = $election->voters()->create([
            'name' => 'Pedro Penduko',
            'email' => 'pedro@example.com',
            'voted_at' => now(),
            'ballot_reference' => 'COOP-2026-AAAA-BBBB-CCCC',
        ]);

        // Attempting to visit ballot page -> redirects to receipt
        $response = $this->withSession([
            'voter_otp_verified_' . $election->id => true,
            'voter_email' => 'pedro@example.com',
            'voter_accepted_terms_' . $election->id => true,
        ])->get(route('elections.ballot', $election->slug));

        $response->assertRedirect(route('elections.voter.receipt', $election->slug));

        // Attempting to visit login page -> redirects to receipt
        $loginResponse = $this->withSession([
            'voter_otp_verified_' . $election->id => true,
            'voter_email' => 'pedro@example.com',
        ])->get(route('elections.voter.login', $election->slug));

        $loginResponse->assertRedirect(route('elections.voter.receipt', $election->slug));
    }
}
