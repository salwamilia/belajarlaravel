<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('category_products')->insert([
            [
            'id' => 1,
                'category_name' => 'Makanan US',
                'description' => 'Berisikan list makanan sedap khas Amerika',
                'created_at' => now()
            ],
            [
                'id' => 2,
                'category_name' => 'Makanan Asia',
                'description' => 'Berisikan list makanan sedap khas Asia',
                'created_at' => now()
            ],
            [
                'id' => 3,
                'category_name' => 'Makanan Ringan',
                'description' => 'Berisikan list makanan ringan',
                'created_at' => now()
            ]
        ]);

    }
}
