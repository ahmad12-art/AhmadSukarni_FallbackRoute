

<?php $__env->startSection('title', 'Dashboard'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-4xl mx-auto">

    <!-- HEADER -->
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-slate-700">Form Absensi</h2>

        <a href="/admin"
           class="text-sm bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg transition">
            ⬅ Kembali
        </a>
    </div>

    <!-- ALERT -->
    <?php if(session('success')): ?>
        <div class="bg-green-100 text-green-700 p-3 mb-4 rounded-lg border border-green-300">
            <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

    <!-- FORM CARD -->
    <div class="bg-white shadow-lg rounded-2xl p-6 mb-6">

        <form method="POST" action="/absensi" class="space-y-4">
            <?php echo csrf_field(); ?>

            <!-- NAMA -->
            <div>
                <label class="text-sm font-medium text-slate-600">Nama</label>
                <input type="text" name="nama"
                    class="w-full mt-1 p-2 border rounded-lg focus:ring-2 focus:ring-blue-400"
                    placeholder="Masukkan nama">
            </div>

            <!-- KELAS -->
            <div>
                <label class="text-sm font-medium text-slate-600">Kelas</label>
                <input type="text" name="kelas"
                    class="w-full mt-1 p-2 border rounded-lg focus:ring-2 focus:ring-blue-400"
                    placeholder="Masukkan kelas">
            </div>

            <!-- STATUS -->
            <div>
                <label class="text-sm font-medium text-slate-600">Status</label>
                <select name="status"
                    class="w-full mt-1 p-2 border rounded-lg focus:ring-2 focus:ring-blue-400">

                    <option value="Hadir">Hadir</option>
                    <option value="Izin">Izin</option>
                    <option value="Alpha">Alpha</option>

                </select>
            </div>

            <!-- BUTTON -->
            <button type="submit"
                class="w-full bg-blue-500 hover:bg-blue-600 text-white py-2 rounded-lg transition">
                Simpan Absensi
            </button>

        </form>

    </div>

    <!-- RIWAYAT -->
    <div class="bg-white shadow-lg rounded-2xl p-6">

        <h3 class="text-lg font-semibold text-slate-700 mb-4">
            📋 Riwayat Absensi
        </h3>

        <?php if(session('absensi')): ?>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">

                    <thead class="bg-gray-100">
                        <tr>
                            <th class="p-2">Nama</th>
                            <th>Kelas</th>
                            <th>Status</th>
                            <th>Waktu</th>
                            <th>Hari</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php $__currentLoopData = session('absensi'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr class="border-t hover:bg-gray-50">
                            <td class="p-2"><?php echo e($a['nama']); ?></td>
                            <td><?php echo e($a['kelas']); ?></td>

                            <td>
                                <span class="
                                    px-2 py-1 rounded text-white text-xs
                                    <?php echo e($a['status'] == 'Hadir' ? 'bg-green-500' : ''); ?>

                                    <?php echo e($a['status'] == 'Izin' ? 'bg-yellow-500' : ''); ?>

                                    <?php echo e($a['status'] == 'Alpha' ? 'bg-red-500' : ''); ?>

                                ">
                                    <?php echo e($a['status']); ?>

                                </span>
                            </td>

                            <td><?php echo e($a['waktu']); ?></td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>

                </table>
            </div>
        <?php else: ?>
            <p class="text-gray-500 text-sm">Belum ada data absensi</p>
        <?php endif; ?>

    </div>

</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\latihan_laravel\resources\views/admin/absensi.blade.php ENDPATH**/ ?>