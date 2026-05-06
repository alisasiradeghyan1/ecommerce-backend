<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('products')->insert([
            [
                'id' => 1,
                'title' => 'Мужские Кроссовки Nike Blazer Mid Suede',
                'price' => 12999,
                'image' => '/sneakers/sneakers-1.jpg',
                'description' => 'Стильные замшевые кроссовки для повседневной носки.',
                'quantity' => 10,
                'category_id' => 1,
            ],
            [
                'id' => 2,
                'title' => 'Мужские Кроссовки Nike Air Max 270',
                'price' => 15600,
                'image' => '/sneakers/sneakers-2.jpg',
                'description' => 'Комфортные кроссовки с амортизацией Air Max.',
                'quantity' => 8,
                'category_id' => 1,
            ],
            [
                'id' => 3,
                'title' => 'Мужские Кроссовки Nike Blazer Mid Suede',
                'price' => 8499,
                'image' => '/sneakers/sneakers-3.jpg',
                'description' => 'Лёгкие и удобные кроссовки для активной жизни.',
                'quantity' => 12,
                'category_id' => 1,
            ],
            [
                'id' => 4,
                'title' => 'Кроссовки Puma X Aka Boku Future Rider',
                'price' => 7800,
                'image' => '/sneakers/sneakers-4.jpg',
                'description' => 'Яркий дизайн и комфорт на каждый день.',
                'quantity' => 7,
                'category_id' => 2,
            ],
            [
                'id' => 5,
                'title' => 'Кроссовки Future Rider',
                'price' => 9550,
                'image' => '/sneakers/sneakers-5.jpg',
                'description' => 'Лёгкие кроссовки с современным стилем.',
                'quantity' => 9,
                'category_id' => 2,
            ],
            [
                'id' => 6,
                'title' => 'Кроссовки Black Edition',
                'price' => 16999,
                'image' => '/sneakers/sneakers-6.jpg',
                'description' => 'Премиальные чёрные кроссовки с минималистичным дизайном.',
                'quantity' => 5,
                'category_id' => 2,
            ],
            [
                'id' => 7,
                'title' => 'Кроссовки Orange Boomb Edition',
                'price' => 7499,
                'image' => '/sneakers/sneakers-7.jpg',
                'description' => 'Яркие кроссовки для стильных образов.',
                'quantity' => 11,
                'category_id' => 2,
            ],
            [
                'id' => 8,
                'title' => 'Кроссовки Nike Air Max 270',
                'price' => 15600,
                'image' => '/sneakers/sneakers-8.jpg',
                'description' => 'Максимальный комфорт и современный дизайн.',
                'quantity' => 6,
                'category_id' => 3,
            ],
            [
                'id' => 9,
                'title' => 'Кроссовки Nike Air Force 1',
                'price' => 5900,
                'image' => '/sneakers/sneakers-9.jpg',
                'description' => 'Классические кроссовки, проверенные временем.',
                'quantity' => 15,
                'category_id' => 3,
            ],
            [
                'id' => 10,
                'title' => 'Кроссовки Adidas Ultraboost',
                'price' => 11500,
                'image' => '/sneakers/sneakers-10.jpg',
                'description' => 'Идеальны для бега и повседневного комфорта.',
                'quantity' => 10,
                'category_id' => 3,
            ],
            [
                'id' => 11,
                'title' => 'Кроссовки Puma Clyde All-Pro',
                'price' => 7600,
                'image' => '/sneakers/sneakers-11.jpg',
                'description' => 'Отличный выбор для спорта и активного отдыха.',
                'quantity' => 8,
                'category_id' => 3,
            ],
            [
                'id' => 12,
                'title' => 'Кроссовки Converse Chuck Taylor All-Star',
                'price' => 13000,
                'image' => '/sneakers/sneakers-12.jpg',
                'description' => 'Легендарные кеды с классическим дизайном.',
                'quantity' => 14,
                'category_id' => 3,
            ],
        ]);
    }
}
