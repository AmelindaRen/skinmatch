<!-- Daftar Kontraindikasi -->
<div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 mb-6">
    <p class="text-sm text-gray-500">Aturan peringatan bahan yang berpotensi tidak aman untuk jenis kulit tertentu.</p>
    <a href="<?= BASE_URL ?>/admin/warnings/create" 
       class="bg-purple-600 text-white px-4 py-2 rounded-lg hover:bg-purple-700 transition text-sm font-medium flex items-center gap-2 whitespace-nowrap shrink-0 w-full sm:w-auto justify-center sm:justify-start">
        <span>+</span> Tambah Kontraindikasi
    </a>
</div>

<?php if (empty($grouped)): ?>
<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-8 sm:p-12 text-center">
    <p class="text-gray-400">Belum ada data kontraindikasi.</p>
</div>
<?php else: ?>

<?php foreach ($grouped as $jenisKulit => $items): ?>
<div class="bg-white rounded-xl shadow-sm border border-gray-100 mb-4 sm:mb-6 overflow-hidden">
    <div class="bg-gray-50 px-4 sm:px-6 py-3 border-b border-gray-100">
        <h3 class="text-sm font-semibold text-gray-700">
            🧴 Kulit <?= e($jenisKulit) ?> 
            <span class="text-gray-400 font-normal">(<?= count($items) ?> aturan)</span>
        </h3>
    </div>
    
    <!-- Mobile: Card View -->
    <div class="block sm:hidden p-4 space-y-3">
        <?php foreach ($items as $w): ?>
        <div class="border border-gray-100 rounded-lg p-3">
            <div class="mb-2">
                <p class="text-sm font-medium text-gray-800"><?= e($w['nama_bahan_pemicu']) ?></p>
                <p class="text-xs text-gray-500 font-mono"><?= e($w['nama_inci_pemicu']) ?></p>
            </div>
            <p class="text-xs text-gray-600 mb-3"><?= e($w['keterangan']) ?></p>
            <div class="flex items-center gap-2">
                <a href="<?= BASE_URL ?>/admin/warnings/edit/<?= $w['id'] ?>"
                   class="text-sm px-3 py-1.5 border border-gray-200 rounded-lg hover:bg-gray-50 transition text-gray-600 flex-1 text-center">
                    Edit
                </a>
                <form id="delete-warn-m-<?= $w['id'] ?>" method="POST" 
                      action="<?= BASE_URL ?>/admin/warnings/delete/<?= $w['id'] ?>" class="flex-1">
                    <button type="button" 
                            onclick="confirmDelete('delete-warn-m-<?= $w['id'] ?>', '<?= e($w['nama_bahan_pemicu']) ?>')"
                            class="text-sm px-3 py-1.5 border border-red-200 rounded-lg hover:bg-red-50 transition text-red-500 w-full">
                        Hapus
                    </button>
                </form>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    
    <!-- Desktop: Table View -->
    <div class="hidden sm:block overflow-x-auto">
    <table class="w-full">
        <thead>
            <tr class="border-b border-gray-100">
                <th class="text-left px-4 sm:px-6 py-2 text-xs font-semibold text-gray-500 uppercase">Bahan Pemicu</th>
                <th class="text-left px-4 sm:px-6 py-2 text-xs font-semibold text-gray-500 uppercase">Nama INCI</th>
                <th class="text-left px-4 sm:px-6 py-2 text-xs font-semibold text-gray-500 uppercase">Keterangan</th>
                <th class="text-right px-4 sm:px-6 py-2 text-xs font-semibold text-gray-500 uppercase">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            <?php foreach ($items as $w): ?>
            <tr class="hover:bg-gray-50 transition">
                <td class="px-4 sm:px-6 py-3 text-sm font-medium text-gray-800 whitespace-nowrap"><?= e($w['nama_bahan_pemicu']) ?></td>
                <td class="px-4 sm:px-6 py-3 text-sm text-gray-500 font-mono text-xs"><?= e($w['nama_inci_pemicu']) ?></td>
                <td class="px-4 sm:px-6 py-3 text-sm text-gray-600 max-w-xs">
                    <p class="truncate"><?= e($w['keterangan']) ?></p>
                </td>
                <td class="px-4 sm:px-6 py-3 text-right">
                    <div class="flex items-center justify-end gap-2">
                        <a href="<?= BASE_URL ?>/admin/warnings/edit/<?= $w['id'] ?>"
                           class="text-sm px-3 py-1.5 border border-gray-200 rounded-lg hover:bg-gray-50 transition text-gray-600">
                            Edit
                        </a>
                        <form id="delete-warn-<?= $w['id'] ?>" method="POST" 
                              action="<?= BASE_URL ?>/admin/warnings/delete/<?= $w['id'] ?>" class="inline">
                            <button type="button" 
                                    onclick="confirmDelete('delete-warn-<?= $w['id'] ?>', '<?= e($w['nama_bahan_pemicu']) ?>')"
                                    class="text-sm px-3 py-1.5 border border-red-200 rounded-lg hover:bg-red-50 transition text-red-500">
                                Hapus
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    </div>
</div>
<?php endforeach; ?>

<?php endif; ?>
