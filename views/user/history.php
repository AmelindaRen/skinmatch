<!-- Riwayat Rekomendasi -->
<div class="max-w-4xl mx-auto px-4 py-8 sm:py-12">
    <h1 class="text-xl sm:text-2xl font-bold text-gray-900 mb-6">Riwayat Rekomendasi</h1>

    <?php if (empty($history)): ?>
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-8 sm:p-12 text-center">
        <p class="text-gray-400 mb-4">Anda belum pernah melakukan perbandingan produk.</p>
        <a href="<?= BASE_URL ?>/" 
           class="inline-block bg-purple-600 text-white px-6 py-2.5 rounded-lg hover:bg-purple-700 transition font-medium">
            Mulai Bandingkan
        </a>
    </div>
    <?php else: ?>
    <div class="space-y-3">
        <?php foreach ($history as $h): 
            // Tentukan URL: group atau single
            $resultUrl = $h['group_id'] 
                ? BASE_URL . '/recommend/result-group/' . $h['group_id']
                : BASE_URL . '/recommend/result/' . $h['id'];
        ?>
        <a href="<?= $resultUrl ?>" 
           class="block bg-white rounded-xl shadow-sm border border-gray-100 p-4 sm:p-5 hover:shadow-md hover:border-purple-200 transition">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 sm:gap-4">
                <div class="min-w-0">
                    <div class="flex flex-wrap items-center gap-2 mb-1">
                        <?php foreach ($h['tujuan_list'] as $tujuan): ?>
                        <span class="text-sm font-semibold text-gray-800"><?= e($tujuan) ?></span>
                        <?php if ($tujuan !== end($h['tujuan_list'])): ?>
                        <span class="text-gray-300">+</span>
                        <?php endif; ?>
                        <?php endforeach; ?>
                        <span class="text-xs bg-blue-50 text-blue-600 px-2 py-0.5 rounded-full"><?= e($h['nama_kategori']) ?></span>
                    </div>
                    <div class="flex flex-wrap items-center gap-1 mb-1">
                        <?php if (!empty($h['skin_type_names'])): ?>
                            <?php foreach ($h['skin_type_names'] as $skinName): ?>
                            <span class="text-xs bg-gray-100 text-gray-500 px-2 py-0.5 rounded-full"><?= e($skinName) ?></span>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                    <p class="text-xs text-gray-400"><?= $h['jumlah_produk'] ?> produk dibandingkan</p>
                </div>
                <div class="flex sm:flex-col items-center sm:items-end justify-between sm:justify-start gap-2 sm:gap-0 shrink-0">
                    <p class="text-xs text-gray-400"><?= date('d M Y, H:i', strtotime($h['created_at'])) ?></p>
                    <span class="text-purple-600 text-sm font-medium">Lihat Hasil →</span>
                </div>
            </div>
        </a>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</div>
