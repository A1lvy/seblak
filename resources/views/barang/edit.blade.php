@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-semibold">Edit Barang</h5>
                    <a href="{{ route('barang.index') }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
                </div>

                <div class="card-body">
                    <form action="{{ route('barang.update', $barang) }}" method="POST">
                        @csrf
                        @method('PUT')

                        @include('barang._form', ['barang' => $barang])

                        <div class="d-flex justify-content-end gap-2 mt-3">
                            <a href="{{ route('barang.index') }}" class="btn btn-secondary">Batal</a>
                            <button type="submit" class="btn btn-primary">Perbarui</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
