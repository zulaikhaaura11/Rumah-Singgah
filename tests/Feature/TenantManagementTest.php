<?php

namespace Tests\Feature;

use App\Livewire\Tenants\TenantIndex;
use App\Models\Room;
use App\Models\Tenant;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class TenantManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_assigning_and_vacating_tenant_updates_room_status_automatically(): void
    {
        $this->seed(DatabaseSeeder::class);
        $admin = User::query()->where('email', 'admin@rumahsinggah.id')->firstOrFail();
        $availableRoom = Room::query()->where('status', Room::STATUS_AVAILABLE)->firstOrFail();
        $maintenanceRoom = Room::query()->where('status', Room::STATUS_MAINTENANCE)->firstOrFail();

        $this->actingAs($admin);

        // Cannot assign to a maintenance room
        Livewire::test(TenantIndex::class)
            ->call('openCreate')
            ->set('name', 'Bintang Cahya')
            ->set('phone', '081277788899')
            ->set('entry_date', '2026-11-25')
            ->set('room_id', (string) $maintenanceRoom->id)
            ->call('save')
            ->assertHasErrors('room_id');

        // Assign to an available room -> room becomes occupied
        Livewire::test(TenantIndex::class)
            ->call('openCreate')
            ->set('name', 'Bintang Cahya')
            ->set('phone', '081277788899')
            ->set('entry_date', '2026-11-25')
            ->set('room_id', (string) $availableRoom->id)
            ->call('save')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('rooms', [
            'id' => $availableRoom->id,
            'status' => Room::STATUS_OCCUPIED,
        ]);

        $tenant = Tenant::query()->where('name', 'Bintang Cahya')->firstOrFail();

        // Vacate room -> room becomes available again
        Livewire::test(TenantIndex::class)
            ->call('vacateRoom', $tenant->id);

        $this->assertDatabaseHas('rooms', [
            'id' => $availableRoom->id,
            'status' => Room::STATUS_AVAILABLE,
        ]);
        $this->assertNull($tenant->fresh()->room_id);
    }

    public function test_deleting_tenant_releases_room_back_to_available(): void
    {
        $this->seed(DatabaseSeeder::class);
        $admin = User::query()->where('email', 'admin@rumahsinggah.id')->firstOrFail();
        $tenant = Tenant::query()->whereNotNull('room_id')->firstOrFail();
        $roomId = $tenant->room_id;

        $this->actingAs($admin);

        Livewire::test(TenantIndex::class)
            ->call('confirmDelete', $tenant->id)
            ->call('delete');

        $this->assertSoftDeleted('tenants', ['id' => $tenant->id]);
        $this->assertDatabaseHas('rooms', [
            'id' => $roomId,
            'status' => Room::STATUS_AVAILABLE,
        ]);
    }
}
