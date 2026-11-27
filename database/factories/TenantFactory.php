<?php

namespace Database\Factories;

use App\Models\Room;
use App\Models\Tenant;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Tenant>
 */
class TenantFactory extends Factory
{
    protected $model = Tenant::class;

    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'phone' => '0812'.fake()->numerify('########'),
            'entry_date' => fake()->dateTimeBetween('-1 year', 'now')->format('Y-m-d'),
            'room_id' => Room::factory(),
        ];
    }
}
