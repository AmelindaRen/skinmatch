<!-- Ingredient Form (Create / Edit) -->
<div class="max-w-lg">
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <form method="POST" 
              action="<?= BASE_URL ?>/admin/ingredients/<?= $ingredient ? 'update/' . $ingredient['id'] : 'store' ?>">
            
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Populer <span class="text-red-500">*</span></label>
                <input type="text" name="nama_populer" required
                       value="<?= e($ingredient['nama_populer'] ?? '') ?>"
                       class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-purple-500 focus:border-transparent outline-none transition"
                       placeholder="Contoh: Vitamin C">
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Fungsi Umum</label>
                <input type="text" name="fungsi_umum"
                       value="<?= e($ingredient['fungsi_umum'] ?? '') ?>"
                       class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-purple-500 focus:border-transparent outline-none transition"
                       placeholder="Contoh: Brightening, antioksidan">
            </div>

            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama INCI (International Nomenclature)</label>
                <p class="text-xs text-gray-400 mb-2">Tulis satu nama INCI per baris. Nama ini digunakan untuk mencocokkan bahan pada label produk.</p>
                <textarea name="inci_names" rows="4"
                          class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-purple-500 focus:border-transparent outline-none transition text-sm font-mono"
                          placeholder="Ascorbic Acid&#10;Sodium Ascorbyl Phosphate&#10;Ascorbyl Glucoside"><?php
                    if (!empty($inciNames)) {
                        echo e(implode("\n", $inciNames));
                    }
                ?></textarea>
            </div>

            <div class="flex items-center gap-3">
                <button type="submit"
                        class="bg-purple-600 text-white px-6 py-2.5 rounded-lg hover:bg-purple-700 transition text-sm font-medium">
                    <?= $ingredient ? 'Perbarui' : 'Simpan' ?>
                </button>
                <a href="<?= BASE_URL ?>/admin/ingredients" 
                   class="px-6 py-2.5 border border-gray-200 rounded-lg hover:bg-gray-50 transition text-sm text-gray-600">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
