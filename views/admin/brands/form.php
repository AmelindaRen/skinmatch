<!-- Brand Form (Create / Edit) -->
<div class="max-w-lg">
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <form method="POST" 
              action="<?= BASE_URL ?>/admin/brands/<?= $brand ? 'update/' . $brand['id'] : 'store' ?>">
            
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Brand</label>
                <input type="text" name="nama_brand" required
                       value="<?= e($brand['nama_brand'] ?? '') ?>"
                       class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-purple-500 focus:border-transparent outline-none transition"
                       placeholder="Contoh: Wardah">
            </div>

            <div class="flex items-center gap-3">
                <button type="submit"
                        class="bg-purple-600 text-white px-6 py-2.5 rounded-lg hover:bg-purple-700 transition text-sm font-medium">
                    <?= $brand ? 'Perbarui' : 'Simpan' ?>
                </button>
                <a href="<?= BASE_URL ?>/admin/brands" 
                   class="px-6 py-2.5 border border-gray-200 rounded-lg hover:bg-gray-50 transition text-sm text-gray-600">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
