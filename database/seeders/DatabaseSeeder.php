<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. إنشاء حساب مدير (Admin) للوحة التحكم
        User::create([
            'name' => 'Heba Admin',
            'email' => 'admin@gomerry.com',
            'password' => Hash::make('password123'),
          
        ]);

        // 2. إنشاء التصنيفات الأربعة
        $trees = Category::create(['name' => 'Christmas Trees', 'slug' => 'christmas-trees']);
        $ornaments = Category::create(['name' => 'Ornaments', 'slug' => 'ornaments']);
        $gifts = Category::create(['name' => 'Gift Boxes', 'slug' => 'gift-boxes']);
        $decor = Category::create(['name' => 'Festive Decor', 'slug' => 'festive-decor']);

        // 3. إضافة المنتجات وربطها بالتصنيفات
        $products = [
            [
                'category_id' => $trees->id,
                'name' => 'Premium Christmas Tree',
                'description' => 'A beautifully crafted Christmas tree to bring holiday cheer.',
                'price' => 199.99,
                'old_price' => 249.99,
                'image' => 'storage/app/products/crismastree.jpg',
                'is_featured' => true,
                'Stock_quantity' => 10,
            ],
            [
                'category_id' => $ornaments->id,
                'name' => 'Festive Ornaments Set',
                'description' => 'A set of colorful ornaments to decorate your tree.',
                'price' => 29.99,
                'old_price' => 39.99,
                'image' => 'storage/app/products/bolls.jpg',
                  'is_featured' => true,
                'Stock_quantity' => 10,
            ],
            [
                'category_id' => $gifts->id,
                'name' => 'Holiday Gift Box',
                'description' => 'A beautifully packaged gift box for the holiday season.',
                'price' => 49.99,
                'old_price' => 59.99,
                'image' => 'storage/app/products/bells.jpg',
                  'is_featured' => true,
                'Stock_quantity' => 10,
            ],
            [
                'category_id' => $decor->id,
                'name' => 'Festive Decor Set',
                'description' => 'A set of festive decorations to enhance your home ambiance.',
                'price' => 79.99,
                'old_price' => 99.99,
                'image' => 'storage/app/products/candels.jpg',
                  'is_featured' => true,
                'Stock_quantity' => 10,
            ],
            [
                 'category_id' => $trees->id,
                'name' => 'Premium Christmas Tree',
                'description' => 'A beautifully crafted Christmas tree to bring holiday cheer.',
                'price' => 99.99,
                'old_price' => 249.99,
                'image' => 'storage/app/products/tt.jpg',
                'is_featured' => true,
                'Stock_quantity' => 10,
            ],
             [
                'category_id' => $decor->id,
                'name' => 'Festive Decor Set',
                'description' => 'A set of festive decorations to enhance your home ambiance.',
                'price' => 79.99,
                'old_price' => 99.99,
                'image' => 'storage/app/products/ddd.jpg',
                  'is_featured' => true,
                'Stock_quantity' => 10,
            ],
            [
                'category_id' => $trees->id,
                'name' => 'Premium Christmas Tree',
                'description' => 'A beautifully crafted Christmas tree to bring holiday cheer.',
                'price' => 99.99,
                'old_price' => 249.99,
                'image' => 'storage/app/products/trtr.jpg',
                'is_featured' => true,
                'Stock_quantity' => 10,
            ],
               [
                'category_id' => $gifts->id,
                'name' => 'Holiday Gift Box',
                'description' => 'A beautifully packaged gift box for the holiday season.',
                'price' => 49.99,
                'old_price' => 59.99,
                'image' => 'storage/app/products/gg.jpg',
                  'is_featured' => true,
                'Stock_quantity' => 10,
            ],
               [
                'category_id' => $gifts->id,
                'name' => 'Holiday Gift Box',
                'description' => 'A beautifully packaged gift box for the holiday season.',
                'price' => 49.99,
                'old_price' => 59.99,
                'image' => 'storage/app/products/ggg.jpg',
                  'is_featured' => true,
                'Stock_quantity' => 10,
            ],
               [
                'category_id' => $ornaments->id,
                'name' => 'Festive Ornaments Set',
                'description' => 'A set of colorful ornaments to decorate your tree.',
                'price' => 29.99,
                'old_price' => 39.99,
                'image' => 'storage/app/products/bb.jpg',
                  'is_featured' => true,
                'Stock_quantity' => 10,
            ],
               [
                'category_id' => $ornaments->id,
                'name' => 'Festive Ornaments Set',
                'description' => 'A set of colorful ornaments to decorate your tree.',
                'price' => 29.99,
                'old_price' => 39.99,
                'image' => 'storage/app/products/bbb.jpg',
                  'is_featured' => true,
                'Stock_quantity' => 10,
            ],
             [
                'category_id' => $decor->id,
                'name' => 'Festive Decor Set',
                'description' => 'A set of festive decorations to enhance your home ambiance.',
                'price' => 79.99,
                'old_price' => 99.99,
                'image' => 'storage/app/products/dd.jpg',
                  'is_featured' => true,
                'Stock_quantity' => 10,
            ],
            
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
