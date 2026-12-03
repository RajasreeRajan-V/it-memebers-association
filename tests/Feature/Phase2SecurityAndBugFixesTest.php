<?php

namespace Tests\Feature;

use App\Models\StartupProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class Phase2SecurityAndBugFixesTest extends TestCase
{
    use DatabaseTransactions;

    public function test_unauthenticated_users_are_redirected_from_all_portals(): void
    {
        foreach ([
            '/dashboard',
            '/student/workshops',
            '/employee/jobs',
            '/freelancer/services',
            '/mentor/webinars',
            '/employer/jobs',
            '/investor/explore',
        ] as $uri) {
            $this->get($uri)->assertStatus(302);
        }
    }

    public function test_cross_role_access_is_blocked_with_403(): void
    {
        $student    = User::where('role', 'student')->firstOrFail();
        $employee   = User::where('role', 'employee')->firstOrFail();
        $freelancer = User::where('role', 'freelancer')->firstOrFail();
        $investor   = User::where('role', 'investor')->firstOrFail();

        $this->actingAs($student)->get('/employer/jobs')->assertStatus(403);
        $this->actingAs($student)->get('/mentor/webinars')->assertStatus(403);
        $this->actingAs($student)->get('/investor/explore')->assertStatus(403);
        $this->actingAs($employee)->get('/employer/startup-profile')->assertStatus(403);
        $this->actingAs($freelancer)->get('/investor/pitches')->assertStatus(403);
        $this->actingAs($investor)->get('/student/workshops')->assertStatus(403);
    }

    public function test_authorized_users_can_access_their_own_portals(): void
    {
        $student  = User::where('role', 'student')->firstOrFail();
        $employer = User::where('role', 'employer')->firstOrFail();
        $mentor   = User::where('role', 'mentor')->firstOrFail();

        $this->actingAs($student)->get('/student/workshops')->assertStatus(200);
        $this->actingAs($employer)->get('/employer/jobs')->assertStatus(200);
        $this->actingAs($mentor)->get('/mentor/webinars')->assertStatus(200);
    }

    public function test_student_resume_reviews_route_resolves_with_200(): void
    {
        $student = User::where('role', 'student')->firstOrFail();
        $this->actingAs($student)->get('/student/resume-reviews')->assertStatus(200);
    }

    public function test_employer_startup_profile_validation_and_creation(): void
    {
        $employer = User::where('role', 'employer')->firstOrFail();

        $this->actingAs($employer)
            ->post('/employer/startup-profile', [])
            ->assertStatus(302)
            ->assertSessionHasErrors(['startup_name', 'slug', 'category', 'industry', 'startup_type', 'short_description']);

        $name = 'Phase2 Startup ' . time();
        $this->actingAs($employer)
            ->post('/employer/startup-profile', [
                'startup_name'      => $name,
                'slug'              => 'phase2-startup-' . time(),
                'category'          => 'SaaS',
                'industry'          => 'Technology',
                'startup_type'      => 'B2B',
                'short_description' => 'Phase 2 automated test startup.',
            ])
            ->assertRedirect('/employer/startup-profile');

        $this->assertDatabaseHas('startup_profiles', ['startup_name' => $name]);
    }
}
