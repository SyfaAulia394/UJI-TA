@extends('layouts.app')

@section('content')
<div class="row justify-content-center my-5">
    <div class="col-md-5">
        <div class="card shadow border-0 rounded-3 bg-dark text-white"> <div class="card-body p-5">
                
                <div class="text-center mb-4">
                    <h3 class="fw-bold text-warning">🔒 CORE ADMIN PANEL</h3>
                    <p class="text-white-50 small">Gerbang Otentikasi Administrator Infrastruktur Cloud</p>
                    <span class="badge bg-danger px-2 py-1 small">TARGET TERISOLASI WAF ATP</span>
                </div>

                @if ($errors->any())
                    <div class="alert alert-danger p-2 small mb-4 text-dark">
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
                        <label for="email" class="form-label small fw-semibold text-warning">Admin Email Address</label>
                        <input type="email" id="email" name="email" class="form-control bg-secondary text-white border-0" placeholder="admin@securelab.com" value="{{ old('email') }}" required autofocus>
                    </div>

                    <div class="mb-4">
                        <label for="password" class="form-label small fw-semibold text-warning">Secure Password</label>
                        <input type="password" id="password" name="password" class="form-control bg-secondary text-white border-0" placeholder="••••••••" required>
                    </div>

                    <div class="d-grid mb-3">
                        <button type="submit" class="btn btn-warning btn-lg fs-6 fw-bold py-2 shadow-sm text-dark">
                            AKSES KONSOL UTAMA
                        </button>
                    </div>
                    
                    <div class="text-center mt-3">
                        <a href="{{ route('login') }}" class="text-white-50 small text-decoration-none">&larr; Kembali ke Login Pembeli</a>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>
@endsection