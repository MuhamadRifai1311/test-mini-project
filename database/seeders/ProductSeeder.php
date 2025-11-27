<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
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
                'category_id' => 1,
                'name' => 'Sample Product A',
                'code' => 'PROD-A-001',
                'is_active' => true,
                'user_created_id' => 1,
                'img_url' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category_id' => 1,
                'name' => 'Sample Product B',
                'code' => 'PROD-B-001',
                'is_active' => true,
                'user_created_id' => 1,
                'img_url' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category_id' => 2,
                'name' => 'Sample Product C',
                'code' => 'PROD-C-001',
                'is_active' => false,
                'user_created_id' => 1,
                'img_url' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category_id' => 3,
                'name' => 'Sample Product D',
                'code' => 'PROD-D-001',
                'is_active' => true,
                'user_created_id' => 1,
                'img_url' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category_id' => 4,
                'name' => 'Sample Product E',
                'code' => 'PROD-E-001',
                'is_active' => true,
                'user_created_id' => 1,
                'img_url' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}