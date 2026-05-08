

<?php $__env->startSection('title', 'Aspirasi'); ?>

<?php $__env->startSection('content'); ?>
<div class="min-h-screen flex items-center justify-center bg-slate-900">

    <div class="bg-white p-6 rounded-xl shadow-xl w-full max-w-md">
<?php if(session('success')): ?>
    <div class="bg-green-100 text-green-700 p-3 mb-3 rounded">
        <?php echo e(session('success')); ?>

    </div>
<?php endif; ?>

<h1 class="text-xl font-bold mb-4">Form Aspirasi</h1>

<form action="/aspirasi" method="POST" class="max-w-md">
    <?php echo csrf_field(); ?>

    <input type="text" name="nama" placeholder="Nama (opsional)" class="w-full mb-3 p-2 border">

    <textarea name="isi" placeholder="Tulis aspirasi..." class="w-full mb-3 p-2 border"></textarea>

    <button class="bg-blue-500 text-white px-4 py-2 rounded">Kirim</button>
</form>
      </div>

</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\latihan_laravel\resources\views/aspirasi/form.blade.php ENDPATH**/ ?>