<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use App\Models\Setting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Seed Users
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Kasir POS',
            'email' => 'kasir@gmail.com',
            'password' => Hash::make('kasir123'),
            'role' => 'kasir',
        ]);

        User::create([
            'name' => 'Manager Toko',
            'email' => 'manager@gmail.com',
            'password' => Hash::make('manager123'),
            'role' => 'manager',
        ]);

        // 2. Seed Categories
        $catMakanan = Category::create([
            'name' => 'Makanan',
            'slug' => 'makanan',
        ]);

        $catMinuman = Category::create([
            'name' => 'Minuman',
            'slug' => 'minuman',
        ]);

        $catSnack = Category::create([
            'name' => 'Snack',
            'slug' => 'snack',
        ]);

        // 3. Seed Products (10 items)
        $products = [
            // Makanan
            [
                'category_id' => $catMakanan->id,
                'name' => 'Nasi Goreng Spesial',
                'sku' => 'MKN-001',
                'price' => 25000,
                'cost_price' => 15000,
                'stock' => 50,
                'min_stock' => 10,
                'image' => null,
            ],
            [
                'category_id' => $catMakanan->id,
                'name' => 'Mie Goreng Seafood',
                'sku' => 'MKN-002',
                'price' => 28000,
                'cost_price' => 17000,
                'stock' => 40,
                'min_stock' => 10,
                'image' => null,
            ],
            [
                'category_id' => $catMakanan->id,
                'name' => 'Ayam Bakar Madu',
                'sku' => 'MKN-003',
                'price' => 30000,
                'cost_price' => 20000,
                'stock' => 30,
                'min_stock' => 5,
                'image' => null,
            ],
            [
                'category_id' => $catMakanan->id,
                'name' => 'Sate Ayam Madura',
                'sku' => 'MKN-004',
                'price' => 22000,
                'cost_price' => 14000,
                'stock' => 45,
                'min_stock' => 8,
                'image' => null,
            ],
            // Minuman
            [
                'category_id' => $catMinuman->id,
                'name' => 'Es Teh Manis',
                'sku' => 'MNM-001',
                'price' => 5000,
                'cost_price' => 2000,
                'stock' => 100,
                'min_stock' => 15,
                'image' => null,
            ],
            [
                'category_id' => $catMinuman->id,
                'name' => 'Es Jeruk Peras',
                'sku' => 'MNM-002',
                'price' => 8000,
                'cost_price' => 3500,
                'stock' => 60,
                'min_stock' => 10,
                'image' => null,
            ],
            [
                'category_id' => $catMinuman->id,
                'name' => 'Kopi Susu Aren',
                'sku' => 'MNM-003',
                'price' => 15000,
                'cost_price' => 7000,
                'stock' => 40,
                'min_stock' => 5,
                'image' => null,
            ],
            // Snack
            [
                'category_id' => $catSnack->id,
                'name' => 'Kentang Goreng Krispi',
                'sku' => 'SNK-001',
                'price' => 12000,
                'cost_price' => 6000,
                'stock' => 35,
                'min_stock' => 5,
                'image' => null,
            ],
            [
                'category_id' => $catSnack->id,
                'name' => 'Pisang Goreng Keju',
                'sku' => 'SNK-002',
                'price' => 10000,
                'cost_price' => 5000,
                'stock' => 25,
                'min_stock' => 5,
                'image' => null,
            ],
            [
                'category_id' => $catSnack->id,
                'name' => 'Cireng Rujak',
                'sku' => 'SNK-003',
                'price' => 9000,
                'cost_price' => 4000,
                'stock' => 30,
                'min_stock' => 5,
                'image' => null,
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }

        // 4. Seed Settings
        Setting::setValue('shop_name', 'Toko Berkah POS');
        Setting::setValue('shop_address', 'Jl. Merdeka No. 45, Bandung');
        Setting::setValue('shop_phone', '081234567890');
        Setting::setValue('shop_logo', '');
        Setting::setValue('tax_percentage', '11');
        Setting::setValue('receipt_format', 'simple');
    }
}
