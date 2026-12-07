<?php

namespace Database\Seeders;

use App\Models\Customer;
use Illuminate\Database\Seeder;

class CustomerSeeder extends Seeder
{
    public function run(): void
    {
        Customer::updateOrCreate(['email' => 'budi@contoh.test'], [
            'name' => 'Budi Santoso', 'phone' => '081200000001', 'address' => 'Jl. Merdeka No. 1, Jakarta',
        ]);
        Customer::updateOrCreate(['email' => 'sari@contoh.test'], [
            'name' => 'Sari Wulandari', 'phone' => '081200000002', 'address' => 'Jl. Melati No. 7, Bandung',
        ]);

        Customer::factory()->count(5)->create();
    }
}
