<?php

namespace Database\Factories;

use App\Models\Principle;
use Illuminate\Database\Eloquent\Factories\Factory;

class PrincipleFactory extends Factory
{
    protected $model = Principle::class;

    public function definition(): array
    {
        return [
            'title' => $this->faker->unique()->sentence(3),
            'description' => $this->faker->paragraph(),
            'image_url' => $this->faker->imageUrl(800, 600, 'business'),
            'icon_svg' => '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"><rect width="24" height="24" fill="#f59e0b"/></svg>',
            'is_active' => $this->faker->boolean(90),
            'sort_order' => $this->faker->numberBetween(1, 50),
        ];
    }
}

