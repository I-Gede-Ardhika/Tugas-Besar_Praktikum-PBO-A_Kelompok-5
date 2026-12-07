<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /** Data dummy dirancang sendiri (bukan dataset publik). */
    public function run(): void
    {
        $data = [
            ['laptop',     'Laptop Nusantara Pro 14',     'LTP-NP14', 12500000, 15],
            ['laptop',     'Laptop Nusantara Air 13',     'LTP-NA13',  9800000, 20],
            ['smartphone', 'Ponsel Garuda X1',            'PHN-GX1',   5500000, 30],
            ['smartphone', 'Ponsel Garuda Lite',          'PHN-GL1',   2300000, 50],
            ['televisi',   'TV Pelangi LED 43 Inci',      'TV-PL43',   4200000, 12],
            ['audio',      'Headphone Gema Bass',         'AUD-GB1',    650000, 40],
            ['audio',      'Speaker Bluetooth Alunan',    'AUD-SB2',    480000, 35],
            ['aksesoris',  'Charger Cepat 65W Kilat',     'ACC-CK65',   250000, 100],
            ['aksesoris',  'Mouse Nirkabel Lincah',       'ACC-ML1',    150000, 80],
        ];

        foreach ($data as [$slug, $name, $sku, $price, $stock]) {
            Product::updateOrCreate(['sku' => $sku], [
                'category_id' => Category::where('slug', $slug)->firstOrFail()->id,
                'name'        => $name,
                'description' => "Produk elektronik {$name}.",
                'price'       => $price,
                'stock'       => $stock,
            ]);
        }
    }
}
