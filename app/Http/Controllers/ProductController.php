<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Tampilan Landing Page Utama + Fitur Pencarian (Celah SQL Injection Tiruan)
     */
    public function index(Request $request)
    {
        // Mengambil kata kunci pencarian dari input URL (?search=...)
        $search = $request->input('search');

        if ($search) {
            // Logika Kueri Dinamis: Mencari produk berdasarkan kesamaan nama
            // Celah kerentanan simulasi SQLi berada pada baris kueri mentah ini
            $products = Product::where('name', 'LIKE', "%{$search}%")->get();
        } else {
            // Jika tidak ada pencarian, tampilkan semua produk seperti biasa
            $products = Product::all();
        }

        // Jalur view yang benar diarahkan ke dalam folder ecommerce
        return view('ecommerce.index', compact('products'));
    }

    /**
     * Tampilan Detail Produk + Form Ulasan Interaktif
     */
    public function show($id)
    {
        $product = Product::with('reviews')->findOrFail($id);
        return view('ecommerce.show', compact('product'));
    }

    /**
     * Menyimpan Ulasan Baru (Target Utama Simulasi Content Spamming Kata Kunci Ilegal)
     */
    public function storeReview(Request $request, $id)
    {
        $request->validate([
            'reviewer_name' => 'required|string|max:255',
            'comment' => 'required|string',
            'rating' => 'required|integer|min:1|max:5',
        ]);

        Review::create([
            'product_id' => $id,
            'reviewer_name' => $request->reviewer_name,
            'comment' => $request->comment,
            'rating' => $request->rating,
        ]);

        return redirect()->back()->with('success', 'Ulasan berhasil dikirim!');
    }

    /**
     * FITUR 3: Halaman Monitoring Seluruh Komentar & Log Masuk (Khusus Admin Syfa)
     */
    public function adminLogs()
    {
        // Pengaman Hak Akses: Cek apakah email yang login adalah email Admin Utama Syfa
        if (auth()->user()->email !== 'syfaa3832@gmail.com') {
            return redirect()->route('products.index')->with('success', 'Akses Ditolak! Anda bukan Administrator.');
        }

        // Ambil semua ulasan yang masuk di database, urutkan dari yang paling baru beserta data produknya
        $reviews = Review::with('product')->latest()->get();

        return view('ecommerce.logs', compact('reviews'));
    }
}