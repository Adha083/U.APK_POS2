<?php $__env->startSection('title', 'Users'); ?>

<?php $__env->startSection('content'); ?>
<?php echo $__env->make('layouts.navbar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<!-- Container utama dengan padding agar layout tidak menyentuh ujung layar -->
<div class="container py-4">

    <!-- Bagian Header: Menyatukan Judul dan Tombol Create dalam satu baris horizontal -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold text-dark mb-0">Halaman Users</h2>
            <p class="text-muted small mb-0">Kelola data hak akses pengguna sistem POS</p>
        </div>
        <a href="<?php echo e(route('admin.users.create')); ?>" class="btn btn-primary px-4 py-2 fw-semibold shadow-sm">
            ➕ Create User
        </a>
    </div>

    <!-- Bagian Filter & Pencarian: Dibungkus kartu dan dibuat tidak terlalu lebar -->
    <div class="card shadow-sm border-0 mb-4 bg-light">
        <div class="card-body p-3">
            <form action="<?php echo e(route('admin.users')); ?>" method="GET" class="m-0">
                <div class="row g-2 align-items-center">
                    <div class="col-md-5 col-lg-4"> <!-- Membatasi lebar kotak search agar tidak melar penuh -->
                        <div class="input-group">
                            <input
                                type="text"
                                name="search"
                                value="<?php echo e(request('search')); ?>"
                                class="form-control bg-white border-secondary-subtle"
                                placeholder="Cari nama atau email..."
                            >
                            <button class="btn btn-primary" type="submit">
                                Cari
                            </button>
                        </div>
                    </div>
                    <?php if(request('search')): ?>
                        <div class="col-auto">
                            <a href="<?php echo e(route('admin.users')); ?>" class="btn btn-outline-secondary">Reset</a>
                        </div>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>

    <!-- Bagian Tabel Data: Dibungkus di dalam kartu modern dengan efek hover yang lembut -->
    <div class="card shadow-sm border-0 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light border-bottom text-uppercase fs-7 text-muted">
                    <tr>
                        <th scope="col" class="py-3 px-4" style="width: 5%">#</th>
                        <th scope="col" class="py-3">Name</th>
                        <th scope="col" class="py-3">Email</th>
                        <th scope="col" class="py-3" style="width: 15%">Role</th>
                        <th scope="col" class="py-3 text-end px-4" style="width: 20%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                  <tr class="border-bottom-0">
                    <td class="px-4 text-muted"><strong><?php echo e($users->firstItem() + $loop->index); ?></strong></td>
                    <td class="fw-semibold text-dark"><?php echo e($user->name); ?></td>
                    <td class="text-secondary"><?php echo e($user->email); ?></td>
                    <td>
                        <!-- Mengubah teks role mentah menjadi badge warna kapsul yang modis -->
                        <?php if($user->role->name == 'admin'): ?>
                            <span class="badge bg-primary-subtle text-primary px-3 py-2 rounded-pill fw-bold text-capitalize">
                                🛡️ <?php echo e($user->role->name); ?>

                            </span>
                        <?php else: ?>
                            <span class="badge bg-success-subtle text-success px-3 py-2 rounded-pill fw-bold text-capitalize">
                                🧑‍💼 <?php echo e($user->role->name); ?>

                            </span>
                        <?php endif; ?>
                    </td>
                    <td class="text-end px-4">
                        <!-- Menghapus pemisah jadul '||' dan menggantinya dengan d-flex gap untuk jarak antar tombol yang konsisten -->
                        <div class="d-inline-flex gap-2">
                            <a href="<?php echo e(route('admin.users.edit', $user)); ?>" class="btn btn-sm btn-warning fw-medium px-3 text-dark">
                                Edit Akun
                            </a>
                            <form action="<?php echo e(route('admin.users.destroy', $user)); ?>" method="POST" class="m-0">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button class="btn btn-sm btn-danger fw-medium px-3" onclick="return confirm('Yakin hapus user ini?')">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </td>
                  </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Bagian Navigasi Halaman (Pagination) -->
    <div class="d-flex justify-content-between align-items-center mt-4 px-2">
        <div class="text-muted small">
            Menampilkan <?php echo e($users->firstItem() ?? 0); ?> sampai <?php echo e($users->lastItem() ?? 0); ?> dari <?php echo e($users->total()); ?> pengguna.
        </div>
        <div>
            <?php echo e($users->links()); ?>

        </div>
    </div>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\APK_POS\resources\views/users/index.blade.php ENDPATH**/ ?>