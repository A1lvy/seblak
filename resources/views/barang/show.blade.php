@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-semibold">Detail Barang</h5>
                    <a href="{{ route('barang.index') }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
                </div>

                <div class="card-body">
                    <table class="table table-borderless mb-4">
                        <tbody>
                            <tr>
                                <th style="width: 180px;">ID Produk</th>
                                <td>: {{ $barang->id }}</td>
                            </tr>
                            <tr>
                                <th>Nama Barang</th>
                                <td class="fw-semibold">: {{ $barang->nama_barang }}</td>
                            </tr>
                            <tr>
                                <th>Deskripsi</th>
                                <td>: {{ $barang->deskripsi ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Harga</th>
                                <td>: Rp {{ number_format((float) $barang->harga, 2, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <th>Stok</th>
                                <td>: {{ $barang->stok }}</td>
                            </tr>
                            <tr>
                                <th>Dibuat Pada</th>
                                <td>: {{ $barang->created_at?->format('d M Y H:i') }}</td>
                            </tr>
                            <tr>
                                <th>Diperbarui Pada</th>
                                <td>: {{ $barang->updated_at?->format('d M Y H:i') }}</td>
                            </tr>
                        </tbody>
                    </table>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('barang.edit', $barang) }}" class="btn btn-warning">Edit</a>
                        <form action="{{ route('barang.destroy', $barang) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus produk ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Hapus</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
