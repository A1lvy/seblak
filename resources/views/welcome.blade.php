@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-body p-5 text-center">
                    <h1 class="h3 fw-bold mb-3">{{ config('app.name', 'Seblak') }}</h1>
                    <p class="text-muted mb-4">
                        Aplikasi Manajemen Produk &amp; Autentikasi Laravel dengan MySQL Community Server.
                    </p>

                    @auth
                        <div class="d-flex justify-content-center gap-2">
                            <a href="{{ route('home') }}" class="btn btn-primary">Buka Dashboard</a>
                            <a href="{{ route('barang.index') }}" class="btn btn-outline-primary">Kelola Data Barang</a>
                        </div>
                    @else
                        <div class="d-flex justify-content-center gap-2">
                            <a href="{{ route('login') }}" class="btn btn-primary">Login</a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="btn btn-outline-secondary">Register</a>
                            @endif
                        </div>
                    @endauth
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
