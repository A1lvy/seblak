@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card shadow-sm">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-semibold">Daftar Produk (Barang)</h5>
                    <a href="{{ route('barang.create') }}" class="btn btn-primary btn-sm">
                        + Tambah Barang
                    </a>
                </div>

                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 60px;">No</th>
                                    <th>Nama Barang</th>
                                    <th>Deskripsi</th>
                                    <th class="text-end" style="width: 160px;">Harga</th>
                                    <th class="text-center" style="width: 100px;">Stok</th>
                                    <th class="text-center" style="width: 220px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($barangs as $index => $barang)
                                    <tr>
                                        <td>{{ $barangs->firstItem() + $index }}</td>
                                        <td class="fw-semibold">{{ $barang->nama_barang }}</td>
                                        <td>{{ \Illuminate\Support\Str::limit($barang->deskripsi ?? '-', 60) }}</td>
                                        <td class="text-end">Rp {{ number_format((float) $barang->harga, 2, ',', '.') }}</td>
                                        <td class="text-center">{{ $barang->stok }}</td>
                                        <td class="text-center">
                                            <div class="d-inline-flex gap-1">
                                                <a href="{{ route('barang.show', $barang) }}" class="btn btn-info btn-sm text-white">Detail</a>
                                                <a href="{{ route('barang.edit', $barang) }}" class="btn btn-warning btn-sm">Edit</a>
                                                <form action="{{ route('barang.destroy', $barang) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus produk ini?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted py-4">
                                            Belum ada data barang. Silakan klik tombol <strong>+ Tambah Barang</strong> untuk menambahkan produk.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if ($barangs->hasPages())
                        <div class="mt-3">
                            {{ $barangs->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
