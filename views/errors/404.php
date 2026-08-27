<?php $pageTitle = '404 - Halaman Tidak Ditemukan'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 — <?= APP_NAME ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body class="font-['Inter'] bg-gradient-to-br from-purple-50 via-pink-50 to-purple-100 min-h-screen flex items-center justify-center">
    <div class="text-center">
        <h1 class="text-8xl font-bold text-purple-300 mb-4">404</h1>
        <p class="text-xl text-gray-600 mb-6">Halaman yang Anda cari tidak ditemukan.</p>
        <a href="<?= BASE_URL ?>/" class="inline-block bg-purple-600 text-white px-6 py-3 rounded-lg hover:bg-purple-700 transition font-medium">
            Kembali ke Beranda
        </a>
    </div>
</body>
</html>
