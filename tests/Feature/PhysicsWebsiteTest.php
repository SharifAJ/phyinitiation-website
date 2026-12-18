<?php

namespace Tests\Feature;

use App\Models\ContactInquiry;
use App\Models\QuizAttempt;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PhysicsWebsiteTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_learning_pages_are_available(): void
    {
        foreach (['/', '/about', '/notes', '/classes', '/gallery', '/blog', '/contact', '/quizzes'] as $path) {
            $this->get($path)->assertOk();
        }
    }

    public function test_a_student_can_register_and_access_their_dashboard(): void
    {
        $response = $this->post('/register', [
            'name' => 'Ada Student',
            'email' => 'ada@example.test',
            'password' => 'curious1234',
            'password_confirmation' => 'curious1234',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertAuthenticated();
        $this->get('/dashboard')->assertOk()->assertSee('Welcome back, Ada Student.');
    }

    public function test_a_student_can_submit_a_quiz_and_review_the_saved_result(): void
    {
        $student = User::factory()->create();
        $this->actingAs($student)->withSession(['physics_quiz_started_at' => now()->timestamp]);

        $response = $this->post('/quizzes/foundations', [
            'answers' => [1, 2, 2, 2, 0],
        ]);

        $attempt = QuizAttempt::firstOrFail();
        $response->assertRedirect('/quizzes/results/'.$attempt->id);
        $this->assertSame(5, $attempt->score);
        $this->get('/quizzes/results/'.$attempt->id)->assertOk()->assertSee('Brilliant work.');
    }

    public function test_answers_submitted_after_the_quiz_time_limit_are_not_scored(): void
    {
        $student = User::factory()->create();
        $this->actingAs($student)->withSession([
            'physics_quiz_started_at' => now()->subSeconds(700)->timestamp,
        ]);

        $this->post('/quizzes/foundations', [
            'answers' => [1, 2, 2, 2, 0],
        ])->assertRedirect();

        $this->assertSame(0, QuizAttempt::firstOrFail()->score);
    }

    public function test_students_cannot_view_another_students_quiz_result(): void
    {
        $attemptOwner = User::factory()->create();
        $attempt = QuizAttempt::create([
            'user_id' => $attemptOwner->id,
            'score' => 3,
            'total_questions' => 5,
            'completed_at' => now(),
        ]);
        $anotherStudent = User::factory()->create();

        $this->actingAs($anotherStudent)
            ->get('/quizzes/results/'.$attempt->id)
            ->assertForbidden();
    }

    public function test_quiz_requires_a_signed_in_student_and_contact_messages_are_saved(): void
    {
        $this->get('/quizzes/foundations')->assertRedirect('/login');

        $this->post('/contact', [
            'name' => 'A curious visitor',
            'email' => 'visitor@example.test',
            'subject' => 'Upcoming classes',
            'message' => 'When does the next class start?',
        ])->assertRedirect('/contact');

        $this->assertDatabaseHas('contact_inquiries', ['email' => 'visitor@example.test']);
        $this->assertSame(1, ContactInquiry::count());
    }
}
