<!-- Brand List -->
<div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 mb-6">
    <p class="text-sm text-gray-500">Total: <?= $total ?> brand</p>
    <a href="<?= BASE_URL ?>/admin/brands/create" 
       class="bg-purple-600 text-white px-4 py-2 rounded-lg hover:bg-purple-700 transition text-sm font-medium flex items-center gap-2 w-full sm:w-auto justify-center sm:justify-start">
        <span>+</span> Tambah Brand
    </a>
</div>

<!-- Mobile: Card View -->
<div class="block sm:hidden space-y-3">
    <?php if (empty($brands)): ?>
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-8 text-center text-sm text-gray-400">
        Belum ada data brand.
    </div>
    <?php else: ?>
    <?php foreach ($brands as $i => $brand): ?>
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
        <div class="flex items-center justify-between mb-3">
            <div>
                <p class="text-sm font-medium text-gray-800"><?= e($brand['nama_brand']) ?></p>
                <span class="text-xs bg-purple-50 text-purple-700 px-2 py-0.5 rounded-md font-medium"><?= $brand['total_produk'] ?> produk</span>
            </div>
        </div>
        <div class="flex items-center gap-2">
            <a href="<?= BASE_URL ?>/admin/brands/edit/<?= $brand['id'] ?>" 
               class="text-sm px-3 py-1.5 border border-gray-200 rounded-lg hover:bg-gray-50 transition text-gray-600 flex-1 text-center">
                Edit
            </a>
            <form id="delete-brand-m-<?= $brand['id'] ?>" method="POST" 
                  action="<?= BASE_URL ?>/admin/brands/delete/<?= $brand['id'] ?>" class="flex-1">
                <button type="button" 
                        onclick="confirmDelete('delete-brand-m-<?= $brand['id'] ?>', '<?= e($brand['nama_brand']) ?>')"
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
    <table class="w-full">
        <thead>
            <tr class="bg-gray-50 border-b border-gray-100">
                <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">No</th>
                <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Nama Brand</th>
                <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Jumlah Produk</th>
                <th class="text-right px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            <?php if (empty($brands)): ?>
            <tr>
                <td colspan="4" class="px-6 py-8 text-center text-sm text-gray-400">Belum ada data brand.</td>
            </tr>
            <?php else: ?>
            <?php foreach ($brands as $i => $brand): ?>
            <tr class="hover:bg-gray-50 transition">
                <td class="px-6 py-4 text-sm text-gray-600"><?= $offset + $i + 1 ?></td>
                <td class="px-6 py-4 text-sm font-medium text-gray-800"><?= e($brand['nama_brand']) ?></td>
                <td class="px-6 py-4 text-sm text-gray-600">
                    <span class="bg-purple-50 text-purple-700 px-2 py-1 rounded-md text-xs font-medium">
                        <?= $brand['total_produk'] ?> produk
                    </span>
                </td>
                <td class="px-6 py-4 text-right">
                    <div class="flex items-center justify-end gap-2">
                        <a href="<?= BASE_URL ?>/admin/brands/edit/<?= $brand['id'] ?>" 
                           class="text-sm px-3 py-1.5 border border-gray-200 rounded-lg hover:bg-gray-50 transition text-gray-600">
                            Edit
                        </a>
                        <form id="delete-brand-<?= $brand['id'] ?>" method="POST" 
                              action="<?= BASE_URL ?>/admin/brands/delete/<?= $brand['id'] ?>" class="inline">
                            <button type="button" 
                                    onclick="confirmDelete('delete-brand-<?= $brand['id'] ?>', '<?= e($brand['nama_brand']) ?>')"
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

<!-- Pagination -->
<?php if ($totalPages > 1): ?>
<div class="flex justify-center mt-6 gap-1 flex-wrap">
    <?php if ($page > 1): ?>
    <a href="?page=<?= $page - 1 ?>" class="px-3 py-2 text-sm border rounded-lg hover:bg-gray-50 transition">&laquo;</a>
    <?php endif; ?>
    
    <?php for ($p = 1; $p <= $totalPages; $p++): ?>
    <a href="?page=<?= $p ?>" 
       class="px-3 py-2 text-sm border rounded-lg transition <?= $p === $page ? 'bg-purple-600 text-white border-purple-600' : 'hover:bg-gray-50' ?>">
        <?= $p ?>
    </a>
    <?php endfor; ?>
    
    <?php if ($page < $totalPages): ?>
    <a href="?page=<?= $page + 1 ?>" class="px-3 py-2 text-sm border rounded-lg hover:bg-gray-50 transition">&raquo;</a>
    <?php endif; ?>
</div>
<?php endif; ?>
