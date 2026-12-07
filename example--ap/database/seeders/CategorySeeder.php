<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Laptop', 'Smartphone', 'Televisi', 'Audio', 'Aksesoris'] as $name) {
            Category::updateOrCreate(['slug' => strtolower($name)], ['name' => $name]);
        }
    }
}
