<?php
/**
 * Landing Page - untuk pengunjung yang belum login
 */
$pageTitle = 'Temukan Skincare Terbaik Untukmu';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= APP_NAME ?> — Sistem Pendukung Keputusan Pemilihan Produk Skincare</title>
    <meta name="description" content="Temukan produk skincare terbaik berdasarkan analisis komposisi bahan aktif menggunakan metode Hybrid AHP, SAW & TOPSIS.">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .hero-gradient {
            background: linear-gradient(135deg, #e9d5ff 0%, #fce7f3 40%, #e9d5ff 70%, #fdf2f8 100%);
        }
        .float-animation {
            animation: float 6s ease-in-out infinite;
        }
        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-12px); }
        }
    </style>
</head>
<body class="min-h-screen hero-gradient">
    
    <!-- Navbar -->
    <nav class="bg-white/60 backdrop-blur-md border-b border-white/30 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <span class="text-2xl font-bold text-gray-900 italic">Skin<span class="text-purple-600">Match</span></span>
                
                <!-- Desktop links -->
                <div class="hidden sm:flex items-center gap-4">
                    <a href="<?= BASE_URL ?>/auth/login" class="text-sm font-medium text-gray-600 hover:text-purple-600 transition">Login</a>
                    <a href="<?= BASE_URL ?>/auth/register" class="text-sm bg-purple-600 text-white px-4 py-2 rounded-lg hover:bg-purple-700 transition font-medium">
                        Daftar Gratis
                    </a>
                </div>
                
                <!-- Mobile hamburger -->
                <button type="button" class="sm:hidden p-2 rounded-lg text-gray-500 hover:text-gray-700 hover:bg-white/50 transition"
                        onclick="document.getElementById('landingMobileMenu').classList.toggle('hidden')">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>
            
            <!-- Mobile menu -->
            <div id="landingMobileMenu" class="hidden sm:hidden border-t border-white/30 pb-4 pt-2 space-y-2">
                <a href="<?= BASE_URL ?>/auth/login" class="block px-3 py-2 text-sm font-medium text-gray-600 hover:text-purple-600 hover:bg-white/30 rounded-lg transition">Login</a>
                <a href="<?= BASE_URL ?>/auth/register" class="block text-sm bg-purple-600 text-white px-3 py-2 rounded-lg hover:bg-purple-700 transition font-medium text-center">
                    Daftar Gratis
                </a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <div class="max-w-4xl mx-auto px-4 pt-12 sm:pt-20 pb-20 sm:pb-32 text-center">
        <h1 class="text-3xl sm:text-4xl md:text-5xl font-bold text-gray-900 leading-tight mb-4">
            Temukan Skincare Terbaik<br>Untukmu
        </h1>
        <p class="text-gray-600 text-base sm:text-lg mb-8 sm:mb-10 max-w-2xl mx-auto leading-relaxed px-2">
            Bandingkan produk skincare berdasarkan <strong>komposisi bahan aktif</strong>, bukan hanya klaim pemasaran. 
            Didukung metode ilmiah AHP, SAW & TOPSIS.
        </p>
        <a href="<?= BASE_URL ?>/auth/register"
           class="inline-block bg-gradient-to-r from-purple-500 to-pink-500 text-white px-6 sm:px-8 py-3 sm:py-4 rounded-xl text-base sm:text-lg font-semibold hover:from-purple-600 hover:to-pink-600 transition shadow-xl shadow-purple-200/50">
            Mulai Bandingkan →
        </a>
    </div>

    <!-- Features -->
    <div class="max-w-5xl mx-auto px-4 pb-20">
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4 sm:gap-6">
            <div class="bg-white/70 backdrop-blur-sm rounded-2xl p-5 sm:p-6 border border-white/50 float-animation" style="animation-delay: 0s;">
                <div class="text-3xl mb-3">🔬</div>
                <h3 class="font-semibold text-gray-800 mb-2">Analisis Komposisi</h3>
                <p class="text-sm text-gray-500 leading-relaxed">Sistem menganalisis urutan bahan aktif pada label produk untuk menentukan dominasi konsentrasi.</p>
            </div>
            <div class="bg-white/70 backdrop-blur-sm rounded-2xl p-5 sm:p-6 border border-white/50 float-animation" style="animation-delay: 1s;">
                <div class="text-3xl mb-3">📊</div>
                <h3 class="font-semibold text-gray-800 mb-2">Metode Ilmiah</h3>
                <p class="text-sm text-gray-500 leading-relaxed">Triple Hybrid AHP-SAW-TOPSIS menghasilkan rekomendasi yang objektif dan terukur secara matematis.</p>
            </div>
            <div class="bg-white/70 backdrop-blur-sm rounded-2xl p-5 sm:p-6 border border-white/50 float-animation sm:col-span-2 md:col-span-1" style="animation-delay: 2s;">
                <div class="text-3xl mb-3">⚠️</div>
                <h3 class="font-semibold text-gray-800 mb-2">Peringatan Kulit</h3>
                <p class="text-sm text-gray-500 leading-relaxed">Sistem mendeteksi bahan yang berpotensi tidak cocok dengan jenis kulit Anda.</p>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="text-center py-6 px-4">
        <p class="text-sm text-gray-400">
            &copy; <?= date('Y') ?> <?= APP_NAME ?> — Amelinda Renjani · 20220040163 · Universitas Nusa Putra
        </p>
    </footer>
</body>
</html>
