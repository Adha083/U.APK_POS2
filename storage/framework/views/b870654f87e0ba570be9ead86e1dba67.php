<?php $__env->startSection('title', 'Penjualan'); ?>

<?php $__env->startSection('content'); ?>
<?php echo $__env->make('layouts.navbar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<!-- Container utama dengan padding agar layout seimbang -->
<div class="container py-4">

    <!-- Notifikasi Error jika ada -->
    <?php if(session('errors')): ?>
        <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0 mb-4" role="alert">
            <?php echo e(session('errors')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <!-- Bagian Header: Menyatukan Judul dan Tombol Create dalam satu baris horizontal -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold text-dark mb-0">Halaman Penjualan</h2>
            <p class="text-muted small mb-0">Riwayat transaksi penjualan dan status pembayaran kasir</p>
        </div>
        <a href="<?php echo e(route('penjualan.create')); ?>" class="btn btn-primary px-4 py-2 fw-semibold shadow-sm">
            ➕ Create Transaksi
        </a>
    </div>

    <!-- Bagian Filter & Pencarian: Dibungkus kartu agar rapi dan tidak terlalu lebar -->
    <div class="card shadow-sm border-0 mb-4 bg-light">
        <div class="card-body p-3">
            <form action="<?php echo e(route('penjualan.index')); ?>" method="GET" class="m-0">
                <div class="row g-2 align-items-center">
                    <div class="col-md-5 col-lg-4"> <!-- Membatasi lebar kotak search agar proporsional -->
                        <div class="input-group">
                            <input
                                type="text"
                                name="search"
                                value="<?php echo e(request()->search); ?>"
                                class="form-control bg-white border-secondary-subtle"
                                placeholder="Cari nomor atau data penjualan..."
                            >
                            <button class="btn btn-primary" type="submit">
                                Cari
                            </button>
                        </div>
                    </div>
                    <?php if(request('search')): ?>
                        <div class="col-auto">
                            <a href="<?php echo e(route('penjualan.index')); ?>" class="btn btn-outline-secondary">Reset</a>
                        </div>
                    <?php endif; ?>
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
    <?php $__empty_1 = true; $__currentLoopData = $sales; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sale): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
    <tr class="border-bottom-0">
        <td class="px-4 text-muted"><strong><?php echo e($sales->firstItem() + $loop->index); ?></strong></td>
        <td class="text-secondary small"><?php echo e($sale->created_at->translatedFormat('d-m-Y H:i:s')); ?></td>
        <td class="fw-medium text-dark"><?php echo e($sale->user->name); ?></td>
        <td class="fw-semibold text-primary">Rp <?php echo e(number_format($sale->total_pembayaran)); ?></td>
        <td>
            <span class="badge bg-light text-dark border px-2 py-1.5 fw-semibold fs-7 text-uppercase">
                💳 <?php echo e($sale->metode_pembayaran); ?>

            </span>
        </td>
        <td>
            <?php if(strtoupper($sale->status) == 'COMPLETED'): ?>
                <span class="badge bg-success-subtle text-success px-3 py-1.5 rounded-pill fw-bold text-uppercase fs-7">
                    ✓ <?php echo e($sale->status); ?>

                </span>
            <?php elseif(strtoupper($sale->status) == 'OPEN'): ?>
                <span class="badge bg-warning-subtle text-warning px-3 py-1.5 rounded-pill fw-bold text-uppercase fs-7">
                    ⏳ <?php echo e($sale->status); ?>

                </span>
            <?php else: ?>
                <span class="badge bg-secondary-subtle text-secondary px-3 py-1.5 rounded-pill fw-bold text-uppercase fs-7">
                    <?php echo e($sale->status); ?>

                </span>
            <?php endif; ?>
        </td>
        
        <!-- KOLOM AKSI: Diubah menjadi rata kiri (text-start & justify-content-start) -->
        <td class="text-start px-4">
            <div class="d-inline-flex gap-1.5 justify-content-start align-items-center">
                
                <!-- Tombol Detail sekarang terkunci di sisi paling kiri kolom aksi -->
                <a href="<?php echo e(route('penjualan.show', $sale)); ?>" class="btn btn-sm btn-info text-white fw-medium px-2.5">
                    Detail
                </a>

                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view', $sale)): ?>
                <a href="<?php echo e(route('penjualan.edit',$sale)); ?>" class="btn btn-sm btn-warning text-dark fw-medium px-2.5">Edit</a>
                <?php endif; ?>
                
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('delete', $sale)): ?>
                <?php if(auth()->user()->role_id == 1): ?>
                <form action="<?php echo e(route('penjualan.destroy',$sale)); ?>" method="POST" class="m-0">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('DELETE'); ?>
                    <button class="btn btn-sm btn-danger fw-medium px-2.5" onclick="return confirm('Apakah anda yakin akan menghapus data ini?')">
                        Hapus
                    </button>
                </form>
                <?php endif; ?>
                <?php endif; ?>

            </div>
        </td>
    </tr>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
    <tr>
        <td colspan="7" class="text-muted text-center py-5">
            <div class="fs-5 mb-1">📭 Data tidak ditemukan</div>
            <span class="small text-black-50">Belum ada riwayat transaksi penjualan yang tercatat.</span>
        </td>
    </tr>
    <?php endif; ?>
</tbody>

            </table>
        </div>
    </div>

    <!-- Bagian Navigasi Halaman (Pagination) -->
    <div class="d-flex justify-content-between align-items-center mt-4 px-2">
        <div class="text-muted small">
            Menampilkan <?php echo e($sales->firstItem() ?? 0); ?> sampai <?php echo e($sales->lastItem() ?? 0); ?> dari <?php echo e($sales->total()); ?> transaksi.
        </div>
        <div>
            <?php echo e($sales->links()); ?>

        </div>
    </div>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\APK_POS\resources\views/penjualan/index.blade.php ENDPATH**/ ?>