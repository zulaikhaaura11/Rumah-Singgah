<?php

namespace Tests\Feature;

use App\Livewire\Rooms\RoomIndex;
use App\Livewire\Rooms\RoomTrash;
use App\Models\Room;
use App\Models\RoomType;
use App\Models\User;
use App\Services\BoardingCache;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class RoomManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_displays_seeded_stats_and_low_vacancy_warning(): void
    {
        $this->seed(DatabaseSeeder::class);
        $admin = User::query()->where('email', 'admin@rumahsinggah.id')->firstOrFail();

        $this->actingAs($admin)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('Kamar Kosong Menipis')
            ->assertSee('Kamar Merbabu')
            ->assertSee('Kamar Sumbing');
    }

    public function test_rooms_can_be_searched_filtered_created_updated_soft_deleted_and_restored(): void
    {
        $this->seed(DatabaseSeeder::class);
        $admin = User::query()->where('email', 'admin@rumahsinggah.id')->firstOrFail();
        $type = RoomType::query()->firstOrFail();

        $this->actingAs($admin);

        // Search & filter
        Livewire::test(RoomIndex::class)
            ->set('search', 'Merapi')
            ->assertSee('Kamar Merapi')
            ->assertDontSee('Kamar Rinjani')
            ->set('search', '')
            ->set('onlyAvailable', true)
            ->assertSee('Kamar Merbabu')
            ->assertDontSee('Kamar Merapi');

        // Create room + cache invalidation (also verify database cache store safety)
        config(['cache.default' => 'database']);
        BoardingCache::flush();
        $cachedTypes = BoardingCache::roomTypes();
        $this->assertGreaterThan(0, $cachedTypes->count());
        $this->assertEquals($type->name, BoardingCache::roomTypes()->firstWhere('id', $type->id)?->name);

        $beforeCount = BoardingCache::dashboardStats()['total_rooms'];

        Livewire::test(RoomIndex::class)
            ->call('openCreate')
            ->set('room_number', '401')
            ->set('name', 'Kamar Prau')
            ->set('room_type_id', (string) $type->id)
            ->set('floor', 4)
            ->set('price', 1450000)
            ->set('facilities', 'AC, kasur queen, meja kayu')
            ->set('description', 'Menghadap matahari terbit.')
            ->set('room_status', Room::STATUS_AVAILABLE)
            ->call('save')
            ->assertHasNoErrors();

        $created = Room::query()->where('room_number', '401')->firstOrFail();
        $this->assertEquals($beforeCount + 1, BoardingCache::dashboardStats()['total_rooms']);

        // Update room
        Livewire::test(RoomIndex::class)
            ->call('openEdit', $created->id)
            ->set('name', 'Kamar Prau Baru')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('rooms', ['id' => $created->id, 'name' => 'Kamar Prau Baru']);

        // Soft delete room
        Livewire::test(RoomIndex::class)
            ->call('confirmDelete', $created->id)
            ->call('delete');

        $this->assertSoftDeleted('rooms', ['id' => $created->id]);

        // Restore from trash
        Livewire::test(RoomTrash::class)
            ->assertSee('Kamar Prau Baru')
            ->call('restore', $created->id);

        $this->assertNotSoftDeleted('rooms', ['id' => $created->id]);

        // Force delete from trash
        Livewire::test(RoomIndex::class)
            ->call('confirmDelete', $created->id)
            ->call('delete');

        Livewire::test(RoomTrash::class)
            ->call('confirmForceDelete', $created->id)
            ->call('forceDelete');

        $this->assertDatabaseMissing('rooms', ['id' => $created->id]);
    }
}
