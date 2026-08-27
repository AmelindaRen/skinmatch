<!-- AHP Matrix Input -->
<div class="mb-6">
    <a href="<?= BASE_URL ?>/admin/ahp" class="text-sm text-purple-600 hover:underline">← Kembali ke Daftar Tujuan</a>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 sm:p-6 mb-6">
    <h3 class="text-base sm:text-lg font-semibold text-gray-800 mb-2">
        Matriks Perbandingan Berpasangan — <?= e($goal['nama_tujuan']) ?> (<?= e($goal['kode']) ?>)
    </h3>
    <p class="text-xs sm:text-sm text-gray-500 mb-4">
        Berikan nilai perbandingan kepentingan antar bahan aktif menggunakan Skala Saaty. 
        Hanya isi bagian <strong>segitiga atas</strong> (di atas diagonal). Sel lainnya otomatis dihitung.
    </p>
    
    <!-- Panduan Cara Membaca -->
    <div class="bg-blue-50 rounded-lg p-3 sm:p-4 mb-4">
        <h4 class="text-sm font-semibold text-blue-800 mb-2">📖 Cara Membaca Matriks</h4>
        <p class="text-xs text-blue-700 leading-relaxed">
            Baca dari <strong>BARIS ke KOLOM</strong>. Contoh: Baris "Niacinamide" vs Kolom "Vitamin C" = <strong>4</strong> 
            berarti <em>"Niacinamide <strong>4× lebih penting</strong> daripada Vitamin C"</em>.<br>
            Sebaliknya, jika Vitamin C yang lebih penting, pilih <strong>1/4</strong> 
            (artinya <em>"Niacinamide <strong>1/4× kurang penting</strong> daripada Vitamin C"</em>).
        </p>
    </div>

    <!-- Skala Saaty Reference -->
    <details class="bg-purple-50 rounded-lg mb-6">
        <summary class="px-3 sm:px-4 py-3 cursor-pointer text-sm font-semibold text-purple-800">
            📐 Skala Saaty <span class="text-xs font-normal text-purple-500">(klik untuk buka/tutup)</span>
        </summary>
        <div class="px-3 sm:px-4 pb-4">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-1 text-xs text-purple-700">
                <div class="space-y-1">
                    <p class="font-semibold text-purple-900 mb-1">Baris LEBIH penting dari Kolom:</p>
                    <span class="block"><strong>1</strong> = Sama penting</span>
                    <span class="block"><strong>2</strong> = Mendekati sedikit lebih penting</span>
                    <span class="block"><strong>3</strong> = Sedikit lebih penting</span>
                    <span class="block"><strong>4</strong> = Mendekati lebih penting</span>
                    <span class="block"><strong>5</strong> = Lebih penting</span>
                    <span class="block"><strong>6</strong> = Mendekati sangat penting</span>
                    <span class="block"><strong>7</strong> = Sangat penting</span>
                    <span class="block"><strong>8</strong> = Mendekati mutlak penting</span>
                    <span class="block"><strong>9</strong> = Mutlak lebih penting</span>
                </div>
                <div class="space-y-1 mt-3 sm:mt-0">
                    <p class="font-semibold text-purple-900 mb-1">Baris KURANG penting dari Kolom:</p>
                    <span class="block"><strong>1/2</strong> = Mendekati sedikit kurang penting</span>
                    <span class="block"><strong>1/3</strong> = Sedikit kurang penting</span>
                    <span class="block"><strong>1/4</strong> = Mendekati kurang penting</span>
                    <span class="block"><strong>1/5</strong> = Kurang penting</span>
                    <span class="block"><strong>1/6</strong> = Mendekati sangat kurang penting</span>
                    <span class="block"><strong>1/7</strong> = Sangat kurang penting</span>
                    <span class="block"><strong>1/8</strong> = Mendekati mutlak kurang penting</span>
                    <span class="block"><strong>1/9</strong> = Mutlak kurang penting</span>
                </div>
            </div>
        </div>
    </details>

    <form method="POST" action="<?= BASE_URL ?>/admin/ahp/calculate/<?= $goal['id'] ?>">
        <div class="overflow-x-auto -mx-4 sm:mx-0">
            <div class="min-w-[500px] px-4 sm:px-0">
            <table class="w-full border-collapse">
                <thead>
                    <tr>
                        <th class="border border-gray-200 bg-gray-50 px-2 sm:px-3 py-2 text-xs font-semibold text-gray-600 text-left">
                            Baris ↓ vs Kolom →
                        </th>
                        <?php foreach ($kriteria as $k): ?>
                        <th class="border border-gray-200 bg-gray-50 px-2 sm:px-3 py-2 text-xs font-semibold text-gray-600 text-center min-w-[90px] sm:min-w-[110px]">
                            <?= e($k['nama_populer']) ?>
                        </th>
                        <?php endforeach; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    // Daftar nilai Saaty yang valid (termasuk reciprocal)
                    $saatyOptions = [
                        '9'      => '9',
                        '8'      => '8',
                        '7'      => '7',
                        '6'      => '6',
                        '5'      => '5',
                        '4'      => '4',
                        '3'      => '3',
                        '2'      => '2',
                        '1'      => '1',
                        '1/2'    => '1/2',
                        '1/3'    => '1/3',
                        '1/4'    => '1/4',
                        '1/5'    => '1/5',
                        '1/6'    => '1/6',
                        '1/7'    => '1/7',
                        '1/8'    => '1/8',
                        '1/9'    => '1/9',
                    ];
                    ?>
                    <?php foreach ($kriteria as $i => $row): ?>
                    <tr>
                        <td class="border border-gray-200 bg-gray-50 px-2 sm:px-3 py-2 text-xs sm:text-sm font-medium text-gray-700 whitespace-nowrap">
                            <?= e($row['nama_populer']) ?>
                        </td>
                        <?php foreach ($kriteria as $j => $col): ?>
                        <td class="border border-gray-200 px-1 sm:px-2 py-2 text-center">
                            <?php if ($i === $j): ?>
                                <!-- Diagonal = 1 -->
                                <span class="text-xs sm:text-sm font-bold text-purple-600 bg-purple-50 rounded px-2 sm:px-3 py-1 inline-block">1</span>
                            <?php elseif ($i < $j): ?>
                                <!-- Segitiga atas — input dropdown -->
                                <?php 
                                    $key = $row['id'] . '_' . $col['id'];
                                    $existVal = $existingValues[$key] ?? '';
                                ?>
                                <select name="compare_<?= $row['id'] ?>_<?= $col['id'] ?>" required
                                        class="w-full text-center text-xs sm:text-sm border border-gray-300 rounded-lg py-1 sm:py-1.5 focus:ring-2 focus:ring-purple-500 focus:border-transparent outline-none bg-white"
                                        onchange="updateReciprocal('<?= $row['id'] ?>', '<?= $col['id'] ?>', this.value)">
                                    <option value="">—</option>
                                    <?php foreach ($saatyOptions as $val => $label): 
                                        // Cek apakah nilai existing cocok
                                        $selected = '';
                                        if ($existVal !== '') {
                                            $valFloat = strpos($val, '/') !== false ? floatval(explode('/', $val)[0]) / floatval(explode('/', $val)[1]) : floatval($val);
                                            if (abs(floatval($existVal) - $valFloat) < 0.01) {
                                                $selected = 'selected';
                                            }
                                        }
                                    ?>
                                    <option value="<?= $val ?>" <?= $selected ?>><?= $label ?></option>
                                    <?php endforeach; ?>
                                </select>
                            <?php else: ?>
                                <!-- Segitiga bawah — auto (1/nilai) -->
                                <?php 
                                    $key = $col['id'] . '_' . $row['id'];
                                    $upperVal = $existingValues[$key] ?? '';
                                    $reciprocal = $upperVal ? number_format(1 / $upperVal, 4) : '-';
                                ?>
                                <span class="text-xs sm:text-sm text-gray-400 font-mono" id="recip_<?= $col['id'] ?>_<?= $row['id'] ?>">
                                    <?= $reciprocal ?>
                                </span>
                            <?php endif; ?>
                        </td>
                        <?php endforeach; ?>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            </div>
        </div>

        <div class="mt-6">
            <button type="submit"
                    class="bg-purple-600 text-white px-6 py-2.5 rounded-lg hover:bg-purple-700 transition text-sm font-medium w-full sm:w-auto">
                Hitung Bobot AHP
            </button>
        </div>
    </form>
</div>

<!-- Hasil Bobot (jika sudah dihitung) -->
<?php if (!empty($existingWeights)): ?>
<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 sm:p-6">
    <h3 class="text-base sm:text-lg font-semibold text-gray-800 mb-4">Hasil Pembobotan AHP</h3>
    
    <!-- Status Konsistensi -->
    <?php if ($existingMatrix['is_consistent']): ?>
    <div class="bg-green-50 border border-green-200 text-green-700 px-3 sm:px-4 py-3 rounded-lg text-xs sm:text-sm mb-4">
        ✅ Matriks <strong>KONSISTEN</strong> — CR = <?= number_format($existingMatrix['consistency_ratio'], 4) ?> (< 0.1)
    </div>
    <?php else: ?>
    <div class="bg-red-50 border border-red-200 text-red-700 px-3 sm:px-4 py-3 rounded-lg text-xs sm:text-sm mb-4">
        ❌ Matriks <strong>TIDAK KONSISTEN</strong> — CR = <?= number_format($existingMatrix['consistency_ratio'], 4) ?> (harus < 0.1). Periksa kembali nilai perbandingan.
    </div>
    <?php endif; ?>

    <!-- Tabel Bobot -->
    <div class="overflow-x-auto -mx-4 sm:mx-0">
        <div class="min-w-[300px] px-4 sm:px-0">
        <table class="w-full max-w-md">
            <thead>
                <tr class="border-b border-gray-200">
                    <th class="text-left py-2 text-xs font-semibold text-gray-500 uppercase">Bahan Aktif</th>
                    <th class="text-right py-2 text-xs font-semibold text-gray-500 uppercase">Bobot (W)</th>
                    <th class="text-right py-2 text-xs font-semibold text-gray-500 uppercase">Persentase</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                <?php 
                $sortedWeights = [];
                foreach ($kriteria as $k) {
                    if (isset($existingWeights[$k['id']])) {
                        $sortedWeights[] = [
                            'nama' => $k['nama_populer'],
                            'bobot' => $existingWeights[$k['id']]
                        ];
                    }
                }
                usort($sortedWeights, fn($a, $b) => $b['bobot'] <=> $a['bobot']);
                ?>
                <?php foreach ($sortedWeights as $sw): ?>
                <tr>
                    <td class="py-2 text-xs sm:text-sm text-gray-800 font-medium"><?= e($sw['nama']) ?></td>
                    <td class="py-2 text-xs sm:text-sm text-right text-gray-600 font-mono"><?= number_format($sw['bobot'], 4) ?></td>
                    <td class="py-2 text-sm text-right">
                        <div class="flex items-center justify-end gap-2">
                            <div class="w-16 sm:w-20 bg-gray-100 rounded-full h-2">
                                <div class="bg-purple-500 h-2 rounded-full" style="width: <?= number_format($sw['bobot'] * 100, 1) ?>%"></div>
                            </div>
                            <span class="text-xs text-gray-500 w-12 text-right"><?= number_format($sw['bobot'] * 100, 1) ?>%</span>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        </div>
    </div>
</div>
<?php endif; ?>

<script>
// Update reciprocal saat dropdown berubah
function updateReciprocal(rowId, colId, value) {
    var recipEl = document.getElementById('recip_' + rowId + '_' + colId);
    if (recipEl && value) {
        let num = 1;
        if (value.includes('/')) {
            let parts = value.split('/');
            num = parseFloat(parts[0]) / parseFloat(parts[1]);
        } else {
            num = parseFloat(value);
        }
        if (num > 0) {
            recipEl.textContent = (1 / num).toFixed(4);
        }
    }
}
</script>
