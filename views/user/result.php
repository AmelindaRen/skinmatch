<!-- Hasil Perbandingan -->
<?php
// Siapkan data perhitungan untuk detail
$hasCalcData = isset($calcData) && isset($calcData['success']);
$kriteriaNames = $hasCalcData ? $calcData['kriteria_names'] : [];
$kriteriaIds = array_keys($kriteriaNames);
$products = $hasCalcData ? $calcData['products'] : [];
$productIds = array_column($details, 'produk_id');
?>

<div class="min-h-screen" style="background: linear-gradient(135deg, #e9d5ff 0%, #fce7f3 40%, #e9d5ff 70%, #fdf2f8 100%);">
    <div class="max-w-5xl mx-auto px-4 py-8 sm:py-12">
        
        <!-- Header -->
        <div class="text-center mb-8 sm:mb-10">
            <h1 class="text-2xl sm:text-3xl md:text-4xl font-bold text-gray-900 mb-3">Hasil Perbandingan</h1>
            <div class="flex flex-col sm:flex-row items-center justify-center gap-1 sm:gap-3 text-sm text-gray-500">
                <span>Tujuan: <strong class="text-gray-700"><?= e($riwayat['nama_tujuan']) ?></strong></span>
                <span class="hidden sm:inline text-gray-300">|</span>
                <span>Jenis: <strong class="text-gray-700"><?= e($riwayat['nama_kategori']) ?></strong></span>
                <?php if ($riwayat['nama_jenis']): ?>
                <span class="hidden sm:inline text-gray-300">|</span>
                <span>Kulit: <strong class="text-gray-700"><?= e($riwayat['nama_jenis']) ?></strong></span>
                <?php endif; ?>
            </div>
        </div>

        <!-- ============================================ -->
        <!-- RANKING CARDS                                -->
        <!-- ============================================ -->
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-<?= min(count($details), 3) ?> gap-4 sm:gap-5 mb-8 sm:mb-10">
            <?php foreach ($details as $i => $det): 
                $rank = $det['peringkat'];
                $viPercent = round($det['nilai_preferensi'] * 100, 1);
                
                if ($rank === 1) {
                    $cardClass = 'border-2 border-yellow-400 bg-gradient-to-b from-yellow-50 to-amber-50';
                    $barColor = 'bg-green-500';
                    $badgeClass = 'bg-green-100 text-green-700';
                } elseif ($rank === 2) {
                    $cardClass = 'border border-blue-200 bg-gradient-to-b from-blue-50 to-sky-50';
                    $barColor = 'bg-blue-500';
                    $badgeClass = 'bg-blue-100 text-blue-700';
                } else {
                    $cardClass = 'border border-gray-200 bg-white';
                    $barColor = 'bg-gray-400';
                    $badgeClass = 'bg-gray-100 text-gray-600';
                }
            ?>
            <div class="rounded-2xl p-4 sm:p-5 <?= $cardClass ?> shadow-sm hover:shadow-md transition <?= $rank === 1 ? 'sm:col-span-2 md:col-span-1' : '' ?>">
                <?php if ($rank === 1): ?>
                <div class="text-2xl mb-1">👑</div>
                <?php endif; ?>

                <span class="inline-block text-xs font-semibold px-2.5 py-1 rounded-full <?= $badgeClass ?> mb-3">
                    Peringkat <?= $rank ?>
                </span>

                <h3 class="font-bold text-gray-800 text-base sm:text-lg leading-snug mb-1"><?= e($det['nama_produk']) ?></h3>
                <p class="text-xs text-gray-400 mb-4"><?= e($det['nama_brand']) ?></p>

                <div class="flex items-center gap-2 sm:gap-3 mb-3">
                    <span class="text-xl sm:text-2xl font-bold text-gray-800"><?= number_format($det['nilai_preferensi'], 4) ?></span>
                    <div class="flex-1 min-w-0">
                        <div class="w-full bg-gray-200 rounded-full h-2.5">
                            <div class="<?= $barColor ?> h-2.5 rounded-full" style="width: <?= $viPercent ?>%"></div>
                        </div>
                    </div>
                    <span class="text-sm text-gray-500 font-medium shrink-0"><?= $viPercent ?>%</span>
                </div>

                <?php if (!empty($det['detected_ingredients'])): ?>
                <div class="flex flex-wrap gap-1 mb-3">
                    <?php foreach ($det['detected_ingredients'] as $ing): ?>
                    <span class="text-xs bg-purple-100 text-purple-700 px-2 py-0.5 rounded-full">
                        <?= e($ing['nama_populer']) ?> (#<?= $ing['posisi_urutan'] ?>)
                    </span>
                    <?php endforeach; ?>
                </div>
                <?php else: ?>
                <p class="text-xs text-gray-400 italic mb-3">Tidak ada bahan aktif relevan terdeteksi</p>
                <?php endif; ?>

                <?php if ($det['has_warning'] && $det['warning_message']): ?>
                <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-3 mt-2">
                    <p class="text-xs text-yellow-700">⚠️ <?= e($det['warning_message']) ?></p>
                </div>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Tombol Aksi -->
        <div class="flex flex-col sm:flex-row justify-center gap-3 sm:gap-4 mb-8 sm:mb-10">
            <a href="<?= BASE_URL ?>/" class="px-5 sm:px-6 py-3 bg-white border border-gray-200 rounded-xl text-gray-700 font-medium hover:bg-gray-50 transition shadow-sm text-center text-sm sm:text-base">
                Bandingkan Ulang
            </a>
            <a href="<?= BASE_URL ?>/history" class="px-5 sm:px-6 py-3 bg-purple-600 text-white rounded-xl font-medium hover:bg-purple-700 transition shadow-sm text-center text-sm sm:text-base">
                Lihat Riwayat
            </a>
            <button onclick="document.getElementById('detailSection').classList.toggle('hidden')"
                    class="px-5 sm:px-6 py-3 bg-white border border-purple-300 rounded-xl text-purple-700 font-medium hover:bg-purple-50 transition shadow-sm text-sm sm:text-base">
                📊 Detail Perhitungan
            </button>
        </div>

        <!-- ============================================ -->
        <!-- DETAIL PERHITUNGAN (Toggle)                  -->
        <!-- ============================================ -->
        <?php if ($hasCalcData): ?>
        <div id="detailSection" class="hidden space-y-4 sm:space-y-6">

            <div class="text-center mb-4">
                <h2 class="text-xl sm:text-2xl font-bold text-gray-900">Detail Perhitungan</h2>
                <p class="text-sm text-gray-500">Metode Hybrid AHP → SAW → TOPSIS</p>
            </div>

            <!-- ==================== -->
            <!-- LANGKAH 1: BOBOT AHP -->
            <!-- ==================== -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 sm:p-6">
                <h3 class="text-base sm:text-lg font-semibold text-gray-800 mb-1">Langkah 1: Bobot Kriteria (AHP)</h3>
                <p class="text-xs sm:text-sm text-gray-500 mb-4">Bobot W hasil Analytic Hierarchy Process — CR = <?= number_format($calcData['consistency_ratio'], 4) ?></p>
                
                <div class="overflow-x-auto -mx-4 sm:mx-0">
                    <div class="min-w-[300px] px-4 sm:px-0">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="bg-purple-50">
                                <th class="px-3 sm:px-4 py-2 text-left font-semibold text-purple-800">Kriteria (Bahan Aktif)</th>
                                <th class="px-3 sm:px-4 py-2 text-right font-semibold text-purple-800">Bobot (W)</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            <?php 
                            $sortedW = $calcData['ahp_weights'];
                            arsort($sortedW);
                            foreach ($sortedW as $kId => $w): ?>
                            <tr>
                                <td class="px-3 sm:px-4 py-2 text-gray-700 text-xs sm:text-sm"><?= e($kriteriaNames[$kId]) ?></td>
                                <td class="px-3 sm:px-4 py-2 text-right font-mono text-gray-600 text-xs sm:text-sm"><?= number_format($w, 4) ?></td>
                            </tr>
                            <?php endforeach; ?>
                            <tr class="bg-gray-50 font-semibold">
                                <td class="px-3 sm:px-4 py-2 text-xs sm:text-sm">Total</td>
                                <td class="px-3 sm:px-4 py-2 text-right font-mono text-xs sm:text-sm"><?= number_format(array_sum($calcData['ahp_weights']), 4) ?></td>
                            </tr>
                        </tbody>
                    </table>
                    </div>
                </div>
            </div>

            <!-- ============================ -->
            <!-- LANGKAH 2: MATRIKS KEPUTUSAN -->
            <!-- ============================ -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 sm:p-6">
                <h3 class="text-base sm:text-lg font-semibold text-gray-800 mb-1">Langkah 2: Matriks Keputusan</h3>
                <p class="text-xs sm:text-sm text-gray-500 mb-4">Posisi bahan aktif pada label produk & nilai inversi (x = 1/posisi, 0 jika tidak ada)</p>
                
                <div class="overflow-x-auto -mx-4 sm:mx-0">
                    <div class="min-w-[500px] px-4 sm:px-0">
                    <table class="w-full text-sm border-collapse">
                        <thead>
                            <tr class="bg-blue-50">
                                <th class="border border-gray-200 px-2 sm:px-3 py-2 text-left font-semibold text-blue-800 text-xs">Alternatif (Produk)</th>
                                <?php foreach ($kriteriaIds as $kId): ?>
                                <th class="border border-gray-200 px-2 sm:px-3 py-2 text-center font-semibold text-blue-800 text-xs">
                                    <?= e($kriteriaNames[$kId]) ?>
                                </th>
                                <?php endforeach; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($productIds as $pid): 
                                $prodName = $products[$pid]['nama_brand'] . ' — ' . $products[$pid]['nama_produk'];
                            ?>
                            <tr>
                                <td class="border border-gray-200 px-2 sm:px-3 py-2 text-gray-700 text-xs max-w-[150px] sm:max-w-[200px] truncate"><?= e($prodName) ?></td>
                                <?php foreach ($kriteriaIds as $kId): 
                                    $pos = $calcData['position_data'][$pid][$kId] ?? null;
                                    $inverted = $calcData['decision_matrix'][$pid][$kId] ?? 0;
                                ?>
                                <td class="border border-gray-200 px-2 sm:px-3 py-2 text-center font-mono text-xs <?= $pos !== null ? 'bg-green-50' : 'bg-red-50' ?>">
                                    <?php if ($pos !== null): ?>
                                        <span class="text-gray-400 text-[10px]">pos:<?= $pos ?></span><br>
                                        <span class="font-semibold"><?= number_format($inverted, 4) ?></span>
                                    <?php else: ?>
                                        <span class="text-red-400">0</span>
                                    <?php endif; ?>
                                </td>
                                <?php endforeach; ?>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    </div>
                </div>
            </div>

            <!-- ========================== -->
            <!-- LANGKAH 3: NORMALISASI SAW -->
            <!-- ========================== -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 sm:p-6">
                <h3 class="text-base sm:text-lg font-semibold text-gray-800 mb-1">Langkah 3: Normalisasi SAW</h3>
                <p class="text-xs sm:text-sm text-gray-500 mb-4">Normalisasi benefit: r<sub>ij</sub> = x<sub>ij</sub> / max(x<sub>j</sub>)</p>
                
                <div class="overflow-x-auto -mx-4 sm:mx-0">
                    <div class="min-w-[500px] px-4 sm:px-0">
                    <table class="w-full text-sm border-collapse">
                        <thead>
                            <tr class="bg-green-50">
                                <th class="border border-gray-200 px-2 sm:px-3 py-2 text-left font-semibold text-green-800 text-xs">Alternatif</th>
                                <?php foreach ($kriteriaIds as $kId): ?>
                                <th class="border border-gray-200 px-2 sm:px-3 py-2 text-center font-semibold text-green-800 text-xs"><?= e($kriteriaNames[$kId]) ?></th>
                                <?php endforeach; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($productIds as $pid): 
                                $prodName = $products[$pid]['nama_brand'] . ' — ' . $products[$pid]['nama_produk'];
                            ?>
                            <tr>
                                <td class="border border-gray-200 px-2 sm:px-3 py-2 text-gray-700 text-xs max-w-[150px] sm:max-w-[200px] truncate"><?= e($prodName) ?></td>
                                <?php foreach ($kriteriaIds as $kId): 
                                    $val = $calcData['normalized_matrix'][$pid][$kId] ?? 0;
                                ?>
                                <td class="border border-gray-200 px-2 sm:px-3 py-2 text-center font-mono text-xs <?= $val >= 1 ? 'bg-green-100 font-bold' : '' ?>">
                                    <?= number_format($val, 4) ?>
                                </td>
                                <?php endforeach; ?>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    </div>
                </div>
            </div>

            <!-- ================================= -->
            <!-- LANGKAH 4: MATRIKS TERBOBOT (Y)   -->
            <!-- ================================= -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 sm:p-6">
                <h3 class="text-base sm:text-lg font-semibold text-gray-800 mb-1">Langkah 4: Matriks Terbobot TOPSIS (Y)</h3>
                <p class="text-xs sm:text-sm text-gray-500 mb-4">y<sub>ij</sub> = w<sub>j</sub> × r<sub>ij</sub></p>
                
                <div class="overflow-x-auto -mx-4 sm:mx-0">
                    <div class="min-w-[500px] px-4 sm:px-0">
                    <table class="w-full text-sm border-collapse">
                        <thead>
                            <tr class="bg-indigo-50">
                                <th class="border border-gray-200 px-2 sm:px-3 py-2 text-left font-semibold text-indigo-800 text-xs">Alternatif</th>
                                <?php foreach ($kriteriaIds as $kId): ?>
                                <th class="border border-gray-200 px-2 sm:px-3 py-2 text-center font-semibold text-indigo-800 text-xs"><?= e($kriteriaNames[$kId]) ?></th>
                                <?php endforeach; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($productIds as $pid): 
                                $prodName = $products[$pid]['nama_brand'] . ' — ' . $products[$pid]['nama_produk'];
                            ?>
                            <tr>
                                <td class="border border-gray-200 px-2 sm:px-3 py-2 text-gray-700 text-xs max-w-[150px] sm:max-w-[200px] truncate"><?= e($prodName) ?></td>
                                <?php foreach ($kriteriaIds as $kId): 
                                    $val = $calcData['topsis']['weighted_matrix'][$pid][$kId] ?? 0;
                                ?>
                                <td class="border border-gray-200 px-2 sm:px-3 py-2 text-center font-mono text-xs">
                                    <?= number_format($val, 4) ?>
                                </td>
                                <?php endforeach; ?>
                            </tr>
                            <?php endforeach; ?>

                            <!-- Solusi Ideal -->
                            <tr class="bg-green-50 font-semibold">
                                <td class="border border-gray-200 px-2 sm:px-3 py-2 text-green-700 text-xs">A⁺ (Ideal Positif)</td>
                                <?php foreach ($kriteriaIds as $kId): ?>
                                <td class="border border-gray-200 px-2 sm:px-3 py-2 text-center font-mono text-xs text-green-700">
                                    <?= number_format($calcData['topsis']['ideal_positive'][$kId] ?? 0, 4) ?>
                                </td>
                                <?php endforeach; ?>
                            </tr>
                            <tr class="bg-red-50 font-semibold">
                                <td class="border border-gray-200 px-2 sm:px-3 py-2 text-red-700 text-xs">A⁻ (Ideal Negatif)</td>
                                <?php foreach ($kriteriaIds as $kId): ?>
                                <td class="border border-gray-200 px-2 sm:px-3 py-2 text-center font-mono text-xs text-red-700">
                                    <?= number_format($calcData['topsis']['ideal_negative'][$kId] ?? 0, 4) ?>
                                </td>
                                <?php endforeach; ?>
                            </tr>
                        </tbody>
                    </table>
                    </div>
                </div>
            </div>

            <!-- ======================================= -->
            <!-- LANGKAH 5: JARAK & NILAI PREFERENSI Vi  -->
            <!-- ======================================= -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 sm:p-6">
                <h3 class="text-base sm:text-lg font-semibold text-gray-800 mb-1">Langkah 5: Jarak Euclidean & Nilai Preferensi (Vi)</h3>
                <p class="text-xs sm:text-sm text-gray-500 mb-4">
                    D⁺ = √Σ(y<sub>ij</sub> - A⁺<sub>j</sub>)² &nbsp;|&nbsp; 
                    D⁻ = √Σ(y<sub>ij</sub> - A⁻<sub>j</sub>)² &nbsp;|&nbsp; 
                    Vi = D⁻ / (D⁻ + D⁺)
                </p>
                
                <div class="overflow-x-auto -mx-4 sm:mx-0">
                    <div class="min-w-[400px] px-4 sm:px-0">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="bg-orange-50">
                                <th class="px-3 sm:px-4 py-2 text-left font-semibold text-orange-800 text-xs sm:text-sm">Alternatif</th>
                                <th class="px-3 sm:px-4 py-2 text-center font-semibold text-orange-800 text-xs sm:text-sm">D⁺</th>
                                <th class="px-3 sm:px-4 py-2 text-center font-semibold text-orange-800 text-xs sm:text-sm">D⁻</th>
                                <th class="px-3 sm:px-4 py-2 text-center font-semibold text-orange-800 text-xs sm:text-sm">Vi</th>
                                <th class="px-3 sm:px-4 py-2 text-center font-semibold text-orange-800 text-xs sm:text-sm">Ranking</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            <?php foreach ($calcData['topsis']['ranking'] as $pid => $data): 
                                $prodName = $products[$pid]['nama_brand'] . ' — ' . $products[$pid]['nama_produk'];
                            ?>
                            <tr class="<?= $data['rank'] === 1 ? 'bg-yellow-50 font-semibold' : '' ?>">
                                <td class="px-3 sm:px-4 py-2 text-gray-700 text-xs"><?= e($prodName) ?></td>
                                <td class="px-3 sm:px-4 py-2 text-center font-mono text-xs"><?= number_format($data['d_plus'], 4) ?></td>
                                <td class="px-3 sm:px-4 py-2 text-center font-mono text-xs"><?= number_format($data['d_minus'], 4) ?></td>
                                <td class="px-3 sm:px-4 py-2 text-center font-mono text-xs font-bold text-purple-700"><?= number_format($data['vi'], 4) ?></td>
                                <td class="px-3 sm:px-4 py-2 text-center">
                                    <span class="inline-block px-2 py-1 rounded-full text-xs font-bold <?= $data['rank'] === 1 ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' ?>">
                                        <?= $data['rank'] ?>
                                    </span>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    </div>
                </div>
            </div>

            <!-- Kesimpulan -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 sm:p-6">
                <h3 class="text-base sm:text-lg font-semibold text-gray-800 mb-3">Kesimpulan</h3>
                <?php $best = reset($calcData['topsis']['ranking']); $bestPid = array_key_first($calcData['topsis']['ranking']); ?>
                <p class="text-xs sm:text-sm text-gray-600 leading-relaxed">
                    Berdasarkan perhitungan menggunakan metode <strong>Triple Hybrid AHP-SAW-TOPSIS</strong> 
                    dengan tujuan "<strong><?= e($riwayat['nama_tujuan']) ?></strong>", produk 
                    <strong class="text-purple-700"><?= e($products[$bestPid]['nama_brand'] . ' — ' . $products[$bestPid]['nama_produk']) ?></strong> 
                    mendapatkan nilai preferensi tertinggi yaitu <strong>Vi = <?= number_format($best['vi'], 4) ?></strong> 
                    dan menempati <strong>Peringkat 1</strong> sebagai produk yang paling direkomendasikan.
                </p>
            </div>

        </div>
        <?php endif; ?>

    </div>
</div>
