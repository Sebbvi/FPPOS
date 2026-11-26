<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Product;
use App\Models\Sale;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SaleController extends Controller
{
    public function create()
    {
        $products = Product::where('is_archived', false)
            ->where('stock_quantity', '>', 0)
            ->orderBy('name', 'asc')
            ->get();

        $customers = Customer::orderBy('full_name', 'asc')->get();

        return view('sales.create', compact('products', 'customers'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'product_id'  => 'required|exists:products,id',
            'customer_id' => 'nullable|exists:customers,id',
            'quantity'    => 'required|integer|min:1',
        ]);

        try {
            DB::transaction(function () use ($data) {
                $product = Product::findOrFail($data['product_id']);

                if ($product->is_archived) {
                    throw new Exception('This product is archived and cannot be sold.');
                }

                if ($data['quantity'] > $product->stock_quantity) {
                    throw new Exception('Insufficient stock. Only ' . $product->stock_quantity . ' left.');
                }

                $totalPrice = $product->price * $data['quantity'];

                Sale::create([
                    'product_id'  => $product->id,
                    'customer_id' => $data['customer_id'] ?? null,
                    'sold_by'     => Auth::id(),
                    'quantity'    => $data['quantity'],
                    'total_price' => $totalPrice,
                ]);

                $product->stock_quantity = $product->stock_quantity - $data['quantity'];
                $product->save();
            });

            return redirect('/pos')->with('success', 'Sale recorded and stock updated!');
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage())->withInput();
        }
    }

    public function history()
    {
        $sales = Sale::with(['product', 'customer', 'seller'])
            ->orderBy('id', 'desc')
            ->get();

        $grandTotal = $sales->sum('total_price');

        return view('sales.history', compact('sales', 'grandTotal'));
    }
}
