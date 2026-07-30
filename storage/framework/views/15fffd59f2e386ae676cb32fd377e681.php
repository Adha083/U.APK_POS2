<!-- memanggil file app.blade.php --> 
 

<!-- mengirimkan nilai ke tittle untuk ditampilkan --> 
<?php $__env->startSection('title', 'Ini Halaman Ujicoba'); ?> 

<!-- batas awal isi konten --> 
<?php $__env->startSection('content'); ?> 

<style>
    /* CSS Utama: Mengatur transisi semua elemen secara bersamaan */
    .login-container {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        transition: background-color 0.6s ease, 
                    color 0.6s ease, 
                    border-color 0.6s ease, 
                    width 0.6s cubic-bezier(0.25, 1, 0.3, 1), 
                    height 0.6s cubic-bezier(0.25, 1, 0.3, 1),
                    box-shadow 0.6s ease;
        overflow: hidden;
    }

    /* Tampilan awal: Kotak kecil biru gelap */
    .box-closed {
        width: 140px;
        height: 50px;
        cursor: pointer;
        background-color: #1e293b; 
        color: #ffffff;            
        border: 1px solid #0f172a;
        border-radius: 30px;       
        box-shadow: 0 4px 15px rgba(30, 41, 59, 0.3);
    }

    /* Tampilan akhir: Kartu form login putih */
    .box-open {
        width: 20rem;
        height: auto;
        background-color: #ffffff; 
        color: #212529;            
        border: 1px solid #dee2e6;
        border-radius: 12px;       
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
    }

    /* Form default-nya disembunyikan dan transisinya disamakan (0.6s) */
    .form-fade {
        opacity: 0;
        visibility: hidden;
        display: block; /* Tetap block agar dimensinya langsung terbaca bersamaan */
        height: 0;
        overflow: hidden;
        transition: opacity 0.6s ease, height 0.6s cubic-bezier(0.25, 1, 0.3, 1);
    }

    /* Begitu class 'box-closed' hilang, form langsung muncul secara instan & bersamaan */
    .login-container:not(.box-closed) .form-fade {
        opacity: 1;
        visibility: visible;
        height: auto;
    }
</style>


<!-- Container Utama dengan deteksi kursor dan penghenti gelembung klik (stopPropagation) -->
<div id="loginCard" class="login-container box-closed text-center" 
     onmouseenter="expandCard()" 
     onmouseleave="collapseCard()"
     onclick="event.stopPropagation()">
    
    <!-- Judul / Header yang selalu terlihat -->
    <h5 id="loginTitle" class="m-0 d-flex align-items-center justify-content-center h-100" style="padding: 12px; font-size: 1.1rem; font-weight: 500; transition: all 0.3s;">
        Login 
    </h5>
    
    <!-- Bagian Form -->
    <div id="loginForm" class="card-body form-fade text-start p-4">
        <form action="<?php echo e(route('auth')); ?>" method="POST"> 
            <?php echo csrf_field(); ?> 
            <div class="mb-3"> 
                <label for="exampleInputEmail1" class="form-label">Email address</label> 
                <!-- Ditambahkan onfocus untuk mengunci form saat mulai mengetik -->
                <input type="email" name="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" onfocus="lockCard()"> 
                <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> 
                    <div class="badge text-bg-danger mt-1"><?php echo e($message); ?></div> 
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?> 
            </div> 
            <div class="mb-3"> 
                <label for="exampleInputPassword1" class="form-label">Password</label> 
                <!-- Ditambahkan onfocus untuk mengunci form saat mulai mengetik -->
                <input type="password" name="password" class="form-control" id="exampleInputPassword1" onfocus="lockCard()"> 
                <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> 
                    <div class="badge text-bg-danger mt-1"><?php echo e($message); ?></div> 
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?> 
            </div> 
            <button type="submit" class="btn btn-primary w-100 mt-2">Submit</button> 
        </form> 
    </div> 
</div>

<script>
    const card = document.getElementById('loginCard');
    const title = document.getElementById('loginTitle');
    let isLocked = false; 

    // 1. Fungsi saat kursor masuk (Langsung membesar & form langsung memudar tanpa jeda)
    function expandCard() {
        if (isLocked) return; 

        card.classList.remove('box-closed');
        card.classList.add('box-open');

        title.classList.remove('h-100');
        title.style.borderBottom = "1px solid #dee2e6";
        title.style.backgroundColor = "#f8f9fa";
        title.style.padding = "15px";
        title.style.color = "#212529"; 
    }

    // 2. Fungsi saat kursor keluar (Langsung mengecil bersamaan)
    function collapseCard() {
        if (isLocked) return; 

        card.classList.remove('box-open');
        card.classList.add('box-closed');

        title.classList.add('h-100');
        title.style.borderBottom = "none";
        title.style.backgroundColor = "transparent";
        title.style.padding = "12px";
        title.style.color = "#ffffff"; 
    }

    // 3. Mengunci form saat kolom input mulai aktif
    function lockCard() {
        isLocked = true;
    }

    // 4. Klik di luar area login untuk menutup kembali
    document.addEventListener('click', function() {
        if (isLocked) {
            isLocked = false; 
            collapseCard();   
        }
    });
</script>



<!-- batas Akhir isi konten --> 
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\APK_POS\resources\views/login.blade.php ENDPATH**/ ?>