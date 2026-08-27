<?php 
$pageTitle = 'Register';
$db = getDB();
$jenisKulit = $db->query("SELECT * FROM jenis_kulit ORDER BY id")->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar — <?= APP_NAME ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="min-h-screen bg-gradient-to-br from-purple-100 via-pink-50 to-purple-200 flex items-center justify-center p-4">

    <div class="w-full max-w-md">
        <!-- Logo -->
        <div class="text-center mb-8">
            <a href="<?= BASE_URL ?>/" class="text-3xl font-bold text-gray-900 italic">
                Skin<span class="text-purple-600">Match</span>
            </a>
            <p class="text-gray-500 mt-2 text-sm">Buat akun untuk mulai membandingkan skincare</p>
        </div>

        <!-- Card -->
        <div class="bg-white/80 backdrop-blur-xl rounded-2xl shadow-xl p-8 border border-white/50">
            <h2 class="text-xl font-semibold text-gray-800 mb-6">Buat Akun Baru</h2>

            <!-- Flash Messages -->
            <?php if ($flash = getFlash('error')): ?>
            <div class="bg-red-50 border border-red-200 text-red-600 px-4 py-3 rounded-lg text-sm mb-4">
                <?= e($flash) ?>
            </div>
            <?php endif; ?>

            <form method="POST" action="<?= BASE_URL ?>/auth/register" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                    <input type="text" name="nama" required
                           class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-purple-500 focus:border-transparent outline-none transition"
                           placeholder="Masukkan nama lengkap">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                    <input type="email" name="email" required
                           class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-purple-500 focus:border-transparent outline-none transition"
                           placeholder="email@contoh.com">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Jenis Kulit <span class="text-xs text-gray-400">(Opsional)</span></label>
                    <div class="grid grid-cols-2 gap-2">
                        <?php foreach ($jenisKulit as $jk): ?>
                        <label class="flex items-center gap-2 px-3 py-2 rounded-lg border border-gray-200 hover:border-purple-300 cursor-pointer transition has-[:checked]:border-purple-500 has-[:checked]:bg-purple-50">
                            <input type="checkbox" name="jenis_kulit_ids[]" value="<?= $jk['id'] ?>"
                                   class="w-4 h-4 text-purple-600 rounded border-gray-300 focus:ring-purple-500">
                            <span class="text-sm text-gray-700"><?= e($jk['nama_jenis']) ?></span>
                        </label>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                    <input type="password" name="password" required minlength="6"
                           class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-purple-500 focus:border-transparent outline-none transition"
                           placeholder="Minimal 6 karakter">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Konfirmasi Password</label>
                    <input type="password" name="password_confirm" required minlength="6"
                           class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-purple-500 focus:border-transparent outline-none transition"
                           placeholder="Ulangi password">
                </div>

                <button type="submit"
                        class="w-full py-3 bg-gradient-to-r from-purple-500 to-pink-500 text-white rounded-xl font-semibold hover:from-purple-600 hover:to-pink-600 transition shadow-lg shadow-purple-200">
                    Daftar
                </button>
            </form>

            <p class="text-center text-sm text-gray-500 mt-6">
                Sudah punya akun? 
                <a href="<?= BASE_URL ?>/auth/login" class="text-purple-600 font-semibold hover:underline">Masuk</a>
            </p>
        </div>
    </div>

</body>
</html>
