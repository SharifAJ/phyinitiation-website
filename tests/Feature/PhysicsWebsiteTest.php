<?php

namespace Tests\Feature;

use App\Models\ContactInquiry;
use App\Models\LearningNote;
use App\Models\PhysicsQuiz;
use App\Models\QuizAttempt;
use App\Models\User;
use Database\Seeders\PhysicsContentSeeder;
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

    public function test_a_student_can_register_with_their_learning_level_and_open_their_dashboard(): void
    {
        $response = $this->post('/register', [
            'name' => 'Ada Student',
            'email' => 'ada@example.test',
            'phone' => '555-0101',
            'grade' => '11',
            'password' => 'curious1234',
            'password_confirmation' => 'curious1234',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', ['email' => 'ada@example.test', 'phone' => '555-0101', 'grade' => '11']);
        $this->get('/dashboard')->assertOk()->assertSee('Welcome back, Ada Student.');
    }

    public function test_a_student_can_submit_a_quiz_and_review_the_saved_answers(): void
    {
        $this->seed(PhysicsContentSeeder::class);
        $student = User::factory()->create();
        $quiz = PhysicsQuiz::where('slug', 'motion-and-forces')->firstOrFail();
        $firstQuestion = $quiz->questions()->firstOrFail();

        $this->actingAs($student)->get('/quizzes/'.$quiz->slug)->assertOk();
        $response = $this->post('/quizzes/'.$quiz->slug, [
            'answers' => [$firstQuestion->id => $firstQuestion->correct_option],
        ]);

        $attempt = QuizAttempt::firstOrFail();
        $response->assertRedirect('/quizzes/results/'.$attempt->id);
        $this->assertSame(1, $attempt->score);
        $this->get('/quizzes/results/'.$attempt->id)->assertOk()->assertSee($firstQuestion->explanation);
    }

    public function test_answers_submitted_after_the_quiz_time_limit_are_not_scored(): void
    {
        $this->seed(PhysicsContentSeeder::class);
        $student = User::factory()->create();
        $quiz = PhysicsQuiz::where('slug', 'motion-and-forces')->firstOrFail();
        $firstQuestion = $quiz->questions()->firstOrFail();

        $this->actingAs($student)->withSession([
            'active_physics_quiz' => [
                'quiz_id' => $quiz->id,
                'started_at' => now()->subMinutes(9)->timestamp,
            ],
        ])->post('/quizzes/'.$quiz->slug, [
            'answers' => [$firstQuestion->id => $firstQuestion->correct_option],
        ])->assertRedirect();

        $this->assertSame(0, QuizAttempt::firstOrFail()->score);
    }

    public function test_invalid_quiz_answers_do_not_consume_the_active_quiz_session(): void
    {
        $this->seed(PhysicsContentSeeder::class);
        $student = User::factory()->create();
        $quiz = PhysicsQuiz::where('slug', 'motion-and-forces')->firstOrFail();
        $firstQuestion = $quiz->questions()->firstOrFail();
        $this->actingAs($student)->get('/quizzes/'.$quiz->slug)->assertOk();

        $this->post('/quizzes/'.$quiz->slug, ['answers' => [$firstQuestion->id => 'invalid']])
            ->assertSessionHasErrors('answers.'.$firstQuestion->id);

        $this->post('/quizzes/'.$quiz->slug, [
            'answers' => [$firstQuestion->id => $firstQuestion->correct_option],
        ])->assertRedirect();

        $this->assertSame(1, QuizAttempt::firstOrFail()->score);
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

    public function test_contact_messages_are_saved_with_a_phone_number(): void
    {
        $this->post('/contact', [
            'name' => 'A curious visitor',
            'phone' => '555-0123',
            'email' => 'visitor@example.test',
            'message' => 'When does the next class start?',
        ])->assertRedirect('/contact');

        $this->assertDatabaseHas('contact_inquiries', [
            'name' => 'A curious visitor',
            'phone' => '555-0123',
            'email' => 'visitor@example.test',
        ]);
        $this->assertSame(1, ContactInquiry::count());
    }

    public function test_note_download_requires_login_and_serves_a_generated_pdf(): void
    {
        $this->seed(PhysicsContentSeeder::class);
        $note = LearningNote::where('slug', 'laws-of-motion')->firstOrFail();

        $this->get('/notes/'.$note->slug.'/download')->assertRedirect('/login');
        $response = $this->actingAs(User::factory()->create())->get('/notes/'.$note->slug.'/download');

        $response->assertOk()->assertHeader('content-type', 'application/pdf');
    }

    public function test_only_an_administrator_can_open_admin_pages_and_create_quizzes(): void
    {
        $student = User::factory()->create();
        $this->actingAs($student)->get('/admin')->assertForbidden();

        $administrator = User::factory()->create(['is_admin' => true]);
        $this->actingAs($administrator)->get('/admin')->assertOk()->assertSee('Academy dashboard');

        $this->post('/admin/quizzes', [
            'title' => 'Waves and sound',
            'grade' => '11',
            'duration_minutes' => 8,
            'summary' => 'Practice wave motion and sound.',
            'is_published' => '1',
        ])->assertRedirect('/admin/quizzes');

        $this->assertDatabaseHas('physics_quizzes', ['slug' => 'waves-and-sound', 'is_published' => true]);
    }
}
