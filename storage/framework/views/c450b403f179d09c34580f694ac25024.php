<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'HMIT'); ?></title>
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        .active {
            color: #38bdf8;
            font-weight: 600;
        }
    </style>
</head>

<body class="bg-slate-100 text-slate-800">

<!-- NAVBAR -->
<nav class="bg-slate-900/90 backdrop-blur-md text-white px-6 py-4 flex justify-between items-center shadow-md sticky top-0 z-50">

    <!-- LOGO -->
    <h1 class="text-lg font-bold tracking-wide">HMIT</h1>

    <!-- MENU -->
    <div class="space-x-6 text-sm">
        <a href="/" 
           class="hover:text-sky-400 transition <?php echo e(request()->is('/') ? 'active' : ''); ?>">
           Beranda
        </a>

        <a href="/daftar" 
           class="hover:text-sky-400 transition <?php echo e(request()->is('daftar') ? 'active' : ''); ?>">
           Pendaftaran
        </a>

        <a href="/aspirasi" 
           class="hover:text-sky-400 transition <?php echo e(request()->is('aspirasi') ? 'active' : ''); ?>">
           Aspirasi
        </a>
    </div>

</nav>

<!-- HERO / HEADER (OPSIONAL) -->
<div class="bg-gradient-to-r from-slate-900 to-slate-700 text-white py-10 text-center shadow">
    <h1 class="text-3xl font-bold"><?php echo $__env->yieldContent('header', 'Website Himpunan'); ?></h1>
    <p class="text-sm mt-2 text-slate-300">
        Sistem informasi dan layanan mahasiswa
    </p>
</div>

<!-- CONTENT -->
<div class="max-w-5xl mx-auto p-6">

    <!-- CARD WRAPPER -->
    <div class="bg-white rounded-2xl shadow-lg p-6">
        <?php echo $__env->yieldContent('content'); ?>
    </div>

</div>

<!-- FOOTER -->
<footer class="text-center text-sm text-gray-500 py-6">
    © <?php echo e(date('Y')); ?> HMIT - All rights reserved
</footer>

</body>
</html><?php /**PATH C:\xampp\htdocs\latihan_laravel\resources\views/layouts/app.blade.php ENDPATH**/ ?>