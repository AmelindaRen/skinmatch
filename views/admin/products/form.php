<!-- Product Form (Create / Edit) -->
<div class="max-w-2xl">

    <!-- Debug info: tampilkan ID saat edit -->
    <?php if ($product): ?>
    <div class="bg-blue-50 border border-blue-200 text-blue-700 px-4 py-2 rounded-lg text-sm mb-4">
        📝 Mengedit Produk <strong>ID #<?= $product['id'] ?></strong> — <?= e($product['nama_produk']) ?>
    </div>
    <?php endif; ?>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <form method="POST" autocomplete="off"
              action="<?= BASE_URL ?>/admin/products/<?= $product ? 'update/' . $product['id'] : 'store' ?>"
              id="productForm">
            
            <!-- Hidden: form mode untuk debugging -->
            <input type="hidden" name="_form_mode" value="<?= $product ? 'edit_' . $product['id'] : 'create' ?>">

            <!-- Brand -->
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Brand <span class="text-red-500">*</span></label>
                <select name="brand_id" required autocomplete="off" id="input_brand"
                        class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-purple-500 focus:border-transparent outline-none transition bg-white">
                    <option value="">— Pilih Brand —</option>
                    <?php foreach ($brands as $b): ?>
                    <option value="<?= $b['id'] ?>" <?= ($product['brand_id'] ?? '') == $b['id'] ? 'selected' : '' ?>>
                        <?= e($b['nama_brand']) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Kategori Produk -->
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Jenis Produk <span class="text-red-500">*</span></label>
                <select name="kategori_produk_id" required autocomplete="off" id="input_category"
                        class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-purple-500 focus:border-transparent outline-none transition bg-white">
                    <option value="">— Pilih Jenis —</option>
                    <?php foreach ($categories as $c): ?>
                    <option value="<?= $c['id'] ?>" <?= ($product['kategori_produk_id'] ?? '') == $c['id'] ? 'selected' : '' ?>>
                        <?= e($c['nama_kategori']) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Nama Produk -->
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Produk <span class="text-red-500">*</span></label>
                <input type="text" name="nama_produk" required autocomplete="off" id="input_nama"
                       value="<?= $product ? e($product['nama_produk']) : '' ?>"
                       class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-purple-500 focus:border-transparent outline-none transition"
                       placeholder="Contoh: Wardah C-defense Radiant Creamy Wash">
            </div>

            <!-- Ingredients (Paste) -->
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Daftar Komposisi (Ingredients List)
                </label>
                <p class="text-xs text-gray-400 mb-2">
                    Paste seluruh ingredients dari label produk, pisahkan dengan koma.
                </p>
                <textarea name="ingredients_text" rows="6" autocomplete="off" id="input_ingredients"
                          class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-purple-500 focus:border-transparent outline-none transition text-sm font-mono"
                          placeholder="Aqua, Glycerin, Niacinamide, Sodium Hyaluronate, ..."><?= ($product && !empty($komposisi)) ? e(implode(', ', array_column($komposisi, 'nama_bahan_label'))) : '' ?></textarea>
            </div>

            <!-- Preview bahan terdeteksi (hanya saat edit) -->
            <?php if ($product && !empty($komposisi)): ?>
            <div class="mb-6 bg-purple-50 rounded-xl p-4">
                <h4 class="text-sm font-semibold text-purple-800 mb-2">
                    🧪 Bahan Aktif Terdeteksi (<?= count(array_filter($komposisi, fn($k) => $k['bahan_aktif_id'])) ?> dari <?= count($komposisi) ?> bahan)
                </h4>
                <div class="flex flex-wrap gap-2">
                    <?php foreach ($komposisi as $k): ?>
                        <?php if ($k['bahan_aktif_id']): ?>
                        <span class="text-xs bg-purple-200 text-purple-800 px-2 py-1 rounded-full font-medium">
                            <?= e($k['nama_populer']) ?> <span class="text-purple-500">(#<?= $k['posisi_urutan'] ?>)</span>
                        </span>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>

            <div class="flex items-center gap-3">
                <button type="submit"
                        class="bg-purple-600 text-white px-6 py-2.5 rounded-lg hover:bg-purple-700 transition text-sm font-medium">
                    <?= $product ? 'Perbarui Produk (ID #' . $product['id'] . ')' : 'Simpan Produk Baru' ?>
                </button>
                <a href="<?= BASE_URL ?>/admin/products" 
                   class="px-6 py-2.5 border border-gray-200 rounded-lg hover:bg-gray-50 transition text-sm text-gray-600">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
