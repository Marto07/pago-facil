<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Category::insert([
            ['name' => 'Electronicos', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Libros', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Ropa', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
