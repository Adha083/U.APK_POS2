<?php $__env->startSection('title', 'Detail Penjualan'); ?>

<?php $__env->startSection('content'); ?>
<?php echo $__env->make('layouts.navbar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<div class="container py-4">

    <!-- Bagian Header Utama -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold text-dark mb-0">Detail Penjualan</h2>
            <p class="text-muted small mb-0">Manajemen struk dan rincian item transaksi penjualan</p>
        </div>
        <a href="<?php echo e(route('penjualan.index')); ?>" class="btn btn-outline-secondary px-3 py-2 fw-medium shadow-sm">
            ← Kembali
        </a>
    </div>

    <!-- KARTU 1: INFORMASI PENJUALAN -->
    <div class="card shadow-sm border-0 mb-4 overflow-hidden">
        <div class="card-header bg-light border-bottom py-3">
            <h5 class="card-title fw-bold text-secondary mb-0">📋 Informasi Penjualan</h5>
        </div>

        <div class="card-body p-4">
            <!-- Menggunakan Grid System Bootstrap untuk menggantikan tabel titik dua yang kaku -->
            <div class="row g-3">
                <div class="col-sm-6 col-md-4">
                    <span class="text-muted d-block small text-uppercase fw-semibold">ID Transaksi</span>
                    <strong class="text-dark fs-5">#<?php echo e($penjualan->id); ?></strong>
                </div>
                
                <div class="col-sm-6 col-md-4">
                    <span class="text-muted d-block small text-uppercase fw-semibold">Tanggal Transaksi</span>
                    <span class="text-dark fw-medium"><?php echo e($penjualan->created_at->translatedFormat('d F Y H:i:s')); ?></span>
                </div>

                <div class="col-sm-6 col-md-4">
                    <span class="text-muted d-block small text-uppercase fw-semibold">Kasir</span>
                    <span class="text-dark fw-medium"><?php echo e($penjualan->user->name); ?></span>
                </div>

                <div class="col-sm-6 col-md-4">
                    <span class="text-muted d-block small text-uppercase fw-semibold">Metode Pembayaran</span>
                    <span class="badge bg-light text-dark border px-2.5 py-1.5 fw-bold text-uppercase fs-7 mt-1">
                        💳 <?php echo e($penjualan->metode_pembayaran); ?>

                    </span>
                </div>

                <div class="col-sm-6 col-md-4">
                    <span class="text-muted d-block small text-uppercase fw-semibold">Status</span>
                    <div class="mt-1">
                        <?php if(strtoupper($penjualan->status) == 'COMPLETED'): ?>
                            <span class="badge bg-success-subtle text-success px-3 py-1.5 rounded-pill fw-bold text-uppercase fs-7">
                                ✓ <?php echo e($penjualan->status); ?>

                            </span>
                        <?php else: ?>
                            <span class="badge bg-warning-subtle text-warning px-3 py-1.5 rounded-pill fw-bold text-uppercase fs-7">
                                ⏳ <?php echo e($penjualan->status); ?>

                            </span>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="col-sm-6 col-md-4">
                    <span class="text-muted d-block small text-uppercase fw-semibold">Total Pembayaran</span>
                    <strong class="text-primary fs-4 d-block mt-0">
                        Rp <?php echo e(number_format($penjualan->total_pembayaran, 0, ',', '.')); ?>

                    </strong>
                </div>
            </div>
        </div>
    </div>

    <!-- KARTU 2: DAFTAR PRODUK -->
    <div class="card shadow-sm border-0 overflow-hidden">
        <div class="card-header bg-light border-bottom py-3">
            <h5 class="card-title fw-bold text-secondary mb-0">📦 Daftar Produk</h5>
        </div>

        <div class="card-body p-0"> <!-- p-0 membuat tabel menempel rapi ke pinggiran kartu -->
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light text-uppercase fs-7 text-muted border-bottom">
                        <tr>
                            <th scope="col" class="py-3 px-4" style="width: 8%">No</th>
                            <th scope="col" class="py-3">Produk</th>
                            <th scope="col" class="py-3">Harga</th>
                            <th scope="col" class="py-3" style="width: 10%">Qty</th>
                            <th scope="col" class="py-3 px-4 text-end" style="width: 20%">Subtotal</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $penjualan->itemPenjualan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr class="border-bottom-0">
                                <td class="px-4 text-muted"><strong><?php echo e($loop->iteration); ?></strong></td>
                                <td class="fw-semibold text-dark text-capitalize"><?php echo e($item->produk->nama); ?></td>
                                <td class="text-secondary">Rp <?php echo e(number_format($item->harga_satuan, 0, ',', '.')); ?></td>
                                <td>
                                    <span class="badge bg-light text-dark border px-2 py-1 fw-medium"><?php echo e($item->kuantitas); ?></span>
                                </td>
                                <td class="px-4 text-end fw-semibold text-dark">
                                    Rp <?php echo e(number_format($item->subtotal, 0, ',', '.')); ?>

                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="5" class="text-muted text-center py-5">
                                    Belum ada produk terdaftar dalam transaksi ini.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>

                    <tfoot class="table-light border-top">
                        <tr>
                            <th colspan="4" class="text-end py-3 px-4 text-uppercase fs-7 text-muted">
                                Grand Total :
                            </th>
                            <th class="px-4 text-end text-primary fs-5 fw-bold py-3">
                                Rp <?php echo e(number_format($penjualan->total_pembayaran, 0, ',', '.')); ?>

                            </th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\APK_POS\resources\views/penjualan/show.blade.php ENDPATH**/ ?>