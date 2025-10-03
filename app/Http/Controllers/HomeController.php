<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\PriceHistory;
use App\Models\Testimonial;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // Ambil 3 produk unggulan
        $products = Product::latest()->take(3)->get();

        // Ambil 15 data riwayat harga terakhir untuk grafik
        $priceHistories = PriceHistory::where('product_id', 1)
                                      ->latest('date')
                                      ->take(15)
                                      ->get()
                                      ->sortBy('date');

        // Ambil 4 testimoni yang sudah disetujui
        $testimonials = Testimonial::where('is_approved', true)
                                   ->latest()
                                   ->take(4)
                                   ->get();

        return view('home.index', compact('products', 'priceHistories', 'testimonials'));
    }
}
