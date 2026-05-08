

<?php $__env->startSection('title', 'Dashboard'); ?>

<?php $__env->startSection('content'); ?>

<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-slate-700">Dashboard</h1>

    <a href="/logout"
       class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg text-sm transition">
        Logout
    </a>
</div>

<!-- WELCOME CARD -->
<div class="bg-gradient-to-r from-green-900 to-blue-900 text-white p-6 rounded-xl shadow mb-6">
    <h2 class="text-lg font-semibold">Selamat Datang 👋</h2>
    <p class="mt-1 text-sm">
        Halo, <span class="font-bold"><?php echo e(session('user')); ?></span>
    </p>
</div>

<!-- MENU / FITUR -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">

    <!-- CARD ABSENSI -->
    <a href="/absensi"
       class="bg-blue shadow hover:shadow-lg p-6 rounded-xl transition transform hover:-translate-y-1">

        <h3 class="text-lg font-semibold text-slate-700 mb-2">
            📋 Input Presensi
        </h3>

        <p class="text-sm text-gray-500">
            Kelola dan input data kehadiran anggota
        </p>

    </a>

    <!-- CARD DATA (opsional tambahan) -->
    <div class="bg-white shadow p-6 rounded-xl">

        <h3 class="text-lg font-semibold text-slate-700 mb-2">
            📊 Statistik
        </h3>

        <p class="text-sm text-gray-500">
            Fitur ini bisa kamu isi nanti (jumlah anggota, dll)
        </p>

    </div>

</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\latihan_laravel\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>