<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    // Menampilkan halaman keranjang belanja
    public function index()
    {
        $cartItems = session()->get('cart', []);
        $total = 0;

        // Memastikan data produk selalu terupdate dan menghitung total
        foreach ($cartItems as $id => &$item) {
            $product = Product::find($id);
            if ($product) {
                $item['name'] = $product->name;
                $item['price'] = $product->price;
                $item['weight'] = $product->weight;
                $total += $item['price'] * $item['quantity'];
            } else {
                // Hapus item dari keranjang jika produk tidak ditemukan
                unset($cartItems[$id]);
            }
        }

        session()->put('cart', $cartItems); // Simpan kembali keranjang yang sudah diperbarui

        return view('cart.index', compact('cartItems', 'total'));
    }

    // Menambahkan produk ke keranjang
    public function add(Request $request, Product $product)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$product->id])) {
            $cart[$product->id]['quantity']++;
        } else {
            $cart[$product->id] = [
                "name" => $product->name,
                "quantity" => 1,
                "price" => $product->price,
                "weight" => $product->weight,
            ];
        }

        session()->put('cart', $cart);
        return redirect()->back()->with('success', 'Produk berhasil ditambahkan ke keranjang!');
    }

    // Memperbarui jumlah produk di keranjang
    public function update(Request $request)
    {
        if($request->id && $request->quantity){
            $cart = session()->get('cart');
            $cart[$request->id]["quantity"] = $request->quantity;
            session()->put('cart', $cart);
            return redirect()->back()->with('success', 'Keranjang berhasil diperbarui!');
        }
    }

    // Menghapus produk dari keranjang
    public function remove(Request $request)
    {
        if($request->id) {
            $cart = session()->get('cart');
            if(isset($cart[$request->id])) {
                unset($cart[$request->id]);
                session()->put('cart', $cart);
            }
            return redirect()->back()->with('success', 'Produk berhasil dihapus dari keranjang!');
        }
    }
}
