@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-6 mb-4">
        <div class="card shadow-sm border-0 p-4 rounded-3 bg-white">
            <span class="badge bg-secondary w-25 mb-2">Detail Produk</span>
            <h3 class="fw-bold text-dark">{{ $product->name }}</h3>
            <h4 class="text-primary fw-bold my-3">Rp {{ number_format($product->price, 0, ',', '.') }}</h4>
            <p class="text-secondary" style="text-align: justify;">{{ $product->description }}</p>
            <a href="{{ route('products.index') }}" class="btn btn-light btn-sm mt-4 border fw-semibold">
                &larr; Kembali ke Katalog Utama
            </a>
        </div>
    </div>

    <div class="col-md-6">
        @if(session('success'))
            <div class="alert alert-success shadow-sm border-0">{{ session('success') }}</div>
        @endif

        <div class="card shadow-sm border-0 p-4 rounded-3 bg-white mb-4">
            <h5 class="fw-bold">Kirim Ulasan Pelanggan</h5>
            <p class="text-muted small mb-3">*Catatan Lab: Form input ini digunakan untuk mensimulasikan injeksi teks Automated Content Spamming (Iklan Judi/Pinjol) dan Stored XSS.</p>
            
            @auth
            <form action="{{ route('reviews.store', $product->id) }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label small fw-bold">Nama Penguji</label>
                    <input type="text" name="reviewer_name" class="form-control" value="{{ Auth::user()->name }}" readonly>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Rating Skala</label>
                    <select name="rating" class="form-select" required>
                        <option value="5">5 - Sangat Puas</option>
                        <option value="4">4 - Puas</option>
                        <option value="3">3 - Cukup Oke</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Isi Pesan Ulasan</label>
                    <textarea name="comment" rows="3" class="form-control" placeholder="Tulis komentar evaluasi di sini..." required></textarea>
                </div>
                <button type="submit" class="btn btn-warning w-100 fw-bold shadow-sm text-dark">Kirim Ulasan Ke Database</button>
            </form>
            @else
            <div class="alert alert-secondary text-center small mb-0">
                Anda harus <a href="{{ route('login') }}" class="fw-bold">Login</a> terlebih dahulu untuk mengirimkan simulasi ulasan produk.
            </div>
            @endauth
        </div>

        <div class="card shadow-sm border-0 p-4 rounded-3 bg-white">
            <h6 class="fw-bold mb-3 text-secondary">Log Ulasan Terdaftar ({{ $product->reviews->count() }})</h6>
            <div style="max-height: 300px; overflow-y: auto;">
                @forelse($product->reviews as $review)
                    <div class="p-3 bg-light rounded-3 mb-2 border-start border-primary border-3">
                        <div class="d-flex justify-content-between">
                            <strong class="small text-dark">{{ $review->reviewer_name }}</strong>
                            <span class="text-warning small">{{ $review->rating }} ★</span>
                        </div>
                        
                        <p class="mb-0 text-muted small mt-1">{!! $review->comment !!}</p>
                        </div>
                @empty
                    <p class="text-muted text-center small py-3">Belum ada data ulasan terdeteksi di database server.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection