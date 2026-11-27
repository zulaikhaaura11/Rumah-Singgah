<?php

namespace Database\Factories;

use App\Models\Room;
use App\Models\RoomType;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Room>
 */
class RoomFactory extends Factory
{
    protected $model = Room::class;

    public function definition(): array
    {
        return [
            'room_number' => (string) fake()->unique()->numberBetween(101, 999),
            'name' => 'Kamar '.fake()->unique()->city(),
            'room_type_id' => RoomType::factory(),
            'floor' => fake()->numberBetween(1, 3),
            'price' => fake()->randomElement([850000, 1200000, 1550000, 1850000, 2350000]),
            'facilities' => 'Kasur, lemari kayu, meja kerja, jendela taman',
            'description' => 'Kamar tenang dengan pencahayaan alami dan sirkulasi udara baik.',
            'status' => Room::STATUS_AVAILABLE,
        ];
    }
}
