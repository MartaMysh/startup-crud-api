<?php
namespace Tests\Feature;

use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use App\Mail\WelcomeUserMail;

class UserApiTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_can_create_a_user_with_emails()
    {
        $data = [
            'first_name' => 'Jan',
            'last_name' => 'Kowalski',
            'phone_number' => '123456789',
            'emails' => ['jan@example.com', 'kowalski@example.com'],
        ];

        $response = $this->postJson('/api/users', $data);

        $response->assertStatus(201)
            ->assertJsonFragment(['first_name' => 'Jan'])
            ->assertJsonCount(2, 'emails');

        $this->assertDatabaseHas('users', ['phone_number' => '123456789']);
        $this->assertDatabaseHas('user_emails', ['email' => 'jan@example.com']);
    }

    #[Test]
    public function it_can_update_a_user_and_emails()
    {
        $user = User::factory()->create(['phone_number' => '111222333']);
        $user->emails()->create(['email' => 'old@example.com']);

        $data = [
            'first_name' => 'Anna',
            'emails' => ['new@example.com', 'another@example.com'],
        ];

        $response = $this->patchJson("/api/users/{$user->id}", $data);

        $response->assertStatus(200)
            ->assertJsonFragment(['first_name' => 'Anna'])
            ->assertJsonCount(2, 'emails');
        $this->assertDatabaseHas('user_emails', ['email' => 'new@example.com']);
        $this->assertDatabaseMissing('user_emails', ['email' => 'old@example.com']);
    }

    #[Test]
    public function it_can_delete_a_user()
    {
        $user = User::factory()->create();
        $user->emails()->create(['email' => 'test@example.com']);

        $response = $this->deleteJson("/api/users/{$user->id}");

        $response->assertStatus(200)
            ->assertJson(['message' => 'User deleted successfully.']);

        $this->assertDatabaseMissing('users', ['id' => $user->id]);
        $this->assertDatabaseMissing('user_emails', ['email' => 'test@example.com']);
    }

    #[Test]
    public function it_can_send_welcome_email()
    {
        Mail::fake();

        $user = User::factory()->create(['first_name' => 'Jan']);
        $user->emails()->create(['email' => 'jan@example.com']);
        $user->emails()->create(['email' => 'test@example.com']);

        $response = $this->postJson("/api/users/{$user->id}/send-welcome");

        $response->assertStatus(200)
            ->assertJson(['message' => 'Welcome emails sent.']);

        // Sprawdzamy, czy Mail został wysłany do wszystkich adresów
        Mail::assertSent(WelcomeUserMail::class, 2);
    }
}