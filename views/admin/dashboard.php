<!-- Dashboard Admin -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6 mb-6 sm:mb-8">
    <!-- Stat Cards -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 sm:p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500 font-medium">Total Brand</p>
                <p class="text-2xl sm:text-3xl font-bold text-gray-800 mt-1"><?= $stats['brands'] ?></p>
            </div>
            <div class="w-10 h-10 sm:w-12 sm:h-12 bg-purple-100 rounded-xl flex items-center justify-center text-xl sm:text-2xl">🏷️</div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 sm:p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500 font-medium">Total Produk</p>
                <p class="text-2xl sm:text-3xl font-bold text-gray-800 mt-1"><?= $stats['products'] ?></p>
            </div>
            <div class="w-10 h-10 sm:w-12 sm:h-12 bg-blue-100 rounded-xl flex items-center justify-center text-xl sm:text-2xl">📦</div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 sm:p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500 font-medium">Bahan Aktif</p>
                <p class="text-2xl sm:text-3xl font-bold text-gray-800 mt-1"><?= $stats['ingredients'] ?></p>
            </div>
            <div class="w-10 h-10 sm:w-12 sm:h-12 bg-green-100 rounded-xl flex items-center justify-center text-xl sm:text-2xl">🧪</div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 sm:p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500 font-medium">User Terdaftar</p>
                <p class="text-2xl sm:text-3xl font-bold text-gray-800 mt-1"><?= $stats['users'] ?></p>
            </div>
            <div class="w-10 h-10 sm:w-12 sm:h-12 bg-pink-100 rounded-xl flex items-center justify-center text-xl sm:text-2xl">👤</div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 sm:p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500 font-medium">Kategori Tujuan</p>
                <p class="text-2xl sm:text-3xl font-bold text-gray-800 mt-1"><?= $stats['goals'] ?></p>
            </div>
            <div class="w-10 h-10 sm:w-12 sm:h-12 bg-yellow-100 rounded-xl flex items-center justify-center text-xl sm:text-2xl">🎯</div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 sm:p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500 font-medium">AHP Terkonfigurasi</p>
                <p class="text-2xl sm:text-3xl font-bold text-gray-800 mt-1"><?= $stats['ahp_configured'] ?> / <?= $stats['goals'] ?></p>
            </div>
            <div class="w-10 h-10 sm:w-12 sm:h-12 bg-indigo-100 rounded-xl flex items-center justify-center text-xl sm:text-2xl">⚙️</div>
        </div>
    </div>
</div>

<!-- Produk per Brand -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-4 sm:gap-6">
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 sm:p-6">
        <h3 class="text-base sm:text-lg font-semibold text-gray-800 mb-4">Produk per Brand</h3>
        <div class="space-y-3">
            <?php foreach ($produkPerBrand as $item): ?>
            <div class="flex items-center justify-between gap-3">
                <span class="text-sm text-gray-600 truncate min-w-0"><?= e($item['nama_brand']) ?></span>
                <div class="flex items-center gap-2 sm:gap-3 shrink-0">
                    <div class="w-20 sm:w-32 bg-gray-100 rounded-full h-2">
                        <?php $max = max(array_column($produkPerBrand, 'total')); $pct = $max > 0 ? ($item['total'] / $max) * 100 : 0; ?>
                        <div class="bg-purple-500 h-2 rounded-full" style="width: <?= $pct ?>%"></div>
                    </div>
                    <span class="text-sm font-semibold text-gray-800 w-8 text-right"><?= $item['total'] ?></span>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Rekomendasi Terbaru -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 sm:p-6">
        <h3 class="text-base sm:text-lg font-semibold text-gray-800 mb-4">Rekomendasi Terbaru</h3>
        <?php if (empty($recentRecs)): ?>
            <p class="text-sm text-gray-400 text-center py-8">Belum ada rekomendasi.</p>
        <?php else: ?>
        <div class="space-y-3">
            <?php foreach ($recentRecs as $rec): ?>
            <div class="flex items-center justify-between gap-3 py-2 border-b border-gray-50 last:border-0">
                <div class="min-w-0">
                    <p class="text-sm font-medium text-gray-700 truncate"><?= e($rec['user_nama'] ?? 'Guest') ?></p>
                    <p class="text-xs text-gray-400 truncate"><?= e($rec['nama_tujuan']) ?> · <?= e($rec['nama_kategori']) ?></p>
                </div>
                <span class="text-xs text-gray-400 shrink-0"><?= date('d M Y', strtotime($rec['created_at'])) ?></span>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</div>
