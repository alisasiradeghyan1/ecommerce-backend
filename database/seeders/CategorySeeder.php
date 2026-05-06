<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('categories')->insert([
            [
                'title' => 'Men',
                'parent_id' => null,
            ],
            [
                'title' => 'Women',
                'parent_id' => null,
            ],
            [
                'title' => 'Kids',
                'parent_id' => null,
            ],
            [
                'title' => 'Shoes',
                'parent_id' => 1,
            ],
            [
                'title' => 'Shoes',
                'parent_id' => 2,
            ],
            [
                'title' => 'Shoes',
                'parent_id' => 3,
            ],
            [
                'title' => 'Pants',
                'parent_id' => 1,
            ],
            [
                'title' => 'Dresses',
                'parent_id' => 3,
            ],
            [
                'title' => 't-shirts',
                'parent_id' => 1,
            ],
            [
                'title' => 't-shirts',
                'parent_id' => 2,
            ],
            [
                'title' => 'Dresses',
                'parent_id' => 2,
            ],
        ]);
    }
}
