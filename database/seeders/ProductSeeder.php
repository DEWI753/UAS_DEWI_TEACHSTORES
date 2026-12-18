<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'name' => 'Laptop ASUS Vivobook',
                'descriptions' => 'Laptop ASUS Vivobook untuk kebutuhan kerja, kuliah, dan belajar.',
                'price' => 7500000,
                'stock' => 10,
            ],
            [
                'name' => 'Smartphone Samsung Galaxy S23',
                'descriptions' => 'Smartphone Samsung Galaxy S23 dengan performa tinggi dan desain modern.',
                'price' => 12000000,
                'stock' => 15,
            ],
            [
                'name' => 'Laptop Lenovo IdeaPad Slim 3',
                'descriptions' => 'Laptop Lenovo untuk produktivitas, pekerjaan kantor, dan kegiatan kuliah.',
                'price' => 6800000,
                'stock' => 8,
            ],
            [
                'name' => 'Laptop Acer Aspire 5',
                'descriptions' => 'Laptop Acer Aspire 5 untuk pekerjaan dan kebutuhan sehari-hari.',
                'price' => 8200000,
                'stock' => 7,
            ],
            [
                'name' => 'Mouse Logitech Wireless',
                'descriptions' => 'Mouse wireless Logitech yang praktis dan nyaman digunakan.',
                'price' => 175000,
                'stock' => 25,
            ],
            [
                'name' => 'Keyboard Mechanical',
                'descriptions' => 'Keyboard mechanical untuk mengetik dan kebutuhan gaming.',
                'price' => 450000,
                'stock' => 12,
            ],
            [
                'name' => 'Monitor LED 24 Inch',
                'descriptions' => 'Monitor LED 24 inch dengan tampilan jernih untuk bekerja.',
                'price' => 1850000,
                'stock' => 9,
            ],
            [
                'name' => 'Headset Gaming',
                'descriptions' => 'Headset dengan mikrofon dan audio untuk bermain game maupun meeting.',
                'price' => 350000,
                'stock' => 18,
            ],
        ];

        foreach ($products as $item) {
            Product::updateOrCreate(
                ['name' => $item['name']],
                [
                    'descriptions' => $item['descriptions'],
                    'price' => $item['price'],
                    'stock' => $item['stock'],
                ]
            );
        }
    }
}
