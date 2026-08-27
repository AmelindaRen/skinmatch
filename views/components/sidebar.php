<!-- Admin Sidebar -->
<!-- Mobile Overlay -->
<div id="sidebarOverlay" class="fixed inset-0 bg-black/50 z-40 hidden lg:hidden" onclick="toggleSidebar()"></div>

<aside id="adminSidebar" class="fixed lg:static inset-y-0 left-0 z-50 w-64 bg-sidebar-bg min-h-screen flex flex-col text-white transform -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out">
    <!-- Logo -->
    <div class="px-6 py-5 border-b border-white/10">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-primary-500 rounded-full flex items-center justify-center text-white font-bold text-sm">
                    SM
                </div>
                <div>
                    <span class="text-lg font-bold italic">Skin<span class="text-primary-300">Match</span></span>
                    <p class="text-xs text-gray-400">Admin Panel</p>
                </div>
            </div>
            <!-- Close button for mobile -->
            <button type="button" class="lg:hidden text-gray-400 hover:text-white transition p-1" onclick="toggleSidebar()">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
    </div>

    <!-- Navigation -->
    <nav class="flex-1 px-4 py-6 space-y-1 overflow-y-auto">
        <?php
        $menuItems = [
            ['path' => '/admin/dashboard', 'icon' => '📊', 'label' => 'Dashboard'],
            ['path' => '/admin/brands',    'icon' => '🏷️', 'label' => 'Kelola Brand'],
            ['path' => '/admin/products',  'icon' => '📦', 'label' => 'Kelola Produk'],
            ['path' => '/admin/ingredients','icon' => '🧪', 'label' => 'Kelola Bahan Aktif'],
            ['path' => '/admin/ahp',       'icon' => '⚙️', 'label' => 'Pengaturan AHP'],
            ['path' => '/admin/warnings',  'icon' => '⚠️', 'label' => 'Kontraindikasi'],
        ];
        
        foreach ($menuItems as $item):
            $active = isActive($item['path']);
            $activeClass = $active ? 'bg-sidebar-active text-white' : 'text-gray-300 hover:bg-sidebar-hover hover:text-white';
        ?>
        <a href="<?= BASE_URL . $item['path'] ?>" 
           class="flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-medium transition <?= $activeClass ?>"
           onclick="if(window.innerWidth < 1024) toggleSidebar()">
            <span class="text-lg"><?= $item['icon'] ?></span>
            <span><?= $item['label'] ?></span>
        </a>
        <?php endforeach; ?>
    </nav>

    <!-- Bottom -->
    <div class="px-4 py-4 border-t border-white/10">
        <a href="<?= BASE_URL ?>/" class="flex items-center gap-3 px-4 py-2 text-sm text-gray-400 hover:text-white transition">
            <span>🌐</span>
            <span>Lihat Website</span>
        </a>
    </div>
</aside>

<script>
function toggleSidebar() {
    const sidebar = document.getElementById('adminSidebar');
    const overlay = document.getElementById('sidebarOverlay');
    sidebar.classList.toggle('-translate-x-full');
    overlay.classList.toggle('hidden');
}
</script>
