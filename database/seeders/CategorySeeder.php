<?php
namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void {
        $categories = ['Electronics', 'Office Supplies', 'Food & Beverage', 'Raw Materials', 'Packaging'];
        foreach ($categories as $name) {
            Category::create(['name' => $name, 'description' => "Category for {$name}"]);
        }
    }
}