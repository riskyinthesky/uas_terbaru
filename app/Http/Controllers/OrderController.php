<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function create($product_id)
    {
        $product = DB::table('products')->where('id', $product_id)->first();

        if (!$product) {
            abort(404, 'Produk tidak ditemukan');
        }

        return view('orders.create', compact('product'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id'       => 'required|exists:products,id',
            'customer_name'    => 'required|string|max:100',
            'customer_address' => 'required|string',
            'customer_phone'   => 'required|string|max:20',
            'size'             => 'required|string',
            'quantity'         => 'required|integer|min:1',
            'payment_method'   => 'required'
        ]);

        $product = DB::table('products')->where('id', $request->product_id)->first();

        if (!$product) {
            abort(404, 'Produk tidak ditemukan');
        }

      

        $totalPrice = $product->price * $request->quantity;

        DB::table('orders')->insert([
            'customer_name'    => $request->customer_name,
            'customer_address' => $request->customer_address,
            'customer_phone'   => $request->customer_phone,
            'product_id'       => $request->product_id,
            'size'             => $request->size,
            'quantity'         => $request->quantity,
            'total_price'      => $totalPrice,
            'payment_method'   => 'COD',
            'status'           => 'pending',
            'order_date'       => now(), 
            'created_at'       => now(),
            'updated_at'       => now(),
        ]);



        return redirect('/products')->with('success', 'Pesanan berhasil dibuat (COD)');
    }
}
