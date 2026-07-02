<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@kelapaseger.test'],
            [
                'name' => 'Admin Kelapa Seger',
                'phone' => '085263000915',
                'address' => 'Sungai Bangekk, Kampus 3',
                'password' => Hash::make('admin12345'),
                'is_admin' => true,
            ]
        );

        User::updateOrCreate(
            ['email' => 'pelanggan@kelapaseger.test'],
            [
                'name' => 'Pelanggan Kelapa Seger',
                'phone' => '081234567890',
                'address' => 'Padang',
                'password' => Hash::make('user12345'),
                'is_admin' => false,
            ]
        );

        $products = [
            [
                'name' => 'Es Kelapa Muda Original',
                'slug' => 'es-kelapa-muda-original',
                'emoji' => '🥥',
                'image' => 'assets/flyer-poster.png',
                'short_description' => 'Seger alami, manisnya pas.',
                'description' => 'Kelapa muda pilihan dengan es batu segar, cocok untuk pelepas dahaga tanpa pemanis buatan.',
                'price' => 10000,
            ],
            [
                'name' => 'Es Kelapa Jeruk Nipis',
                'slug' => 'es-kelapa-jeruk-nipis',
                'emoji' => '🍋',
                'image' => 'assets/flyer-poster.png',
                'short_description' => 'Seger dengan asam jeruk nipis.',
                'description' => 'Perpaduan air kelapa muda asli dan jeruk nipis yang ringan, segar, dan bikin mood naik.',
                'price' => 12000,
            ],
            [
                'name' => 'Es Kelapa Madu',
                'slug' => 'es-kelapa-madu',
                'emoji' => '🍯',
                'image' => 'assets/flyer-poster.png',
                'short_description' => 'Manis alami dari madu.',
                'description' => 'Kelapa muda dingin dengan sentuhan madu asli untuk rasa yang lembut dan tetap natural.',
                'price' => 13000,
            ],
        ];

        foreach ($products as $product) {
            Product::updateOrCreate(
                ['slug' => $product['slug']],
                $product + ['is_available' => true]
            );
        }
    }
}
