<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class ArticleFactory extends Factory
{
    public function definition()
    {
        return [
            'name' => $this->faker->sentence(10)
        ];
    }
}
