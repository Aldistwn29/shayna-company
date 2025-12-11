<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class TeamTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = Carbon::now();

        DB::table('teams')->insert([
            [
                'name'       => 'Angga Setiawan',
                'position'   => 'Chief Executive Officer',
                'location'   => 'Shanghai, China',
                'image_url'  => 'src/images/profile-1.jpg',
                'is_active'  => true,
                'sort_order' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name'       => 'Shayna Liza',
                'position'   => 'Product Manager',
                'location'   => 'Bali, Indonesia',
                'image_url'  => 'src/images/profile-2.jpg',
                'is_active'  => true,
                'sort_order' => 2,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name'       => 'Bruno Oleo',
                'position'   => 'Customer Relations',
                'location'   => 'Orchard, Singapore',
                'image_url'  => 'src/images/profile-3.jpg',
                'is_active'  => true,
                'sort_order' => 3,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name'       => 'Sami Kimi',
                'position'   => 'Senior 3D Designer',
                'location'   => 'Ho Chi Min, Vietnam',
                'image_url'  => 'src/images/profile-4.jpg',
                'is_active'  => true,
                'sort_order' => 4,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name'       => 'Wibowo Putra',
                'position'   => 'Senior 3D Designer',
                'location'   => 'Ho Chi Min, Vietnam',
                'image_url'  => 'src/images/profile-5.jpg',
                'is_active'  => true,
                'sort_order' => 5,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name'       => 'Putri Emily',
                'position'   => 'Chief Executive Officer',
                'location'   => 'Shanghai, China',
                'image_url'  => 'src/images/profile-6.jpg',
                'is_active'  => true,
                'sort_order' => 6,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name'       => 'Yuyan Chin',
                'position'   => 'Product Manager',
                'location'   => 'Bali, Indonesia',
                'image_url'  => 'src/images/profile-7.jpg',
                'is_active'  => true,
                'sort_order' => 7,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }
}
