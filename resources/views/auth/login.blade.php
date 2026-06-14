@extends('layouts.app')

@section('content')
<div class="row justify-content-center my-5">
    <div class="col-md-5">
        <div class="card shadow border-0 rounded-3">
            <div class="card-body p-5">
                
                <div class="text-center mb-4">
                    <h3 class="fw-bold text-dark">Selamat Datang</h3>
                    <p class="text-muted small">Silakan masuk ke akun E-Commerce Lab Anda</p>
                    <span class="badge bg-warning text-dark px-2 py-1 small">
                        Target Simulasi Serangan Layer 7 (Brute Force / ATP)
                    </span>
                </div>

                <div class="text-center my-3 bg-light p-2 rounded border border-warning shadow-sm">
                    <small class="text-danger fw-bold d-block font-monospace" style="font-size: 11px;">
                        ⚠️ SECURITY MODE: LOCAL THROTTLE DISABLED
                    </small>
                    <small class="text-muted d-block font-monospace" style="font-size: 10px;">
                        Ready for AWS WAF Rate-Based Rule Simulation (HTTP Flood / Brute Force)
                    </small>
                </div>
                @if ($errors->any())
                    <div class="alert alert-danger p-2 small mb-4">
                        <ul class="mb-0 ps-3">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf 
                    <div class="mb-3">
                        <label for="email" class="form-label small fw-semibold text-secondary">Alamat Email</label>
                        <input type="email" 
                               id="email" 
                               name="email" 
                               class="form-control form-control-lg fs-6" 
                               placeholder="nama@email.com" 
                               value="{{ old('email') }}" 
                               required 
                               autofocus>
                    </div>

                    <div class="mb-3">
                        <div class="d-flex justify-content-between">
                            <label for="password" class="form-label small fw-semibold text-secondary">Password</label>
                        </div>
                        <input type="password" 
                               id="password" 
                               name="password" 
                               class="form-control form-control-lg fs-6" 
                               placeholder="Masukkan password" 
                               required>
                    </div>

                    <div class="mb-4 form-check">
                        <input type="checkbox" id="remember_me" name="remember" class="form-check-input">
                        <label for="remember_me" class="form-check-label text-muted small">Ingat saya di perangkat ini</label>
                    </div>

                    <div class="d-grid mb-3">
                        <button type="submit" class="btn btn-dark btn-lg fs-6 fw-semibold py-2 shadow-sm">
                            Masuk Ke Sistem
                        </button>
                    </div>

                    <div class="text-center mt-4">
                        <p class="small text-muted mb-0">Belum memiliki akun? 
                            <a href="{{ route('register') }}" class="text-decoration-none fw-semibold text-primary">Daftar Akun Baru</a>
                        </p>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>
@endsection