<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductsTableSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();
        $category = Category::first();

        DB::table('products')->insert([
            'name' => 'Produk A',
            'description' => 'Deskripsi untuk Produk A',
            'price' => 100,
            'stock' => 50,
            'category_id' => $category->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
