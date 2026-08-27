<?php
/**
 * User Home — Form perbandingan produk
 * Mendukung multi jenis kulit dan multi tujuan
 */
$db = getDB();
$pageTitle = 'Temukan Skincare Terbaik';

$goals = $db->query("SELECT * FROM kategori_tujuan ORDER BY id")->fetchAll();
$categories = $db->query("SELECT * FROM kategori_produk ORDER BY id")->fetchAll();
$jenisKulit = $db->query("SELECT * FROM jenis_kulit ORDER BY id")->fetchAll();

// Cek jenis kulit user dari profil
$userSkinTypeIds = [];
if (isLoggedIn()) {
    $u = $db->prepare("SELECT jenis_kulit_id FROM users WHERE id = ?");
    $u->execute([$_SESSION['user_id']]);
    $userSkinType = $u->fetchColumn();
    if ($userSkinType) {
        $userSkinTypeIds[] = intval($userSkinType);
    }
}

ob_start();
?>

<!-- Hero Section -->
<div class="min-h-screen" style="background: linear-gradient(135deg, #e9d5ff 0%, #fce7f3 40%, #e9d5ff 70%, #fdf2f8 100%);">
    <div class="max-w-3xl mx-auto px-4 py-12">
        
        <!-- Title -->
        <div class="text-center mb-10">
            <h1 class="text-3xl md:text-4xl font-bold text-gray-900 mb-3">
                Temukan Skincare Terbaik Untukmu
            </h1>
            <p class="text-gray-600 max-w-xl mx-auto">
                Bandingkan produk berdasarkan komposisi bahan aktif menggunakan metode ilmiah AHP, SAW & TOPSIS.
            </p>
        </div>

        <!-- Form Card -->
        <div class="bg-white/90 backdrop-blur-xl rounded-2xl shadow-xl p-6 md:p-8 border border-white/50">
            <form method="POST" action="<?= BASE_URL ?>/recommend/process" id="compareForm">

                <!-- Jenis Kulit (Checkbox Multi) -->
                <div class="mb-5">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Jenis Kulit Anda</label>
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-2">
                        <?php foreach ($jenisKulit as $jk): ?>
                        <label class="flex items-center gap-2 px-3 py-2.5 rounded-xl border border-gray-200 hover:border-purple-300 hover:bg-purple-50/50 cursor-pointer transition has-[:checked]:border-purple-500 has-[:checked]:bg-purple-50">
                            <input type="checkbox" name="skin_type_ids[]" value="<?= $jk['id'] ?>"
                                   class="w-4 h-4 text-purple-600 rounded border-gray-300 focus:ring-purple-500"
                                   <?= in_array($jk['id'], $userSkinTypeIds) ? 'checked' : '' ?>>
                            <span class="text-sm text-gray-700"><?= e($jk['nama_jenis']) ?></span>
                        </label>
                        <?php endforeach; ?>
                    </div>
                    <p class="text-xs text-gray-400 mt-1">Opsional. Boleh pilih lebih dari satu untuk mendeteksi bahan yang tidak cocok.</p>
                </div>

                <!-- Tujuan Perawatan (Checkbox Multi) -->
                <div class="mb-5">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Tujuan Perawatan <span class="text-red-500">*</span></label>
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-2">
                        <?php foreach ($goals as $g): ?>
                        <label class="flex items-center gap-2 px-3 py-2.5 rounded-xl border border-gray-200 hover:border-purple-300 hover:bg-purple-50/50 cursor-pointer transition has-[:checked]:border-purple-500 has-[:checked]:bg-purple-50">
                            <input type="checkbox" name="goal_ids[]" value="<?= $g['id'] ?>"
                                   class="w-4 h-4 text-purple-600 rounded border-gray-300 focus:ring-purple-500 goal-checkbox">
                            <span class="text-sm text-gray-700"><?= e($g['nama_tujuan']) ?></span>
                        </label>
                        <?php endforeach; ?>
                    </div>
                    <p class="text-xs text-gray-400 mt-1">Pilih minimal 1. Boleh pilih lebih dari satu untuk melihat ranking per tujuan.</p>
                </div>



                <!-- Jenis Produk -->
                <div class="mb-5">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Jenis Produk <span class="text-red-500">*</span></label>
                    <select name="category_id" id="categorySelect" required
                            class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-purple-500 focus:border-transparent outline-none transition bg-white"
                            onchange="loadProducts()">
                        <option value="">— Pilih Jenis Produk —</option>
                        <?php foreach ($categories as $c): ?>
                        <option value="<?= $c['id'] ?>"><?= e($c['nama_kategori']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Produk 1-5 -->
                <div class="mb-6">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Pilih Produk yang Akan Dibandingkan</label>
                    <p class="text-xs text-gray-400 mb-3">Produk 1 & 2 wajib diisi. Produk 3-5 opsional.</p>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3" id="productSelectors">
                        <?php for ($i = 1; $i <= 5; $i++): ?>
                        <div>
                            <label class="text-xs text-gray-500 mb-1 block">
                                Produk <?= $i ?> <?= $i <= 2 ? '<span class="text-red-500">*</span>' : '<span class="text-gray-400">(opsional)</span>' ?>
                            </label>
                            <select name="product_<?= $i ?>" id="product_<?= $i ?>" <?= $i <= 2 ? 'required' : '' ?>
                                    class="w-full px-3 py-2.5 rounded-lg border border-gray-200 focus:ring-2 focus:ring-purple-500 focus:border-transparent outline-none transition bg-white text-sm"
                                    onchange="updateProductOptions()">
                                <option value="">— Pilih Produk —</option>
                            </select>
                        </div>
                        <?php endfor; ?>
                    </div>
                </div>

                <!-- Submit -->
                <button type="submit" id="submitBtn"
                        class="w-full py-3.5 bg-gradient-to-r from-purple-500 to-pink-500 text-white rounded-xl font-semibold text-lg hover:from-purple-600 hover:to-pink-600 transition shadow-lg shadow-purple-200/50 disabled:opacity-50 disabled:cursor-not-allowed">
                    Bandingkan Sekarang
                </button>
            </form>
        </div>
    </div>
</div>

<script>
const BASE = '<?= BASE_URL ?>';
let allProducts = [];

// Load produk berdasarkan kategori yang dipilih
function loadProducts() {
    const catId = document.getElementById('categorySelect').value;
    if (!catId) return;

    fetch(BASE + '/api/products?category_id=' + catId)
        .then(r => r.json())
        .then(data => {
            allProducts = data;
            // Reset semua dropdown produk
            for (let i = 1; i <= 5; i++) {
                const sel = document.getElementById('product_' + i);
                sel.innerHTML = '<option value="">— Pilih Produk —</option>';
                data.forEach(p => {
                    sel.innerHTML += '<option value="' + p.id + '">' + p.nama_brand + ' — ' + p.nama_produk + '</option>';
                });
            }
        })
        .catch(err => console.error('Gagal memuat produk:', err));
}

// Tandai produk yang sudah dipilih agar tidak bisa dipilih lagi
function updateProductOptions() {
    const selected = [];
    for (let i = 1; i <= 5; i++) {
        const val = document.getElementById('product_' + i).value;
        if (val) selected.push(val);
    }

    for (let i = 1; i <= 5; i++) {
        const sel = document.getElementById('product_' + i);
        const currentVal = sel.value;
        Array.from(sel.options).forEach(opt => {
            if (opt.value && opt.value !== currentVal) {
                opt.disabled = selected.includes(opt.value);
            }
        });
    }
}

// Validasi: minimal 1 tujuan harus dipilih
document.getElementById('compareForm').addEventListener('submit', function(e) {
    const goals = document.querySelectorAll('.goal-checkbox:checked');
    if (goals.length === 0) {
        e.preventDefault();
        alert('Pilih minimal 1 tujuan perawatan.');
    }
});
</script>

<?php
$content = ob_get_clean();
include __DIR__ . '/../layouts/main.php';
?>
