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
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name'       => 'Shayna Liza',
                'position'   => 'Product Manager',
                'location'   => 'Bali, Indonesia',
                'image_url'  => 'src/images/profile-2.jpg',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name'       => 'Bruno Oleo',
                'position'   => 'Customer Relations',
                'location'   => 'Orchard, Singapore',
                'image_url'  => 'src/images/profile-3.jpg',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name'       => 'Sami Kimi',
                'position'   => 'Senior 3D Designer',
                'location'   => 'Ho Chi Min, Vietnam',
                'image_url'  => 'src/images/profile-4.jpg',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name'       => 'Wibowo Putra',
                'position'   => 'Senior 3D Designer',
                'location'   => 'Ho Chi Min, Vietnam',
                'image_url'  => 'src/images/profile-5.jpg',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name'       => 'Putri Emily',
                'position'   => 'Chief Executive Officer',
                'location'   => 'Shanghai, China',
                'image_url'  => 'src/images/profile-6.jpg',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name'       => 'Yuyan Chin',
                'position'   => 'Product Manager',
                'location'   => 'Bali, Indonesia',
                'image_url'  => 'src/images/profile-7.jpg',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }
}
