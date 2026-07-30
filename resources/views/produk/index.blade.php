@extends('layouts.app')

@section('title', 'Produk')

@section('content')
@include('layouts.navbar')

<!-- Container utama dengan padding agar layout lebih seimbang -->
<div class="container py-4">

    <!-- Bagian Header: Menyatukan Judul dan Tombol Create dalam satu baris horizontal -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold text-dark mb-0">Halaman Produk</h2>
            <p class="text-muted small mb-0">Kelola inventaris barang, harga, dan stok toko</p>
        </div>
        @can('create', App\Models\Produk::class)
        <a href="{{ route('produk.create') }}" class="btn btn-primary px-4 py-2 fw-semibold shadow-sm">
            ➕ Create Produk
        </a>
        @endcan
    </div>

    <!-- Bagian Filter & Pencarian: Dibungkus kartu agar rapi dan tidak terlalu lebar -->
    <div class="card shadow-sm border-0 mb-4 bg-light">
        <div class="card-body p-3">
            <form action="{{ route('produk.index') }}" method="GET" class="m-0">
                <div class="row g-2 align-items-center">
                    <div class="col-md-5 col-lg-4"> <!-- Membatasi lebar kotak search agar proporsional -->
                        <div class="input-group">
                            <input
                                type="text"
                                name="search"
                                value="{{ request('search') }}"
                                class="form-control bg-white border-secondary-subtle"
                                placeholder="Cari nama produk..."
                            >
                            <button class="btn btn-primary" type="submit">
                                Cari
                            </button>
                        </div>
                    </div>
                    @if(request('search'))
                        <div class="col-auto">
                            <a href="{{ route('produk.index') }}" class="btn btn-outline-secondary">Reset</a>
                        </div>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <!-- Bagian Tabel Data: Dibungkus di dalam kartu modern dengan efek hover -->
    <div class="card shadow-sm border-0 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light border-bottom text-uppercase fs-7 text-muted">
                    <tr>
                        <th scope="col" class="py-3 px-4" style="width: 5%">#</th>
                        <th scope="col" class="py-3">User</th>
                        <th scope="col" class="py-3" style="width: 12%">Foto</th>
                        <th scope="col" class="py-3">Nama</th>
                        <th scope="col" class="py-3">Harga Beli</th>
                        <th scope="col" class="py-3">Harga Jual</th>
                        <th scope="col" class="py-3" style="width: 8%">Stok</th>
                        <th scope="col" class="py-3 text-end px-4" style="width: 20%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($products as $product)
                    <tr class="border-bottom-0">
                        <td class="px-4 text-muted"><strong>{{ $products->firstItem() + $loop->index }}</strong></td>
                        <td class="text-secondary small">{{ $product->user->name }}</td>
                        <td>
                            <!-- Pengecekan Foto: Jika file ada di storage tampilkan, jika kosong beri gambar placeholder abu-abu yang rapi -->
                            @if($product->foto && Storage::disk('public')->exists($product->foto))
                                <img src="{{ asset('storage/'.$product->foto) }}"
                                     alt="{{ $product->nama }}"
                                     style="width: 70px; height: 55px; object-fit: cover;"
                                     class="rounded border shadow-sm">
                            @else
                                <div class="bg-light text-muted d-flex align-items-center justify-content-center rounded border shadow-sm" 
                                     style="width: 70px; height: 55px; font-size: 0.75rem;">
                                    📦 No Pic
                                </div>
                            @endif
                        </td>
                        <td class="fw-semibold text-dark text-capitalize">{{ $product->nama }}</td>
                        
                        <!-- Format Rupiah: Menggunakan number_format bawaan PHP agar mudah dibaca -->
                        <td class="text-secondary">Rp {{ number_format($product->harga_Beli, 0, ',', '.') }}</td>
                        <td class="fw-medium text-primary">Rp {{ number_format($product->harga_jual, 0, ',', '.') }}</td>
                        
                        <td>
                            <!-- Desain angka stok dengan badge modis berdasarkan jumlahnya -->
                            @if($product->stok <= 5)
                                <span class="badge bg-danger-subtle text-danger fw-bold px-2.5 py-1.5 rounded">{{ $product->stok }}</span>
                            @else
                                <span class="badge bg-light text-dark border fw-semibold px-2.5 py-1.5 rounded">{{ $product->stok }}</span>
                            @endif
                        </td>
                        <td class="text-end px-4">
                            <div class="d-inline-flex gap-1.5 justify-content-end align-items-center">
                                @can('view', $product)
                                <a href="{{ route('produk.show', $product->id) }}" class="btn btn-sm btn-info text-white fw-medium px-2.5">Detail</a>
                                @endcan

                                @can('update', $product)
                                <!-- Ditambahkan class btn-sm agar ukuran serasi dengan tombol detail -->
                                <a href="{{ route('produk.edit', $product->id) }}" class="btn btn-sm btn-warning text-dark fw-medium px-2.5">Edit</a>
                                @endcan

                                @can('delete', $product)
                                <form action="{{ route('produk.destroy',$product) }}" method="POST" class="m-0">
                                    @csrf
                                    @method('DELETE')
                                    <!-- Ditambahkan class btn-sm agar ukuran serasi dengan tombol lainnya -->
                                    <button class="btn btn-sm btn-danger fw-medium px-2.5" onclick="return confirm('Apakah anda yakin akan menghapus produk ini?')">
                                    Hapus
                                    </button>
                                </form>
                                @endcan
                            </div>
                        </td>
                    </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-muted text-center py-5">
                                <div class="fs-5 mb-1">📭 Data tidak tersedia</div>
                                <span class="small text-black-50">Belum ada data produk yang terdaftar di dalam sistem.</span>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Bagian Navigasi Halaman (Pagination) -->
    <div class="d-flex justify-content-between align-items-center mt-4 px-2">
        <div class="text-muted small">
            Menampilkan {{ $products->firstItem() ?? 0 }} sampai {{ $products->lastItem() ?? 0 }} dari {{ $products->total() }} produk.
        </div>
        <div>
            {{ $products->links() }}
        </div>
    </div>

</div>
@endsection
