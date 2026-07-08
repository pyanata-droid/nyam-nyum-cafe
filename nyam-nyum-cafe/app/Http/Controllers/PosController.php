<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PosController extends Controller
{
    public function index()
    {
        $categories = Category::with('products')->get();

        $cart = session()->get('cart', []);

        return view('pos.index', compact('categories', 'cart'));
    }

    public function addToCart(Product $product)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$product->id])) {

            $cart[$product->id]['qty']++;

            $cart[$product->id]['subtotal'] =
                $cart[$product->id]['qty'] * $cart[$product->id]['price'];

        } else {

            $cart[$product->id] = [

                'id' => $product->id,
                'name' => $product->name,
                'price' => $product->price,
                'qty' => 1,
                'subtotal' => $product->price,

            ];

        }

        session()->put('cart', $cart);

        return back();
    }

    public function checkout()
    {
        $cart = session('cart', []);

        if (count($cart) == 0) {

            return back()->with('error', 'Keranjang masih kosong.');

        }

        $total = collect($cart)->sum('subtotal');

        $transaction = Transaction::create([

            'user_id' => Auth::id(),
            'total' => $total,

        ]);

        foreach ($cart as $item) {

            TransactionDetail::create([

                'transaction_id' => $transaction->id,
                'product_id' => $item['id'],
                'qty' => $item['qty'],
                'price' => $item['price'],
                'subtotal' => $item['subtotal'],

            ]);

            Product::find($item['id'])->decrement('stock', $item['qty']);

        }

        session()->forget('cart');

        return back()->with('success', 'Transaksi berhasil.');

    }
}