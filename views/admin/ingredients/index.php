<!-- Ingredient List -->
<div class="flex flex-col gap-4 mb-6">
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3">
        <form method="GET" class="flex flex-wrap items-center gap-2 w-full sm:w-auto">
            <input type="text" name="search" value="<?= e($search) ?>" placeholder="Cari bahan aktif..."
                   class="text-sm border border-gray-200 rounded-lg px-3 py-2 w-full sm:w-64">
            <div class="flex items-center gap-2">
                <button type="submit" class="text-sm bg-gray-100 px-3 py-2 rounded-lg hover:bg-gray-200 transition">Cari</button>
                <?php if ($search): ?>
                <a href="<?= BASE_URL ?>/admin/ingredients" class="text-sm text-red-500 hover:underline">Reset</a>
                <?php endif; ?>
            </div>
        </form>
        <a href="<?= BASE_URL ?>/admin/ingredients/create" 
           class="bg-purple-600 text-white px-4 py-2 rounded-lg hover:bg-purple-700 transition text-sm font-medium flex items-center gap-2 w-full sm:w-auto justify-center sm:justify-start shrink-0">
            <span>+</span> Tambah Bahan Aktif
        </a>
    </div>
    <p class="text-sm text-gray-500">Total: <?= $total ?> bahan aktif</p>
</div>

<!-- Mobile: Card View -->
<div class="block sm:hidden space-y-3">
    <?php if (empty($ingredients)): ?>
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-8 text-center text-sm text-gray-400">
        Belum ada data.
    </div>
    <?php else: ?>
    <?php foreach ($ingredients as $i => $ing): ?>
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
        <div class="flex items-start justify-between gap-2 mb-2">
            <div class="min-w-0">
                <p class="text-sm font-medium text-gray-800"><?= e($ing['nama_populer']) ?></p>
                <p class="text-xs text-gray-500 mt-0.5"><?= e($ing['fungsi_umum']) ?></p>
            </div>
            <span class="text-xs bg-green-50 text-green-700 px-2 py-1 rounded-md font-medium shrink-0">
                <?= $ing['total_produk'] ?> produk
            </span>
        </div>
        <div class="flex flex-wrap gap-1 mb-3">
            <?php foreach ($ing['inci_names'] as $inci): ?>
            <span class="inline-block bg-gray-100 px-2 py-0.5 rounded text-xs"><?= e($inci) ?></span>
            <?php endforeach; ?>
        </div>
        <div class="flex items-center gap-2">
            <a href="<?= BASE_URL ?>/admin/ingredients/edit/<?= $ing['id'] ?>"
               class="text-sm px-3 py-1.5 border border-gray-200 rounded-lg hover:bg-gray-50 transition text-gray-600 flex-1 text-center">
                Edit
            </a>
            <form id="delete-ing-m-<?= $ing['id'] ?>" method="POST" 
                  action="<?= BASE_URL ?>/admin/ingredients/delete/<?= $ing['id'] ?>" class="flex-1">
                <button type="button" 
                        onclick="confirmDelete('delete-ing-m-<?= $ing['id'] ?>', '<?= e($ing['nama_populer']) ?>')"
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
                    <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase w-12">No</th>
                    <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Nama Populer</th>
                    <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Nama INCI</th>
                    <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Fungsi</th>
                    <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Produk</th>
                    <th class="text-right px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                <?php if (empty($ingredients)): ?>
                <tr>
                    <td colspan="6" class="px-6 py-8 text-center text-sm text-gray-400">Belum ada data.</td>
                </tr>
                <?php else: ?>
                <?php foreach ($ingredients as $i => $ing): ?>
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4 text-sm text-gray-500"><?= $offset + $i + 1 ?></td>
                    <td class="px-6 py-4 text-sm font-medium text-gray-800"><?= e($ing['nama_populer']) ?></td>
                    <td class="px-6 py-4 text-xs text-gray-500 max-w-xs">
                        <?php foreach ($ing['inci_names'] as $inci): ?>
                        <span class="inline-block bg-gray-100 px-2 py-0.5 rounded text-xs mb-1"><?= e($inci) ?></span>
                        <?php endforeach; ?>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-500"><?= e($ing['fungsi_umum']) ?></td>
                    <td class="px-6 py-4">
                        <span class="text-xs bg-green-50 text-green-700 px-2 py-1 rounded-md font-medium">
                            <?= $ing['total_produk'] ?> produk
                        </span>
                    </td>
                    <td class="px-6 py-4 text-right">
                        <div class="flex items-center justify-end gap-2">
                            <a href="<?= BASE_URL ?>/admin/ingredients/edit/<?= $ing['id'] ?>"
                               class="text-sm px-3 py-1.5 border border-gray-200 rounded-lg hover:bg-gray-50 transition text-gray-600">
                                Edit
                            </a>
                            <form id="delete-ing-<?= $ing['id'] ?>" method="POST" 
                                  action="<?= BASE_URL ?>/admin/ingredients/delete/<?= $ing['id'] ?>" class="inline">
                                <button type="button" 
                                        onclick="confirmDelete('delete-ing-<?= $ing['id'] ?>', '<?= e($ing['nama_populer']) ?>')"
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
    <a href="?page=<?= $page - 1 ?>&search=<?= e($search) ?>" class="px-3 py-2 text-sm border rounded-lg hover:bg-gray-50 transition">&laquo;</a>
    <?php endif; ?>
    <?php for ($p = 1; $p <= $totalPages; $p++): ?>
    <a href="?page=<?= $p ?>&search=<?= e($search) ?>"
       class="px-3 py-2 text-sm border rounded-lg transition <?= $p === $page ? 'bg-purple-600 text-white border-purple-600' : 'hover:bg-gray-50' ?>">
        <?= $p ?>
    </a>
    <?php endfor; ?>
    <?php if ($page < $totalPages): ?>
    <a href="?page=<?= $page + 1 ?>&search=<?= e($search) ?>" class="px-3 py-2 text-sm border rounded-lg hover:bg-gray-50 transition">&raquo;</a>
    <?php endif; ?>
</div>
<?php endif; ?>
