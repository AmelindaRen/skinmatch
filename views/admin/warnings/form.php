<!-- Form Kontraindikasi (Create / Edit) -->
<div class="max-w-2xl">
    <div class="mb-4">
        <a href="<?= BASE_URL ?>/admin/warnings" class="text-sm text-purple-600 hover:underline">← Kembali</a>
    </div>

    <?php if ($warning): ?>
    <div class="bg-blue-50 border border-blue-200 text-blue-700 px-4 py-2 rounded-lg text-sm mb-4">
        📝 Mengedit Kontraindikasi <strong>ID #<?= $warning['id'] ?></strong>
    </div>
    <?php endif; ?>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <form method="POST" autocomplete="off"
              action="<?= BASE_URL ?>/admin/warnings/<?= $warning ? 'update/' . $warning['id'] : 'store' ?>">
            
            <!-- Jenis Kulit -->
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Jenis Kulit <span class="text-red-500">*</span></label>
                <select name="jenis_kulit_id" required
                        class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-purple-500 focus:border-transparent outline-none transition bg-white">
                    <option value="">— Pilih Jenis Kulit —</option>
                    <?php foreach ($jenisKulit as $jk): ?>
                    <option value="<?= $jk['id'] ?>" <?= ($warning['jenis_kulit_id'] ?? '') == $jk['id'] ? 'selected' : '' ?>>
                        <?= e($jk['nama_jenis']) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Nama Bahan Pemicu -->
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Bahan Pemicu <span class="text-red-500">*</span></label>
                <input type="text" name="nama_bahan_pemicu" required
                       value="<?= $warning ? e($warning['nama_bahan_pemicu']) : '' ?>"
                       class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-purple-500 focus:border-transparent outline-none transition"
                       placeholder="Contoh: Alcohol, SLS, Fragrance">
                <p class="text-xs text-gray-400 mt-1">Nama umum bahan yang digunakan untuk pencocokan.</p>
            </div>

            <!-- Nama INCI Pemicu -->
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama INCI</label>
                <input type="text" name="nama_inci_pemicu"
                       value="<?= $warning ? e($warning['nama_inci_pemicu']) : '' ?>"
                       class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-purple-500 focus:border-transparent outline-none transition"
                       placeholder="Contoh: Alcohol Denat, Sodium Lauryl Sulfate">
                <p class="text-xs text-gray-400 mt-1">Nama INCI di label produk. Jika kosong, akan menggunakan nama bahan pemicu.</p>
            </div>

            <!-- Keterangan -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-1">Keterangan <span class="text-red-500">*</span></label>
                <textarea name="keterangan" rows="3" required
                          class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-purple-500 focus:border-transparent outline-none transition text-sm"
                          placeholder="Jelaskan mengapa bahan ini tidak cocok untuk jenis kulit tersebut..."><?= $warning ? e($warning['keterangan']) : '' ?></textarea>
            </div>

            <div class="flex items-center gap-3">
                <button type="submit"
                        class="bg-purple-600 text-white px-6 py-2.5 rounded-lg hover:bg-purple-700 transition text-sm font-medium">
                    <?= $warning ? 'Perbarui' : 'Simpan' ?>
                </button>
                <a href="<?= BASE_URL ?>/admin/warnings" 
                   class="px-6 py-2.5 border border-gray-200 rounded-lg hover:bg-gray-50 transition text-sm text-gray-600">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
