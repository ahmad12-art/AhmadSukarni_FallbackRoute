<form action="/aspirasi" method="POST" class="max-w-md mx-auto mt-10">
    <?php echo csrf_field(); ?>

    <input type="text" name="nama" placeholder="Nama (opsional)" class="w-full mb-3 p-2 border">

    <textarea name="isi" placeholder="Tulis aspirasi..." class="w-full mb-3 p-2 border"></textarea>

    <button class="bg-green-500 text-white px-4 py-2">Kirim</button>
</form><?php /**PATH C:\xampp\htdocs\latihan_laravel\resources\views/aspiration/form.blade.php ENDPATH**/ ?>