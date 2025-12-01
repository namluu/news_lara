<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $categories = ['Thời sự', 'Thế giới', 'Kinh doanh', 'Khoa học', 'Sức khỏe', 'Thể thao', 'Giải trí', 'Du lịch'];
        foreach ($categories as $category) {
            Category::factory()->create([
                'name' => $category,
                'url' => Str::slug($category),
            ]);
        }
    }
}
