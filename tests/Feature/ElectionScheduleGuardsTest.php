<?php

namespace Tests\Feature;

use App\Models\Election;
use App\Models\ElectionPosition;
use App\Models\ElectionVoter;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ElectionScheduleGuardsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class);
    }

    public function test_voter_is_blocked_from_login_when_end_date_has_passed(): void
    {
        $election = Election::create([
            'title' => 'Expired Active Election',
            'status' => 'active',
            'start_date' => now()->subDays(2),
            'end_date' => now()->subMinute(),
        ]);

        $response = $this->get(route('elections.voter.login', $election->slug));

        $response->assertRedirect(route('elections.public_show', $election->slug));
        $response->assertSessionHas('error', 'Voting has officially concluded for this election.');
    }

    public function test_voter_is_blocked_from_sending_otp_when_end_date_has_passed(): void
    {
        $election = Election::create([
            'title' => 'Expired Active Election',
            'status' => 'active',
            'start_date' => now()->subDays(2),
            'end_date' => now()->subMinute(),
        ]);

        $election->voters()->create([
            'email' => 'voter@mlhuillier.com',
            'name' => 'Test Voter',
        ]);

        $response = $this->post(route('elections.voter.send_otp', $election->slug), [
            'email' => 'voter@mlhuillier.com',
        ]);

        $response->assertRedirect(route('elections.public_show', $election->slug));
        $response->assertSessionHas('error', 'Voting has officially concluded for this election.');
    }

    public function test_voter_is_blocked_from_submitting_ballot_when_end_date_has_passed(): void
    {
        $election = Election::create([
            'title' => 'Expired Active Election',
            'status' => 'active',
            'start_date' => now()->subDays(2),
            'end_date' => now()->subMinute(),
        ]);

        $voter = $election->voters()->create([
            'email' => 'voter@mlhuillier.com',
            'name' => 'Test Voter',
        ]);

        $response = $this->withSession([
            'voter_otp_verified_' . $election->id => true,
            'voter_accepted_terms_' . $election->id => true,
            'voter_email' => $voter->email,
        ])->postJson(route('elections.ballot.submit', $election->slug), [
            'votes' => [],
        ]);

        $response->assertStatus(403);
        $response->assertJson([
            'success' => false,
            'message' => 'Voting has officially concluded for this election.',
        ]);
    }

    public function test_voter_is_blocked_when_start_date_is_in_the_future(): void
    {
        $futureStart = now()->addHours(3);
        $election = Election::create([
            'title' => 'Future Active Election',
            'status' => 'active',
            'start_date' => $futureStart,
            'end_date' => now()->addDays(2),
        ]);

        $response = $this->get(route('elections.voter.login', $election->slug));

        $response->assertRedirect(route('elections.public_show', $election->slug));
        $response->assertSessionHas('error');
        $this->assertStringContainsString('Voting has not started yet', session('error'));
    }

    public function test_voter_can_access_login_when_within_active_schedule(): void
    {
        $election = Election::create([
            'title' => 'Ongoing Valid Election',
            'status' => 'active',
            'start_date' => now()->subHour(),
            'end_date' => now()->addHour(),
        ]);

        $response = $this->get(route('elections.voter.login', $election->slug));

        $response->assertStatus(200);
        $response->assertSee('Voter Authentication');
    }
}
