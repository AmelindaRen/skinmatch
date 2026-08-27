<!-- Product List -->
<div class="flex flex-col gap-4 mb-6">
    <!-- Filter -->
    <form method="GET" class="flex flex-wrap items-center gap-2">
        <select name="brand" class="text-sm border border-gray-200 rounded-lg px-3 py-2 bg-white w-full sm:w-auto">
            <option value="">Semua Brand</option>
            <?php foreach ($brands as $b): ?>
            <option value="<?= $b['id'] ?>" <?= $brandFilter == $b['id'] ? 'selected' : '' ?>><?= e($b['nama_brand']) ?></option>
            <?php endforeach; ?>
        </select>
        <select name="category" class="text-sm border border-gray-200 rounded-lg px-3 py-2 bg-white w-full sm:w-auto">
            <option value="">Semua Jenis</option>
            <?php foreach ($categories as $c): ?>
            <option value="<?= $c['id'] ?>" <?= $categoryFilter == $c['id'] ? 'selected' : '' ?>><?= e($c['nama_kategori']) ?></option>
            <?php endforeach; ?>
        </select>
        <input type="text" name="search" value="<?= e($search) ?>" placeholder="Cari nama produk..."
               class="text-sm border border-gray-200 rounded-lg px-3 py-2 w-full sm:w-48">
        <div class="flex items-center gap-2">
            <button type="submit" class="text-sm bg-gray-100 px-3 py-2 rounded-lg hover:bg-gray-200 transition">Filter</button>
            <?php if ($brandFilter || $categoryFilter || $search): ?>
            <a href="<?= BASE_URL ?>/admin/products" class="text-sm text-red-500 hover:underline">Reset</a>
            <?php endif; ?>
        </div>
    </form>

    <div class="flex items-center justify-between">
        <p class="text-sm text-gray-500">Menampilkan <?= count($products) ?> dari <?= $total ?> produk</p>
        <a href="<?= BASE_URL ?>/admin/products/create" 
           class="bg-purple-600 text-white px-4 py-2 rounded-lg hover:bg-purple-700 transition text-sm font-medium flex items-center gap-2 whitespace-nowrap shrink-0">
            <span>+</span> Tambah Produk
        </a>
    </div>
</div>

<!-- Mobile: Card View -->
<div class="block sm:hidden space-y-3">
    <?php if (empty($products)): ?>
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-8 text-center text-sm text-gray-400">
        Belum ada data produk.
    </div>
    <?php else: ?>
    <?php foreach ($products as $i => $prod): ?>
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
        <div class="flex items-start justify-between gap-2 mb-2">
            <div class="min-w-0">
                <p class="text-sm font-medium text-gray-800 truncate"><?= e($prod['nama_produk']) ?></p>
                <p class="text-xs text-gray-500"><?= e($prod['nama_brand']) ?></p>
            </div>
            <span class="text-xs bg-blue-50 text-blue-700 px-2 py-1 rounded-md font-medium shrink-0">
                <?= e($prod['nama_kategori']) ?>
            </span>
        </div>
        <p class="text-xs text-gray-400 mb-3 truncate"><?= e(implode(', ', $prod['komposisi_preview'])) ?><?= $prod['jumlah_bahan'] > 5 ? ', ...' : '' ?> · <?= $prod['jumlah_bahan'] ?> bahan</p>
        <div class="flex items-center gap-2">
            <a href="<?= BASE_URL ?>/admin/products/edit/<?= $prod['id'] ?>"
               class="text-sm px-3 py-1.5 border border-gray-200 rounded-lg hover:bg-gray-50 transition text-gray-600 flex-1 text-center">
                Edit
            </a>
            <form id="delete-prod-m-<?= $prod['id'] ?>" method="POST" 
                  action="<?= BASE_URL ?>/admin/products/delete/<?= $prod['id'] ?>" class="flex-1">
                <button type="button" 
                        onclick="confirmDelete('delete-prod-m-<?= $prod['id'] ?>', '<?= e($prod['nama_produk']) ?>')"
                        class="text-sm px-3 py-1.5 border border-red-200 rounded-lg hover:bg-red-50 transition text-red-500 w-full">
                    Hapus
                </button>
            </form>
        </div>
    </div>
    <?php endforeach; ?>
    <?php endif; ?>
</div>

<!-- Desktop: Table View -->
<div class="hidden sm:block bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="bg-gray-50 border-b border-gray-100">
                    <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase w-12">ID</th>
                    <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Brand</th>
                    <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Nama Produk</th>
                    <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Jenis</th>
                    <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Komposisi</th>
                    <th class="text-right px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                <?php if (empty($products)): ?>
                <tr>
                    <td colspan="6" class="px-6 py-8 text-center text-sm text-gray-400">Belum ada data produk.</td>
                </tr>
                <?php else: ?>
                <?php foreach ($products as $i => $prod): ?>
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-4 py-4 text-xs font-mono text-gray-400">#<?= $prod['id'] ?></td>
                    <td class="px-4 py-4 text-sm font-medium text-gray-700"><?= e($prod['nama_brand']) ?></td>
                    <td class="px-4 py-4 text-sm text-gray-800 max-w-xs">
                        <p class="truncate"><?= e($prod['nama_produk']) ?></p>
                    </td>
                    <td class="px-6 py-4">
                        <span class="text-xs bg-blue-50 text-blue-700 px-2 py-1 rounded-md font-medium">
                            <?= e($prod['nama_kategori']) ?>
                        </span>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-500 max-w-xs">
                        <p class="truncate"><?= e(implode(', ', $prod['komposisi_preview'])) ?><?= $prod['jumlah_bahan'] > 5 ? ', ...' : '' ?></p>
                        <p class="text-xs text-gray-400 mt-0.5"><?= $prod['jumlah_bahan'] ?> bahan</p>
                    </td>
                    <td class="px-6 py-4 text-right">
                        <div class="flex items-center justify-end gap-2">
                            <a href="<?= BASE_URL ?>/admin/products/edit/<?= $prod['id'] ?>"
                               class="text-sm px-3 py-1.5 border border-gray-200 rounded-lg hover:bg-gray-50 transition text-gray-600">
                                Edit
                            </a>
                            <form id="delete-prod-<?= $prod['id'] ?>" method="POST" 
                                  action="<?= BASE_URL ?>/admin/products/delete/<?= $prod['id'] ?>" class="inline">
                                <button type="button" 
                                        onclick="confirmDelete('delete-prod-<?= $prod['id'] ?>', '<?= e($prod['nama_produk']) ?>')"
                                        class="text-sm px-3 py-1.5 border border-red-200 rounded-lg hover:bg-red-50 transition text-red-500">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Pagination -->
<?php if ($totalPages > 1): ?>
<div class="flex justify-center mt-6 gap-1 flex-wrap">
    <?php if ($page > 1): ?>
    <a href="?page=<?= $page - 1 ?>&brand=<?= e($brandFilter) ?>&category=<?= e($categoryFilter) ?>&search=<?= e($search) ?>" 
       class="px-3 py-2 text-sm border rounded-lg hover:bg-gray-50 transition">&laquo;</a>
    <?php endif; ?>
    <?php for ($p = 1; $p <= $totalPages; $p++): ?>
    <a href="?page=<?= $p ?>&brand=<?= e($brandFilter) ?>&category=<?= e($categoryFilter) ?>&search=<?= e($search) ?>"
       class="px-3 py-2 text-sm border rounded-lg transition <?= $p === $page ? 'bg-purple-600 text-white border-purple-600' : 'hover:bg-gray-50' ?>">
        <?= $p ?>
    </a>
    <?php endfor; ?>
    <?php if ($page < $totalPages): ?>
    <a href="?page=<?= $page + 1 ?>&brand=<?= e($brandFilter) ?>&category=<?= e($categoryFilter) ?>&search=<?= e($search) ?>" 
       class="px-3 py-2 text-sm border rounded-lg hover:bg-gray-50 transition">&raquo;</a>
    <?php endif; ?>
</div>
<?php endif; ?>
