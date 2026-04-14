<?php
namespace Database\Seeders;

use App\Models\Product;
use App\Models\Category;
use App\Models\Supplier;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void {
        $category = Category::first();
        $supplier = Supplier::first();

        $products = [
            ['name' => 'Laptop ASUS X415', 'unit' => 'pcs', 'purchase_price' => 8000000, 'selling_price' => 9500000, 'stock' => 15, 'min_stock' => 5],
            ['name' => 'Kertas A4 80gsm',  'unit' => 'rim', 'purchase_price' => 45000,   'selling_price' => 55000,   'stock' => 200, 'min_stock' => 50],
            ['name' => 'Pulpen Pilot G2',  'unit' => 'box', 'purchase_price' => 30000,   'selling_price' => 40000,   'stock' => 3,  'min_stock' => 10],
        ];

        foreach ($products as $i => $data) {
            Product::create(array_merge($data, [
                'code'        => 'PRD' . str_pad($i + 1, 5, '0', STR_PAD_LEFT),
                'category_id' => $category->id,
                'supplier_id' => $supplier->id,
            ]));
        }
    }
}