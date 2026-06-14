@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-dark">🛡️ Core Admin Panel - Security Logs</h3>
            <p class="text-muted small mb-0">Memantau seluruh muatan (payload) ulasan pelanggan yang masuk ke dalam database lab.</p>
        </div>
        <a href="{{ route('products.index') }}" class="btn btn-sm btn-outline-secondary fw-semibold">&larr; Kembali ke Katalog</a>
    </div>

    <div class="card shadow-sm border-0 rounded-3 overflow-hidden">
        <div class="card-header bg-dark text-white fw-bold py-3">
            📋 Pusat Data Log Trafik Masuk (Inspeksi Layer 7)
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 text-center">
                    <thead class="table-light small fw-bold text-uppercase">
                        <tr>
                            <th style="width: 5%;">No</th>
                            <th style="width: 15%;">Nama Penguji</th>
                            <th style="width: 25%;">Target Produk</th>
                            <th style="width: 45%; text-align: left;">Isi Muatan Pesan (Payload Comment)</th>
                            <th style="width: 10%;">Rating</th>
                        </tr>
                    </thead>
                    <tbody class="small">
                        @forelse($reviews as $index => $review)
                            <tr class="{{ Str::contains($review->comment, ['<script>', 'select', 'OR', 'judi', 'pinjol']) ? 'table-danger' : '' }}">
                                <td class="fw-bold">{{ $index + 1 }}</td>
                                <td>
                                    <span class="badge bg-secondary px-2 py-1">{{ $review->reviewer_name }}</span>
                                </td>
                                <td class="text-muted fw-semibold">
                                    {{ $review->product->name ?? 'Produk Dihapus' }}
                                </td>
                                <td style="text-align: left; font-family: monospace;" class="text-dark">
                                    {{ $review->comment }}
                                </td>
                                <td>
                                    <span class="text-warning fw-bold">{{ $review->rating }} ★</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-muted text-center py-4">
                                    📭 Database bersih. Belum ada log trafik ulasan yang masuk ke server lokal.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection