<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['id' => 1, 'name' => 'Accessories', 'slug' => 'accessories'],
            ['id' => 2, 'name' => 'Phones', 'slug' => 'phones'],
            ['id' => 3, 'name' => 'Laptops', 'slug' => 'laptops'],
            ['id' => 4, 'name' => 'Others', 'slug' => 'others'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
