<?php

namespace Database\Seeders;

use App\Models\Room;
use App\Models\RoomType;
use App\Models\Tenant;
use App\Models\User;
use App\Services\BoardingCache;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database with admin account, room types, 10 mountain-named rooms, and initial tenants.
     */
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => 'admin@rumahsinggah.id'],
            [
                'name' => 'Aura Putri Zulaikha',
                'password' => Hash::make('password123'),
                'email_verified_at' => now(),
            ]
        );

        $types = collect([
            'Standar',
            'AC',
            'AC + Kamar Mandi Dalam',
            'Deluxe',
            'Premium',
        ])->mapWithKeys(function (string $name): array {
            $type = RoomType::query()->firstOrCreate(['name' => $name]);

            return [$name => $type->id];
        });

        $roomsData = [
            [
                'room_number' => '101',
                'name' => 'Kamar Merapi',
                'type' => 'Standar',
                'floor' => 1,
                'price' => 850000,
                'facilities' => 'Kipas angin dinding, kasur single, lemari kayu, meja belajar',
                'description' => 'Kamar dengan jendela menghadap taman samping, sirkulasi udara baik dan sejuk di pagi hari.',
                'status' => Room::STATUS_OCCUPIED,
                'tenant' => [
                    'name' => 'Raka Pratama',
                    'phone' => '081234567801',
                    'entry_date' => '2026-04-12',
                ],
            ],
            [
                'room_number' => '102',
                'name' => 'Kamar Merbabu',
                'type' => 'Standar',
                'floor' => 1,
                'price' => 850000,
                'facilities' => 'Kipas angin, kasur single, lemari minimalis, rak buku',
                'description' => 'Sudut lantai dasar yang hening dengan cahaya pagi lembut dari selasar kebun.',
                'status' => Room::STATUS_AVAILABLE,
                'tenant' => null,
            ],
            [
                'room_number' => '103',
                'name' => 'Kamar Sindoro',
                'type' => 'AC',
                'floor' => 1,
                'price' => 1200000,
                'facilities' => 'AC 1/2 PK, kasur queen, lemari pakaian, meja kerja, Wi-Fi',
                'description' => 'Ruang nyaman bernuansa kayu hangat, cocok untuk bekerja maupun beristirahat.',
                'status' => Room::STATUS_OCCUPIED,
                'tenant' => [
                    'name' => 'Salsa Nabila',
                    'phone' => '081389012345',
                    'entry_date' => '2026-06-01',
                ],
            ],
            [
                'room_number' => '104',
                'name' => 'Kamar Sumbing',
                'type' => 'AC',
                'floor' => 1,
                'price' => 1200000,
                'facilities' => 'AC 1/2 PK, kasur queen, meja kerja, tirai blackout',
                'description' => 'Sedang dilakukan pengecatan ulang dan penyegaran unit AC agar kembali prima.',
                'status' => Room::STATUS_MAINTENANCE,
                'tenant' => null,
            ],
            [
                'room_number' => '201',
                'name' => 'Kamar Lawu',
                'type' => 'AC + Kamar Mandi Dalam',
                'floor' => 2,
                'price' => 1550000,
                'facilities' => 'AC, kamar mandi dalam + water heater, kasur queen, meja kerja',
                'description' => 'Kamar lantai dua dengan privasi penuh dan pencahayaan sore yang teduh.',
                'status' => Room::STATUS_OCCUPIED,
                'tenant' => [
                    'name' => 'Dimas Wijaya',
                    'phone' => '085678901234',
                    'entry_date' => '2026-05-18',
                ],
            ],
            [
                'room_number' => '202',
                'name' => 'Kamar Bromo',
                'type' => 'AC + Kamar Mandi Dalam',
                'floor' => 2,
                'price' => 1600000,
                'facilities' => 'AC, kamar mandi dalam, lemari besar, jendela sudut',
                'description' => 'Jendela menghadap ke area hijau belakang, terasa lega dan jauh dari bising jalan.',
                'status' => Room::STATUS_AVAILABLE,
                'tenant' => null,
            ],
            [
                'room_number' => '203',
                'name' => 'Kamar Arjuno',
                'type' => 'Deluxe',
                'floor' => 2,
                'price' => 1850000,
                'facilities' => 'AC, kamar mandi dalam + water heater, sofa baca, mini kulkas',
                'description' => 'Dilengkapi sudut duduk santai untuk menikmati teh sore setelah seharian beraktivitas.',
                'status' => Room::STATUS_OCCUPIED,
                'tenant' => [
                    'name' => 'Kania Larasati',
                    'phone' => '082145678910',
                    'entry_date' => '2026-07-03',
                ],
            ],
            [
                'room_number' => '301',
                'name' => 'Kamar Semeru',
                'type' => 'Deluxe',
                'floor' => 3,
                'price' => 1950000,
                'facilities' => 'AC, kamar mandi dalam, meja kerja lebar, smart TV, balkon kecil',
                'description' => 'Berada di lantai atas dengan angin semilir dan panorama atap rumah yang tenang.',
                'status' => Room::STATUS_OCCUPIED,
                'tenant' => [
                    'name' => 'Bagas Mahendra',
                    'phone' => '081908765432',
                    'entry_date' => '2026-08-14',
                ],
            ],
            [
                'room_number' => '302',
                'name' => 'Kamar Rinjani',
                'type' => 'Premium',
                'floor' => 3,
                'price' => 2350000,
                'facilities' => 'AC, kamar mandi dalam + water heater, kasur king, balkon privat, kulkas',
                'description' => 'Unit terluas di lantai tiga dengan balkon privat menghadap siluet perbukitan.',
                'status' => Room::STATUS_OCCUPIED,
                'tenant' => [
                    'name' => 'Alya Kusuma',
                    'phone' => '081299887766',
                    'entry_date' => '2026-09-02',
                ],
            ],
            [
                'room_number' => '303',
                'name' => 'Kamar Kerinci',
                'type' => 'Premium',
                'floor' => 3,
                'price' => 2400000,
                'facilities' => 'AC, kamar mandi dalam + bathtub, kasur king, smart TV, teras tenang',
                'description' => 'Sedang dalam perawatan rutin keran air hangat dan penyegaran interior kayu.',
                'status' => Room::STATUS_MAINTENANCE,
                'tenant' => null,
            ],
        ];

        foreach ($roomsData as $item) {
            $room = Room::query()->create([
                'room_number' => $item['room_number'],
                'name' => $item['name'],
                'room_type_id' => $types[$item['type']],
                'floor' => $item['floor'],
                'price' => $item['price'],
                'facilities' => $item['facilities'],
                'description' => $item['description'],
                'status' => $item['status'],
            ]);

            if ($item['tenant'] !== null) {
                Tenant::query()->create([
                    'name' => $item['tenant']['name'],
                    'phone' => $item['tenant']['phone'],
                    'entry_date' => $item['tenant']['entry_date'],
                    'room_id' => $room->id,
                ]);
            }
        }

        BoardingCache::flush();
    }
}
