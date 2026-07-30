<?php $__env->startSection('title', 'Detail Produk - ' . $produk->nama); ?>

<?php $__env->startSection('content'); ?>
<?php echo $__env->make('layouts.navbar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<div class="container py-5">
    <div class="row justify-content-center">
        <!-- Menaikkan lebar kolom menjadi col-md-8 agar layout grid dua sisi terlihat luas dan proporsional -->
        <div class="col-md-9 col-lg-8">

            <div class="card shadow border-0 overflow-hidden rounded-3">
                <!-- Header Kartu yang lebih bersih -->
                <div class="card-header bg-light border-bottom py-3 px-4">
                    <h5 class="card-title fw-bold text-dark mb-0">📦 Rincian Detail Produk</h5>
                </div>

                <div class="card-body p-4">
                    <div class="row g-4 align-items-center">
                        
                        <!-- SISI KIRI: Area Khusus Foto Produk -->
                        <div class="col-md-5">
                            <div class="p-2 border rounded bg-white shadow-sm text-center d-flex align-items-center justify-content-center" style="min-height: 220px;">
                                <?php if($produk->foto && Storage::disk('public')->exists($produk->foto)): ?>
                                    <img src="<?php echo e(asset('storage/' . $produk->foto)); ?>"
                                         alt="<?php echo e($produk->nama); ?>"
                                         class="img-fluid rounded"
                                         style="max-height: 200px; object-fit: contain;">
                                <?php else: ?>
                                    <div class="text-muted py-5">
                                        <span class="fs-1 d-block mb-2">📦</span>
                                        <span class="small fw-medium">Foto tidak tersedia</span>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- SISI KANAN: Area Khusus Informasi Data Produk -->
                        <div class="col-md-7">
                            <h3 class="fw-bold text-dark text-capitalize mb-3 border-bottom pb-2"><?php echo e($produk->nama); ?></h3>
                            
                            <div class="row g-3">
                                <div class="col-6">
                                    <span class="text-muted d-block small text-uppercase fw-semibold">Harga Beli</span>
                                    <span class="text-secondary fw-medium fs-6">Rp <?php echo e(number_format($produk->harga_beli, 0, ',', '.')); ?></span>
                                </div>
                                
                                <div class="col-6">
                                    <span class="text-muted d-block small text-uppercase fw-semibold">Harga Jual</span>
                                    <strong class="text-primary fs-5">Rp <?php echo e(number_format($produk->harga_jual, 0, ',', '.')); ?></strong>
                                </div>

                                <div class="col-12">
                                    <span class="text-muted d-block small text-uppercase fw-semibold mb-1">Status Ketersediaan Stok</span>
                                    <?php if($produk->stok <= 0): ?>
                                        <span class="badge bg-danger px-3 py-2 rounded fw-bold fs-7">❌ Habis Total (0)</span>
                                    <?php elseif($produk->stok <= 5): ?>
                                        <span class="badge bg-warning text-dark px-3 py-2 rounded fw-bold fs-7">⚠️ Stok Kritis (<?php echo e($produk->stok); ?> Pcs)</span>
                                    <?php else: ?>
                                        <span class="badge bg-success-subtle text-success px-3 py-2 rounded fw-bold fs-7">✓ Aman (<?php echo e($produk->stok); ?> Pcs)</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- Footer Kartu untuk Tombol Navigasi -->
                <div class="card-footer bg-light border-top py-3 px-4 d-flex justify-content-end gap-2">
                    <a href="<?php echo e(route('produk.index')); ?>" class="btn btn-outline-secondary px-3 fw-medium">
                        ← Kembali
                    </a>

                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('update', $produk)): ?>
                        <a href="<?php echo e(route('produk.edit', $produk->id)); ?>" class="btn btn-warning px-4 fw-medium text-dark shadow-sm">
                            ✏️ Edit Data
                        </a>
                    <?php endif; ?>
                </div>
            </div>

        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\APK_POS\resources\views/produk/show.blade.php ENDPATH**/ ?>