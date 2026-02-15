<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'name' => 'Bibit Mangrove Rhizophora',
                'description' => 'Bibit mangrove unggul untuk penanaman di area pesisir berlumpur.',
                'price' => 15000,
                'status' => 'active',
            ],
            [
                'name' => 'Bibit Bakau Minyak',
                'description' => 'Varietas bakau yang memiliki daya serap karbon sangat tinggi.',
                'price' => 20000,
                'status' => 'active',
            ],
            [
                'name' => 'Bibit Lamun (Seagrass)',
                'description' => 'Tanaman laut untuk memperbaiki ekosistem bawah air dan stok karbon.',
                'price' => 35000,
                'status' => 'active',
            ],
            [
                'name' => 'Paket Adopsi Terumbu Karang',
                'description' => 'Restorasi satu fragmen terumbu karang di kawasan konservasi.',
                'price' => 50000,
                'status' => 'active',
            ],
            [
                'name' => 'Pupuk Organik Pesisir',
                'description' => 'Pupuk khusus untuk mempercepat pertumbuhan bibit di lahan salin.',
                'price' => 10000,
                'status' => 'inactive',
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}