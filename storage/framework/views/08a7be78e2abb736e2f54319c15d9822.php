<!-- memanggil file app.blade.php -->


<!-- mengirimkan nilai ke tittle untuk ditampilkan -->
<?php $__env->startSection('title', 'Dashboard'); ?>

<!-- batas awal isi konten -->
<?php $__env->startSection('content'); ?>
<?php echo $__env->make('layouts.navbar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<!-- Container dengan pembatas lebar (container) agar layout tidak melebar mentok ke pinggir layar -->
<div class="container py-4">
  
  <!-- Bagian Header Utama Halaman -->
  <div class="text-center mb-5">
    <h2 class="fw-bold text-dark mb-2">Ringkasan Hari Ini</h2>
    <p class="text-muted fs-5">(<?php echo e($tanggalHariIni->translatedFormat('l, d F Y')); ?>)</p>
  </div>

  <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('viewAny', App\Models\User::class)): ?>
  <!-- SEKSI 1: SALES STATUS -->
  <div class="mb-5">
    <h4 class="fw-semibold text-secondary mb-3 border-bottom pb-2">Today's Sales</h4>
    <div class="row g-4"> <!-- g-4 memberikan jarak renggang otomatis antar kartu -->
      <div class="col-md-6">
        <div class="card h-100 shadow-sm border-0 bg-light"> <!-- shadow-sm & border-0 membuat kartu terlihat modern -->
          <div class="card-header bg-transparent border-0 text-muted fw-medium pt-3 pb-0">
            Total Nilai Penjualan Hari ini
          </div>
          <div class="card-body">
            <h3 class="card-title fw-bold text-primary mb-0">Rp <?php echo e(number_format($ringkasan['total_penjualan'])); ?></h3>
          </div>
        </div>
      </div>
      <div class="col-md-6">
        <div class="card h-100 shadow-sm border-0 bg-light">
          <div class="card-header bg-transparent border-0 text-muted fw-medium pt-3 pb-0">
            Jumlah Transaksi Hari ini
          </div>
          <div class="card-body">
            <!-- Menghilangkan tulisan "Rp" pada Jumlah Transaksi karena nilainya adalah kuantitas (jumlah lembar/kali transaksi) -->
            <h3 class="card-title fw-bold text-success mb-0"><?php echo e($ringkasan['total_transaksi']); ?> Transaksi</h3>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- SEKSI 2: CASH & PAYMENT STATUS -->
  <div class="mb-5">
    <h4 class="fw-semibold text-secondary mb-3 border-bottom pb-2">Cash & Payment Status</h4>
    <div class="row g-4">
      <div class="col-md-6">
        <div class="card h-100 shadow-sm border-0 bg-light">
          <div class="card-header bg-transparent border-0 text-muted fw-medium pt-3 pb-0">
            Total pembayaran tunai
          </div>
          <div class="card-body">
            <h3 class="card-title fw-bold text-dark mb-0">Rp <?php echo e(number_format($ringkasan['total_cash'])); ?></h3>
          </div>
        </div>
      </div>
      <div class="col-md-6">
        <div class="card h-100 shadow-sm border-0 bg-light">
          <div class="card-header bg-transparent border-0 text-muted fw-medium pt-3 pb-0">
            Total pembayaran non-tunai
          </div>
          <div class="card-body">
            <h3 class="card-title fw-bold text-dark mb-0">Rp <?php echo e(number_format($ringkasan['total_non_tunai'])); ?></h3>
          </div>
        </div>
      </div>
    </div>
  </div>
  <?php endif; ?>

  <!-- SEKSI 3: CRITICAL INVENTORY -->
  <div class="mb-5">
    <h4 class="fw-semibold text-secondary mb-4 border-bottom pb-2">Critical Inventory Status</h4>
    <div class="row g-4">
      <!-- Tabel Stok Rendah -->
      <div class="col-md-6">
        <div class="card shadow-sm p-3 border-0">
          <h5 class="fw-bold text-warning mb-3">⚠️ Daftar produk stok rendah</h5>
          <div class="table-responsive">
            <table class="table table-hover align-middle"> <!-- table-hover memberikan efek interaktif saat baris disentuh kursor -->
              <thead class="table-light">
                <tr>
                  <th scope="col" style="width: 10%">#</th>
                  <th scope="col" style="width: 65%">Nama</th>
                  <th scope="col" style="width: 25%">Stok</th>
                </tr>
              </thead>
              <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $produkStokRendah; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $produk): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                  <tr>
                    <td><strong><?php echo e($produkStokRendah->firstItem() + $index); ?></strong></td>
                    <td><?php echo e($produk->nama); ?></td>
                    <td><span class="badge bg-warning text-dark fw-bold"><?php echo e($produk->stok); ?></span></td>
                  </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                  <tr>
                    <td colspan="3" class="text-muted text-center py-4">
                      Seluruh produk berada dalam kondisi stok aman.
                    </td>
                  </tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
          <div class="mt-2">
            <?php echo e($produkStokRendah->links()); ?>

          </div>
        </div>
      </div>

      <!-- Tabel Habis Stok -->
      <div class="col-md-6">
        <div class="card shadow-sm p-3 border-0">
          <h5 class="fw-bold text-danger mb-3">❌ Produk habis stok</h5>
          <div class="table-responsive">
            <table class="table table-hover align-middle">
              <thead class="table-light">
                <tr>
                  <th scope="col" style="width: 10%">#</th>
                  <th scope="col" style="width: 65%">Nama</th>
                  <th scope="col" style="width: 25%">Stok</th>
                </tr>
              </thead>
              <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $produkStokHabis; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $produk): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                  <tr>
                    <td><strong><?php echo e($produkStokHabis->firstItem() + $index); ?></strong></td>
                    <td><?php echo e($produk->nama); ?></td>
                    <td><span class="badge bg-danger fw-bold"><?php echo e($produk->stok); ?></span></td>
                  </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                  <tr>
                    <td colspan="3" class="text-muted text-center py-4">
                      Tidak ada produk yang kehabisan stok.
                    </td>
                  </tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
          <div class="mt-2">
            <?php echo e($produkStokHabis->links()); ?>

          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- SEKSI 4: BEST SELLING PRODUCTS -->
  <div class="mb-5">
    <h4 class="fw-semibold text-secondary mb-3 border-bottom pb-2">Best Selling Products Today</h4>
    <div class="card shadow-sm p-3 border-0">
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
          <thead class="table-light">
            <tr>
              <th scope="col">Nama</th>
              <th scope="col" style="width: 20%">Sisa Stok</th>
              <th scope="col" style="width: 20%">Unit Terjual</th>
            </tr>
          </thead>
          <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $produkTerlaris; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $produk): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
              <tr>
                <td><strong><?php echo e($produk->nama); ?></strong></td>
                <td><?php echo e($produk->stok); ?></td>
                <td><span class="badge bg-success px-3 py-2 fw-semibold fs-6"><?php echo e($produk->total_terjual); ?></span></td>
              </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
              <tr>
                <td colspan="3" class="text-muted text-center py-4">
                  Belum ada produk yang terjual hari ini.
                </td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

</div>
<!-- batas Akhir isi konten -->
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\APK_POS\resources\views/dashboard.blade.php ENDPATH**/ ?>