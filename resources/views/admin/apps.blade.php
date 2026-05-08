<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HMIT 2026</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <nav class="bg-slate-900 text-white p-4">
        <div class="container mx-auto flex justify-between">
            <h1 class="font-bold">HMIT</h1>
            <div>
                <a href="#" class="mx-2">Home</a>
                <a href="#about" class="mx-2">Tentang</a>
            </div>
        </div>
    </nav>

    @yield('content')

    <footer class="bg-slate-900 text-white text-center p-4 mt-10">
        <p>&copy; 2026 Himpunan Mahasiswa Informatika</p>
    </footer>
</body>
</html>