<?php

namespace Tests\Feature;

use App\Jobs\CheckLowVacancyJob;
use App\Models\RoomType;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Log;
use Tests\TestCase;

class RoomApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_api_rooms_requires_sanctum_authentication(): void
    {
        $this->getJson('/api/rooms')->assertUnauthorized();
    }

    public function test_api_token_auth_and_full_room_crud(): void
    {
        $this->seed(DatabaseSeeder::class);
        $type = RoomType::query()->firstOrFail();

        $loginResponse = $this->postJson('/api/login', [
            'email' => 'admin@rumahsinggah.id',
            'password' => 'password123',
        ])->assertOk();

        $token = $loginResponse->json('data.token');
        $this->assertNotEmpty($token);

        $headers = ['Authorization' => 'Bearer '.$token];

        // Index
        $this->getJson('/api/rooms', $headers)
            ->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('meta.total', 10);

        // Store
        $createResponse = $this->postJson('/api/rooms', [
            'room_number' => '501',
            'name' => 'Kamar Tambora',
            'room_type_id' => $type->id,
            'floor' => 5,
            'price' => 2100000,
            'facilities' => 'AC, kamar mandi dalam, balkon',
            'description' => 'Pemandangan senja.',
            'status' => 'available',
        ], $headers)->assertCreated();

        $roomId = $createResponse->json('data.id');

        // Show
        $this->getJson("/api/rooms/{$roomId}", $headers)
            ->assertOk()
            ->assertJsonPath('data.name', 'Kamar Tambora');

        // Update
        $this->putJson("/api/rooms/{$roomId}", [
            'room_number' => '501',
            'name' => 'Kamar Tambora Suite',
            'room_type_id' => $type->id,
            'floor' => 5,
            'price' => 2250000,
            'facilities' => 'AC, kamar mandi dalam, balkon, smart TV',
            'status' => 'available',
        ], $headers)
            ->assertOk()
            ->assertJsonPath('data.name', 'Kamar Tambora Suite');

        // Destroy (soft delete)
        $this->deleteJson("/api/rooms/{$roomId}", [], $headers)
            ->assertOk()
            ->assertJsonPath('status', 'success');

        $this->assertSoftDeleted('rooms', ['id' => $roomId]);
    }

    public function test_low_vacancy_job_logs_warning_when_available_rooms_are_three_or_fewer(): void
    {
        $this->seed(DatabaseSeeder::class);

        Log::shouldReceive('warning')
            ->once()
            ->withArgs(fn (string $message, array $context) => str_contains($message, 'Kamar kosong menipis') && $context['available_rooms'] === 2);

        (new CheckLowVacancyJob())->handle();
    }
}
