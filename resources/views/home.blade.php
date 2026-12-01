@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card shadow-sm">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <span class="fw-semibold">{{ __('Dashboard') }}</span>
                    <a href="{{ route('barang.index') }}" class="btn btn-primary btn-sm">Kelola Data Barang</a>
                </div>

                <div class="card-body">
                    @if (session('status'))
                        <div class="alert alert-success" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif

                    <h5 class="mb-2">Selamat datang, {{ Auth::user()->name }}!</h5>
                    <p class="text-muted mb-4">
                        Anda berhasil masuk ke sistem manajemen produk <strong>{{ config('app.name', 'Seblak') }}</strong>.
                    </p>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <div class="border rounded p-3 bg-light">
                                <div class="text-muted small">Total Produk</div>
                                <div class="fs-3 fw-bold">{{ $totalBarang }}</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="border rounded p-3 bg-light">
                                <div class="text-muted small">Total Stok Barang</div>
                                <div class="fs-3 fw-bold">{{ $totalStok }}</div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <a href="{{ route('barang.index') }}" class="btn btn-primary">Lihat Daftar Barang</a>
                        <a href="{{ route('barang.create') }}" class="btn btn-outline-secondary">Tambah Barang Baru</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
