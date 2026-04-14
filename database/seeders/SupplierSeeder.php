<?php
namespace Database\Seeders;

use App\Models\Supplier;
use Illuminate\Database\Seeder;

class SupplierSeeder extends Seeder
{
    public function run(): void {
        $suppliers = [
            ['name' => 'PT Sumber Makmur', 'email' => 'info@sumbermakmur.com', 'phone' => '021-5551234', 'contact_person' => 'Budi Santoso'],
            ['name' => 'CV Maju Bersama',  'email' => 'cv@majubersama.com',    'phone' => '021-5559876', 'contact_person' => 'Dewi Rahayu'],
            ['name' => 'UD Karya Utama',   'email' => 'ud@karyautama.co.id',   'phone' => '022-4445678', 'contact_person' => 'Ahmad Fauzi'],
        ];
        foreach ($suppliers as $i => $data) {
            Supplier::create(array_merge($data, ['code' => 'SUP' . str_pad($i + 1, 4, '0', STR_PAD_LEFT)]));
        }
    }
}