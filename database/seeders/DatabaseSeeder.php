<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Product;
use App\Models\Sale;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Admin & Staff Users with Auto-Generated Avatars
        $admin = User::create([
            'username'  => 'admin',
            'full_name' => 'System Administrator',
            'password'  => Hash::make('admin123'),
            'avatar'    => $this->makeSampleImage('uploads/avatars', 'admin.jpg', 150, 150, [44, 62, 80], 'ADMIN'),
        ]);

        $cashier = User::create([
            'username'  => 'cashier1',
            'full_name' => 'Maria Clara',
            'password'  => Hash::make('cashier123'),
            'avatar'    => $this->makeSampleImage('uploads/avatars', 'cashier1.jpg', 150, 150, [24, 188, 156], 'MARIA'),
        ]);

        // 2. Sample Products with Auto-Generated 300x300 Thumbnails
        $p1 = Product::create([
            'name'           => 'Iced Spanish Latte',
            'price'          => 135.00,
            'stock_quantity' => 25,
            'image'          => $this->makeSampleImage('uploads/products', 'spanish_latte.jpg', 300, 300, [139, 90, 43], 'SPANISH LATTE'),
            'is_archived'    => false,
        ]);

        $p2 = Product::create([
            'name'           => 'Caramel Macchiato',
            'price'          => 150.00,
            'stock_quantity' => 20,
            'image'          => $this->makeSampleImage('uploads/products', 'caramel_macchiato.jpg', 300, 300, [184, 115, 51], 'CARAMEL MACCHIATO'),
            'is_archived'    => false,
        ]);

        $p3 = Product::create([
            'name'           => 'Matcha Green Tea Latte',
            'price'          => 145.00,
            'stock_quantity' => 15,
            'image'          => $this->makeSampleImage('uploads/products', 'matcha_latte.jpg', 300, 300, [85, 139, 47], 'MATCHA LATTE'),
            'is_archived'    => false,
        ]);

        $p4 = Product::create([
            'name'           => 'Classic Ensaymada',
            'price'          => 65.00,
            'stock_quantity' => 30,
            'image'          => $this->makeSampleImage('uploads/products', 'ensaymada.jpg', 300, 300, [218, 165, 32], 'ENSAYMADA'),
            'is_archived'    => false,
        ]);

        $p5 = Product::create([
            'name'           => 'Chicken Ham & Cheese Panini',
            'price'          => 160.00,
            'stock_quantity' => 12,
            'image'          => $this->makeSampleImage('uploads/products', 'panini.jpg', 300, 300, [192, 57, 43], 'CHICKEN PANINI'),
            'is_archived'    => false,
        ]);

        $p6 = Product::create([
            'name'           => 'Chocolate Chip Cookie',
            'price'          => 55.00,
            'stock_quantity' => 40,
            'image'          => $this->makeSampleImage('uploads/products', 'cookie.jpg', 300, 300, [101, 67, 33], 'CHOCO COOKIE'),
            'is_archived'    => false,
        ]);

        // 3. Sample Customers
        $c1 = Customer::create([
            'full_name' => 'Juan Dela Cruz',
            'email'     => 'juan.delacruz@example.com',
            'phone'     => '09171234567',
        ]);

        $c2 = Customer::create([
            'full_name' => 'Angela Reyes',
            'email'     => 'angela.reyes@example.com',
            'phone'     => '09189876543',
        ]);

        $c3 = Customer::create([
            'full_name' => 'Mark Anthony Santos',
            'email'     => null,
            'phone'     => '09205551234',
        ]);

        // 4. Sample Completed Sales
        Sale::create([
            'product_id'  => $p1->id,
            'customer_id' => $c1->id,
            'sold_by'     => $admin->id,
            'quantity'    => 2,
            'total_price' => 270.00,
        ]);

        Sale::create([
            'product_id'  => $p4->id,
            'customer_id' => $c2->id,
            'sold_by'     => $cashier->id,
            'quantity'    => 3,
            'total_price' => 195.00,
        ]);

        Sale::create([
            'product_id'  => $p5->id,
            'customer_id' => null,
            'sold_by'     => $cashier->id,
            'quantity'    => 1,
            'total_price' => 160.00,
        ]);
    }

    private function makeSampleImage($folder, $filename, $width, $height, $rgb, $label)
    {
        $dir = public_path($folder);
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $img = imagecreatetruecolor($width, $height);
        $bg = imagecolorallocate($img, $rgb[0], $rgb[1], $rgb[2]);
        $border = imagecolorallocate($img, 255, 255, 255);
        $white = imagecolorallocate($img, 255, 255, 255);

        imagefill($img, 0, 0, $bg);
        imagerectangle($img, 12, 12, $width - 13, $height - 13, $border);

        $font = 5;
        $textWidth = imagefontwidth($font) * strlen($label);
        $textHeight = imagefontheight($font);
        $x = (int) (($width - $textWidth) / 2);
        $y = (int) (($height - $textHeight) / 2);

        imagestring($img, $font, $x, $y, $label, $white);

        $relativePath = $folder . '/' . $filename;
        imagejpeg($img, public_path($relativePath), 85);
        imagedestroy($img);

        return $relativePath;
    }
}
