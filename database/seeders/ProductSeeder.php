<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $electronicsCategory    = \App\Models\Category::where('name', 'Electronicos')->first();
        $booksCategory          = \App\Models\Category::where('name', 'Libros')->first();
        $clothingCategory       = \App\Models\Category::where('name', 'Ropa')->first();

        Product::insert([
            [
                'title' => 'Samsung Galaxy S22',
                'description' => 'Telefono inteligente de última generación con pantalla AMOLED y cámara de alta resolución.',
                'price' => 500000.99,
                'stock' => 10,
                'currency_id' => 'ARS',
                'image_path' => 'products/smartphone.jpg',
                'image_url' => 'https://i5.walmartimages.com/asr/2b91677f-410c-404c-b99b-a759156ef78f.85105897839a928172ec1d542a4fb3d8.jpeg?odnHeight=612&odnWidth=612&odnBg=FFFFFF',
                'category_id' => $electronicsCategory->id,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'title' => 'Libro de cocina',
                'description' => 'Un libro de cocina que te mantiene interesado.',
                'price' => 25000.50,
                'stock' => 5,
                'currency_id' => 'ARS',
                'image_path' => 'products/novel_book.jpg',
                'image_url' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTk-AkQeBpmT_LPNUQ0tucrfNuJ7a5Nbw4wDw&s',
                'category_id' => $booksCategory->id,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'title' => 'Mouse Gamer',
                'description' => 'Un mouse gamer con alta precisión y diseño ergonómico.',
                'price' => 33450.00,
                'stock' => 3,
                'currency_id' => 'ARS',
                'image_path' => 'products/mouse.jpg',
                'image_url' => 'https://katech.com.ar/wp-content/uploads/x1-415-jpg.webp',
                'category_id' => $electronicsCategory->id,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'title' => 'Monitor de 24 pulgadas',
                'description' => 'Un monitor de alta resolución con pantalla de 24 pulgadas.',
                'price' => 199999.99,
                'stock' => 2,
                'currency_id' => 'ARS',
                'image_path' => 'products/monitor.jpg',
                'image_url' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRXRyqYhm19us-IXNJhnwvT45_8XXkPwIXXbA&s',
                'category_id' => $electronicsCategory->id,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'title' => 'Zapatos deportivos',
                'description' => 'Un par de zapatos deportivos cómodos y duraderos, ideales para correr o hacer ejercicio.',
                'price' => 37000.00,
                'stock' => 10,
                'currency_id' => 'ARS',
                'image_path' => 'products/sneakers.jpg',
                'image_url' => 'https://production.cdn.vaypol.com/variants/ree8uckl11ndda7h2kffkvjeylca/e82c8d6171dd25bb538f2e7263b5bc7dfc6a79352d85923074be76df53fbc6f4',
                'category_id' => $clothingCategory->id,
                'created_at' => now(),
                'updated_at' => now()
            ]
        ]);
    }
}
