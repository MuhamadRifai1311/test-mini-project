<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
    $now = Carbon::now();

    $categories = [
        ['name' => 'Electronics', 'code' => 'ELEC', 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
        ['name' => 'Furniture',   'code' => 'FURN', 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
        ['name' => 'Stationery',  'code' => 'STAT', 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
        ['name' => 'Consumables', 'code' => 'CONS', 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
        ['name' => 'Software',    'code' => 'SOFT', 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
    ];

    DB::table('categories')->insert($categories);
    }
}
