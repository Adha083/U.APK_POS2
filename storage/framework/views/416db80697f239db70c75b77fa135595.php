<?php $__env->startSection('title', 'Produk'); ?>

<?php $__env->startSection('content'); ?>
<?php echo $__env->make('layouts.navbar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<!-- Container utama dengan padding agar layout lebih seimbang -->
<div class="container py-4">

    <!-- Bagian Header: Menyatukan Judul dan Tombol Create dalam satu baris horizontal -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold text-dark mb-0">Halaman Produk</h2>
            <p class="text-muted small mb-0">Kelola inventaris barang, harga, dan stok toko</p>
        </div>
        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('create', App\Models\Produk::class)): ?>
        <a href="<?php echo e(route('produk.create')); ?>" class="btn btn-primary px-4 py-2 fw-semibold shadow-sm">
            ➕ Create Produk
        </a>
        <?php endif; ?>
    </div>

    <!-- Bagian Filter & Pencarian: Dibungkus kartu agar rapi dan tidak terlalu lebar -->
    <div class="card shadow-sm border-0 mb-4 bg-light">
        <div class="card-body p-3">
            <form action="<?php echo e(route('produk.index')); ?>" method="GET" class="m-0">
                <div class="row g-2 align-items-center">
                    <div class="col-md-5 col-lg-4"> <!-- Membatasi lebar kotak search agar proporsional -->
                        <div class="input-group">
                            <input
                                type="text"
                                name="search"
                                value="<?php echo e(request('search')); ?>"
                                class="form-control bg-white border-secondary-subtle"
                                placeholder="Cari nama produk..."
                            >
                            <button class="btn btn-primary" type="submit">
                                Cari
                            </button>
                        </div>
                    </div>
                    <?php if(request('search')): ?>
                        <div class="col-auto">
                            <a href="<?php echo e(route('produk.index')); ?>" class="btn btn-outline-secondary">Reset</a>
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
                    <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="border-bottom-0">
                        <td class="px-4 text-muted"><strong><?php echo e($products->firstItem() + $loop->index); ?></strong></td>
                        <td class="text-secondary small"><?php echo e($product->user->name); ?></td>
                        <td>
                            <!-- Pengecekan Foto: Jika file ada di storage tampilkan, jika kosong beri gambar placeholder abu-abu yang rapi -->
                            <?php if($product->foto && Storage::disk('public')->exists($product->foto)): ?>
                                <img src="<?php echo e(asset('storage/'.$product->foto)); ?>"
                                     alt="<?php echo e($product->nama); ?>"
                                     style="width: 70px; height: 55px; object-fit: cover;"
                                     class="rounded border shadow-sm">
                            <?php else: ?>
                                <div class="bg-light text-muted d-flex align-items-center justify-content-center rounded border shadow-sm" 
                                     style="width: 70px; height: 55px; font-size: 0.75rem;">
                                    📦 No Pic
                                </div>
                            <?php endif; ?>
                        </td>
                        <td class="fw-semibold text-dark text-capitalize"><?php echo e($product->nama); ?></td>
                        
                        <!-- Format Rupiah: Menggunakan number_format bawaan PHP agar mudah dibaca -->
                        <td class="text-secondary">Rp <?php echo e(number_format($product->harga_Beli, 0, ',', '.')); ?></td>
                        <td class="fw-medium text-primary">Rp <?php echo e(number_format($product->harga_jual, 0, ',', '.')); ?></td>
                        
                        <td>
                            <!-- Desain angka stok dengan badge modis berdasarkan jumlahnya -->
                            <?php if($product->stok <= 5): ?>
                                <span class="badge bg-danger-subtle text-danger fw-bold px-2.5 py-1.5 rounded"><?php echo e($product->stok); ?></span>
                            <?php else: ?>
                                <span class="badge bg-light text-dark border fw-semibold px-2.5 py-1.5 rounded"><?php echo e($product->stok); ?></span>
                            <?php endif; ?>
                        </td>
                        <td class="text-end px-4">
                            <div class="d-inline-flex gap-1.5 justify-content-end align-items-center">
                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view', $product)): ?>
                                <a href="<?php echo e(route('produk.show', $product->id)); ?>" class="btn btn-sm btn-info text-white fw-medium px-2.5">Detail</a>
                                <?php endif; ?>

                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('update', $product)): ?>
                                <!-- Ditambahkan class btn-sm agar ukuran serasi dengan tombol detail -->
                                <a href="<?php echo e(route('produk.edit', $product->id)); ?>" class="btn btn-sm btn-warning text-dark fw-medium px-2.5">Edit</a>
                                <?php endif; ?>

                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('delete', $product)): ?>
                                <form action="<?php echo e(route('produk.destroy',$product)); ?>" method="POST" class="m-0">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <!-- Ditambahkan class btn-sm agar ukuran serasi dengan tombol lainnya -->
                                    <button class="btn btn-sm btn-danger fw-medium px-2.5" onclick="return confirm('Apakah anda yakin akan menghapus produk ini?')">
                                    Hapus
                                    </button>
                                </form>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="8" class="text-muted text-center py-5">
                                <div class="fs-5 mb-1">📭 Data tidak tersedia</div>
                                <span class="small text-black-50">Belum ada data produk yang terdaftar di dalam sistem.</span>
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
            Menampilkan <?php echo e($products->firstItem() ?? 0); ?> sampai <?php echo e($products->lastItem() ?? 0); ?> dari <?php echo e($products->total()); ?> produk.
        </div>
        <div>
            <?php echo e($products->links()); ?>

        </div>
    </div>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\APK_POS\resources\views/produk/index.blade.php ENDPATH**/ ?>