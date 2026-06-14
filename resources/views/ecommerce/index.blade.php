@extends('layouts.app')

@section('content')
<div class="p-4 mb-4 bg-white rounded-3 shadow-sm border border-warning text-center">
    <div class="container-fluid py-2">
        <h2 class="display-6 fw-bold text-dark">Arsitektur Simulasi E-Commerce</h2>
        <p class="col-md-12 fs-6 text-muted">
            Platform web ini bertindak sebagai objek uji coba penetrasi serangan siber Layer 7. 
            Seluruh trafik masuk wajib melalui inspeksi AWS Shield & AWS WAF Web ACL sebelum mencapai server EC2.
        </p>
    </div>
</div>

<h4 class="fw-bold my-4 text-secondary">Katalog Produk Tersedia</h4>

<div class="row mb-4">
    <div class="col-md-6">
        <form action="{{ route('products.index') }}" method="GET" class="d-flex shadow-sm rounded-3">
            <input type="text" 
                   name="search" 
                   class="form-control me-2 border-warning" 
                   placeholder="Cari produk manufaktur atau IT..." 
                   value="{{ request('search') }}">
            <button type="submit" class="btn btn-warning fw-bold px-4 text-dark">Cari</button>
            @if(request('search'))
                <a href="{{ route('products.index') }}" class="btn btn-outline-secondary ms-2">Reset</a>
            @endif
        </form>
    </div>
</div>

@if($products->isEmpty())
    <div class="alert alert-info border-0 shadow-sm rounded-3 mb-5">
        ⚠️ Produk dengan kata kunci "<strong>{{ request('search') }}</strong>" tidak ditemukan dalam database lab simulasi.
    </div>
@endif
<div class="row row-cols-1 row-cols-md-3 g-4">
    @foreach($products as $product)
    <div class="col">
        <div class="card h-100 shadow-sm border-0 rounded-3 overflow-hidden">
            
            <img src="{{ $product->image_url ?? 'https://via.placeholder.com/500x300' }}" 
                 class="card-img-top" 
                 alt="{{ $product->name }}" 
                 style="height: 220px; object-fit: cover;">

            <div class="card-body p-4">
                <h5 class="card-title fw-bold text-dark mb-2">{{ $product->name }}</h5>
                <p class="card-text text-muted small mb-0">{{ Str::limit($product->description, 120) }}</p>
                <h5 class="text-primary fw-bold mt-3 mb-0">Rp {{ number_format($product->price, 0, ',', '.') }}</h5>
            </div>
            
            <div class="card-footer bg-transparent border-top-0 p-4 pt-0">
                <a href="{{ route('products.show', $product->id) }}" class="btn btn-outline-dark w-100 btn-sm fw-semibold">
                    Lihat Detail & Kelola Ulasan
                </a>
            </div>
        </div>
    </div>
    @endforeach
</div>
@endsection