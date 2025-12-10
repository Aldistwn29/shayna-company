<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PrincipleTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = Carbon::now();
        DB::table('principles')->insert([
            [
                'title'       => 'Prioritize Trust',
                'description' => 'Shayna is an award-winning ametia construction company with lorem',
                'image_url'   => 'https://cdn.builder.io/api/v1/image/assets/TEMP/b5a569c1f309af403f090d1931713e1ed58b0d8e?placeholderIfAbsent=true',
                'icon_svg'    => '<svg width="55" height="55" ... </svg>', // isi penuh dari snippet
                'is_active'   => true,
                'sort_order'  => 1,
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'title'       => 'Professional People',
                'description' => 'Shayna is an award-winning ametia construction company with lorem',
                'image_url'   => 'https://cdn.builder.io/api/v1/image/assets/TEMP/71452698811e963649f8b62dc31a2a07d4aa0908?placeholderIfAbsent=true',
                'icon_svg'    => '<svg width="56" height="55" ... </svg>',
                'is_active'   => true,
                'sort_order'  => 2,
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'title'       => 'Eco Friendly Concept',
                'description' => 'Shayna is an award-winning ametia construction company with lorem',
                'image_url'   => 'https://cdn.builder.io/api/v1/image/assets/TEMP/1e9a3df0e3b09ee5086454bddceee91afd9f7189?placeholderIfAbsent=true',
                'icon_svg'    => '<svg width="56" height="55" ... </svg>',
                'is_active'   => true,
                'sort_order'  => 3,
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
        ]);
    }
}
