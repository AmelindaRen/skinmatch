<!-- AHP Index — Daftar Kategori Tujuan -->
<div class="mb-6">
    <p class="text-sm text-gray-500">
        Konfigurasi bobot AHP untuk setiap kategori tujuan penggunaan. Setiap tujuan memiliki matriks perbandingan berpasangan yang terpisah.
    </p>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
    <?php foreach ($goals as $goal): ?>
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 sm:p-6 hover:shadow-md transition">
        <div class="flex items-start justify-between gap-2 mb-3">
            <div class="min-w-0">
                <span class="text-xs font-mono bg-purple-100 text-purple-700 px-2 py-0.5 rounded"><?= e($goal['kode']) ?></span>
                <h3 class="text-base sm:text-lg font-semibold text-gray-800 mt-2"><?= e($goal['nama_tujuan']) ?></h3>
            </div>
            <?php if ($goal['is_consistent']): ?>
                <span class="text-xs bg-green-100 text-green-700 px-2 py-1 rounded-full font-medium shrink-0">✅ Konsisten</span>
            <?php elseif ($goal['matriks_id']): ?>
                <span class="text-xs bg-red-100 text-red-700 px-2 py-1 rounded-full font-medium shrink-0">❌ Tidak Konsisten</span>
            <?php else: ?>
                <span class="text-xs bg-gray-100 text-gray-500 px-2 py-1 rounded-full font-medium shrink-0">Belum diisi</span>
            <?php endif; ?>
        </div>

        <p class="text-sm text-gray-500 mb-3"><?= $goal['jumlah_kriteria'] ?> kriteria bahan aktif</p>
        
        <?php if ($goal['matriks_id']): ?>
        <p class="text-xs text-gray-400 mb-4">
            CR: <?= number_format($goal['consistency_ratio'], 4) ?> 
            · Terakhir diupdate: <?= date('d M Y', strtotime($goal['ahp_updated'])) ?>
        </p>
        <?php endif; ?>

        <a href="<?= BASE_URL ?>/admin/ahp/matrix/<?= $goal['id'] ?>" 
           class="inline-block text-sm bg-purple-600 text-white px-4 py-2 rounded-lg hover:bg-purple-700 transition font-medium w-full text-center">
            <?= $goal['matriks_id'] ? 'Edit Matriks' : 'Atur Matriks' ?>
        </a>
    </div>
    <?php endforeach; ?>
</div>
