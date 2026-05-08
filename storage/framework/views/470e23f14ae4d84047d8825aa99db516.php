<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>

    <script src="https://cdn.tailwindcss.com"></script>

</head>
<body>

<div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-sky-800 to-sky-700">

    <form method="POST" action="/login"
          class="bg-white/90 backdrop-blur-md p-8 rounded-2xl shadow-2xl w-80">

        <?php echo csrf_field(); ?>

        <h2 class="text-2xl font-bold text-center text-slate-700 mb-1">
            Login
        </h2>

        <p class="text-sm text-gray-500 text-center mb-6">
            Silakan masuk ke sistem
        </p>

        <input type="text" name="username"
            placeholder="Username"
            class="w-full mb-3 p-2 border rounded">

        <input type="password" name="password"
            placeholder="Password"
            class="w-full mb-3 p-2 border rounded">

        <button class="bg-blue-500 text-white px-4 py-2 w-full rounded">
            Login
        </button>

        <?php if(session('error')): ?>
            <div class="bg-red-100  text-center text-red-600 p-2 mb-3 rounded text-sm">
                <?php echo e(session('error')); ?>

            </div>
        <?php endif; ?>
        
    </form>

</div>

</body>
</html><?php /**PATH D:\Laravel\latihan_laravel\resources\views/auth/login.blade.php ENDPATH**/ ?>