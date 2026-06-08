@extends('layouts.app')
@section('title', 'Selamat Datang')
@section('content')
<div class="row justify-content-center align-items-center" style="min-height: 75vh;">
    <div class="col-md-5 col-lg-4">
        <div class="text-center mb-4">
            <div class="d-inline-flex p-3 bg-white rounded-circle shadow-sm mb-2 animate__animated animate__bounceIn">
                <svg class="text-primary" width="48" height="48" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M19 21V5C19 3.89543 18.1046 3 17 3H7C5.89543 3 5 3.89543 5 5V21M3 21H21M10 7H14M10 11H14M10 15H14M9 21V18H15V21" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
            <h3 class="fw-bold text-dark m-0">Grand Atrium</h3>
            <p class="text-muted small">Silahkan masuk untuk mengakses sistem perhotelan</p>
        </div>
        
        <div class="card card-custom glass-effect p-4 border shadow-lg animate__animated animate__fadeInUp">
            @if($errors->any())
                <div class="alert alert-danger py-2 small animate__animated animate__shakeX">{{ $errors->first() }}</div>
            @endif
            <form action="/login" method="POST">
                @csrf <div class="mb-3">
                    <label class="form-label font-monospace small text-muted">ALAMAT EMAIL</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light text-muted border-end-0"><i class="fa-solid fa-envelope"></i></span>
                        <input type="email" name="email" class="form-control bg-light border-start-0" placeholder="nama@hotel.com" required>
                    </div>
                </div>
                <div class="mb-4">
                    <label class="form-label font-monospace small text-muted">KATA SANDI</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light text-muted border-end-0"><i class="fa-solid fa-lock"></i></span>
                        <input type="password" name="password" class="form-control bg-light border-start-0" placeholder="••••••••" required>
                    </div>
                </div>
                <button type="submit" class="btn btn-dark w-100 fw-bold py-2 shadow-sm rounded-pill transition">
                    Masuk Aplikasi <i class="fa-solid fa-arrow-right-to-bracket ms-1"></i>
                </button>
                <div class="text-center mt-3">
                    <small class="text-muted">Belum punya akun? 
                        <a href="{{ route('register') }}" class="text-primary fw-bold text-decoration-none">Daftar Sekarang</a>
                    </small>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection