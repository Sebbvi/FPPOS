<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index()
    {
        $activeProducts = Product::where('is_archived', false)->orderBy('id', 'desc')->get();
        $archivedProducts = Product::where('is_archived', true)->orderBy('id', 'desc')->get();

        return view('products.index', compact('activeProducts', 'archivedProducts'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'           => 'required|string|max:255',
            'price'          => 'required|numeric|min:0.01',
            'stock_quantity' => 'required|integer|min:0',
            'image'          => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:4096',
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $this->processImage($request->file('image'), 'uploads/products', 300, 300);
        }

        $data['is_archived'] = false;
        Product::create($data);

        return redirect('/products')->with('success', 'Product added successfully.');
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'name'           => 'required|string|max:255',
            'price'          => 'required|numeric|min:0.01',
            'stock_quantity' => 'required|integer|min:0',
            'image'          => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:4096',
        ]);

        if ($request->hasFile('image')) {
            if ($product->image && file_exists(public_path($product->image))) {
                @unlink(public_path($product->image));
            }
            $data['image'] = $this->processImage($request->file('image'), 'uploads/products', 300, 300);
        }

        $product->update($data);

        return redirect('/products')->with('success', 'Product updated successfully.');
    }

    public function toggleArchive(Product $product)
    {
        $product->update(['is_archived' => !$product->is_archived]);

        $status = $product->is_archived ? 'archived' : 'restored';
        return redirect('/products')->with('success', "Product {$status} successfully.");
    }

    private function processImage($file, string $folder, int $targetW, int $targetH): string
    {
        $raw = file_get_contents($file->getRealPath());
        $src = imagecreatefromstring($raw);

        $srcW = imagesx($src);
        $srcH = imagesy($src);

        $dst = imagecreatetruecolor($targetW, $targetH);
        $white = imagecolorallocate($dst, 255, 255, 255);
        imagefill($dst, 0, 0, $white);

        imagecopyresampled($dst, $src, 0, 0, 0, 0, $targetW, $targetH, $srcW, $srcH);

        $dir = public_path($folder);
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $filename = Str::random(20) . '.jpg';
        $relativePath = $folder . '/' . $filename;

        imagejpeg($dst, public_path($relativePath), 85);

        imagedestroy($src);
        imagedestroy($dst);

        return $relativePath;
    }
}
