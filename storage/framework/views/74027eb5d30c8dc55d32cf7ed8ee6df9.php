

<?php $__env->startSection('title', 'Pendaftaran'); ?>

<?php $__env->startSection('content'); ?>
<div class="min-h-screen flex items-center justify-center bg-slate-900">

    <div class="bg-white p-6 rounded-xl shadow-xl w-full max-w-md">

<?php if(session('success')): ?>
    <div class="bg-green-100 text-green-700 p-3 mb-3 rounded">
        <?php echo e(session('success')); ?>

    </div>
<?php endif; ?>

<h1 class="text-xl font-bold mb-4">Form Pendaftaran Anggota</h1>

<form action="/daftar" method="POST" class="max-w-md">
    <?php echo csrf_field(); ?>

    <input type="text" name="nama" placeholder="Nama" class="w-full mb-3 p-2 border">
    <input type="text" name="nim" placeholder="NIM" class="w-full mb-3 p-2 border">
    <input type="email" name="email" placeholder="Email" class="w-full mb-3 p-2 border">
    <input type="text" name="prodi" placeholder="Prodi" class="w-full mb-3 p-2 border">

    <textarea name="alasan" placeholder="Alasan bergabung" class="w-full mb-3 p-2 border"></textarea>

    <button class="bg-blue-500 text-white px-4 py-2 rounded">Daftar</button>
</form>

    </div>

</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\latihan_laravel\resources\views/member/form.blade.php ENDPATH**/ ?>