<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Umkm;
use App\Models\Category;
use App\Models\Product;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $kuliner = Category::firstOrCreate(
            ['slug' => 'kuliner'],
            [
                'name' => 'Kuliner',
                'description' => 'Produk makanan dan minuman lokal',
                'is_active' => true,
            ]
        );

        $fashion = Category::firstOrCreate(
            ['slug' => 'fashion'],
            [
                'name' => 'Fashion',
                'description' => 'Produk fashion lokal',
                'is_active' => true,
            ]
        );

        $umkm = Umkm::firstOrCreate(
            ['slug' => 'umkm-contoh'],
            [
                'name' => 'UMKM Contoh Balikpapan',
                'description' => 'Contoh pelaku usaha lokal',
                'address' => 'Balikpapan, Kalimantan Timur',
                'phone' => '081234567890',
                'whatsapp' => '081234567890',
                'is_active' => true,
            ]
        );

        Product::firstOrCreate(
            ['slug' => 'amplang-ikan'],
            [
                'umkm_id' => $umkm->id,
                'category_id' => $kuliner->id,
                'name' => 'Amplang Ikan',
                'description' => 'Camilan khas Kalimantan Timur.',
                'price' => 25000,
                'stock' => 50,
                'image' => 'images/products/amplang.jpeg',
                'status' => 'published',
            ]
        );

        Product::firstOrCreate(
            ['slug' => 'keripik-pisang'],
            [
                'umkm_id' => $umkm->id,
                'category_id' => $kuliner->id,
                'name' => 'Keripik Pisang',
                'description' => 'Keripik pisang renyah.',
                'price' => 15000,
                'stock' => 30,
                'image' => 'images/products/keripik-pisang.png',
                'status' => 'published',
            ]
        );

        Product::firstOrCreate(
            ['slug' => 'kaos-borneo'],
            [
                'umkm_id' => $umkm->id,
                'category_id' => $fashion->id,
                'name' => 'Kaos Borneo',
                'description' => 'Kaos bertema Kalimantan.',
                'price' => 75000,
                'stock' => 20,
                'image' => 'images/products/kaos-borneo.jpg',
                'status' => 'published',
            ]
        );
    }
}
