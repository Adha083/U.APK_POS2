@extends('layouts.app')

@section('title', 'Penjualan')

@section('content')
@include('layouts.navbar')

<!-- Container utama dengan padding agar layout seimbang -->
<div class="container py-4">

    <!-- Notifikasi Error jika ada -->
    @if(session('errors'))
        <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0 mb-4" role="alert">
            {{ session('errors') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Bagian Header: Menyatukan Judul dan Tombol Create dalam satu baris horizontal -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold text-dark mb-0">Halaman Penjualan</h2>
            <p class="text-muted small mb-0">Riwayat transaksi penjualan dan status pembayaran kasir</p>
        </div>
        <a href="{{ route('penjualan.create') }}" class="btn btn-primary px-4 py-2 fw-semibold shadow-sm">
            ➕ Create Transaksi
        </a>
    </div>

    <!-- Bagian Filter & Pencarian: Dibungkus kartu agar rapi dan tidak terlalu lebar -->
    <div class="card shadow-sm border-0 mb-4 bg-light">
        <div class="card-body p-3">
            <form action="{{ route('penjualan.index') }}" method="GET" class="m-0">
                <div class="row g-2 align-items-center">
                    <div class="col-md-5 col-lg-4"> <!-- Membatasi lebar kotak search agar proporsional -->
                        <div class="input-group">
                            <input
                                type="text"
                                name="search"
                                value="{{ request()->search }}"
                                class="form-control bg-white border-secondary-subtle"
                                placeholder="Cari nomor atau data penjualan..."
                            >
                            <button class="btn btn-primary" type="submit">
                                Cari
                            </button>
                        </div>
                    </div>
                    @if(request('search'))
                        <div class="col-auto">
                            <a href="{{ route('penjualan.index') }}" class="btn btn-outline-secondary">Reset</a>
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
                        <th scope="col" class="py-3" style="width: 18%">Tanggal Transaksi</th>
                        <th scope="col" class="py-3">Kasir</th>
                        <th scope="col" class="py-3">Total Pembayaran</th>
                        <th scope="col" class="py-3" style="width: 15%">Metode Pembayaran</th>
                        <th scope="col" class="py-3" style="width: 12%">Status</th>
                        <th scope="col" class="py-3 text-end px-4" style="width: 20%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
    @forelse ($sales as $sale )
    <tr class="border-bottom-0">
        <td class="px-4 text-muted"><strong>{{ $sales->firstItem() + $loop->index }}</strong></td>
        <td class="text-secondary small">{{ $sale->created_at->translatedFormat('d-m-Y H:i:s') }}</td>
        <td class="fw-medium text-dark">{{ $sale->user->name }}</td>
        <td class="fw-semibold text-primary">Rp {{ number_format($sale->total_pembayaran) }}</td>
        <td>
            <span class="badge bg-light text-dark border px-2 py-1.5 fw-semibold fs-7 text-uppercase">
                💳 {{ $sale->metode_pembayaran }}
            </span>
        </td>
        <td>
            @if(strtoupper($sale->status) == 'COMPLETED')
                <span class="badge bg-success-subtle text-success px-3 py-1.5 rounded-pill fw-bold text-uppercase fs-7">
                    ✓ {{ $sale->status }}
                </span>
            @elseif(strtoupper($sale->status) == 'OPEN')
                <span class="badge bg-warning-subtle text-warning px-3 py-1.5 rounded-pill fw-bold text-uppercase fs-7">
                    ⏳ {{ $sale->status }}
                </span>
            @else
                <span class="badge bg-secondary-subtle text-secondary px-3 py-1.5 rounded-pill fw-bold text-uppercase fs-7">
                    {{ $sale->status }}
                </span>
            @endif
        </td>
        
        <!-- KOLOM AKSI: Diubah menjadi rata kiri (text-start & justify-content-start) -->
        <td class="text-start px-4">
            <div class="d-inline-flex gap-1.5 justify-content-start align-items-center">
                
                <!-- Tombol Detail sekarang terkunci di sisi paling kiri kolom aksi -->
                <a href="{{ route('penjualan.show', $sale) }}" class="btn btn-sm btn-info text-white fw-medium px-2.5">
                    Detail
                </a>

                @can('view', $sale)
                <a href="{{ route('penjualan.edit',$sale) }}" class="btn btn-sm btn-warning text-dark fw-medium px-2.5">Edit</a>
                @endcan
                
                @can('delete', $sale)
                @if (auth()->user()->role_id == 1)
                <form action="{{ route('penjualan.destroy',$sale) }}" method="POST" class="m-0">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-danger fw-medium px-2.5" onclick="return confirm('Apakah anda yakin akan menghapus data ini?')">
                        Hapus
                    </button>
                </form>
                @endif
                @endcan

            </div>
        </td>
    </tr>
    @empty
    <tr>
        <td colspan="7" class="text-muted text-center py-5">
            <div class="fs-5 mb-1">📭 Data tidak ditemukan</div>
            <span class="small text-black-50">Belum ada riwayat transaksi penjualan yang tercatat.</span>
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
            Menampilkan {{ $sales->firstItem() ?? 0 }} sampai {{ $sales->lastItem() ?? 0 }} dari {{ $sales->total() }} transaksi.
        </div>
        <div>
            {{ $sales->links() }}
        </div>
    </div>

</div>
@endsection
