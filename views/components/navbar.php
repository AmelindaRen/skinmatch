<!-- Navbar User -->
<nav class="bg-white/80 backdrop-blur-md border-b border-gray-100 sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">
            <!-- Logo -->
            <a href="<?= BASE_URL ?>/" class="flex items-center gap-2">
                <span class="text-2xl font-bold text-gray-900 italic">Skin<span class="text-primary-600">Match</span></span>
            </a>

            <!-- Desktop Nav Links -->
            <div class="hidden sm:flex items-center gap-6">
                <a href="<?= BASE_URL ?>/" class="text-sm font-medium text-gray-600 hover:text-primary-600 transition">Home</a>
                
                <?php if (isLoggedIn()): ?>
                    <a href="<?= BASE_URL ?>/history" class="text-sm font-medium text-gray-600 hover:text-primary-600 transition">Riwayat</a>
                    <div class="flex items-center gap-3 pl-4 border-l border-gray-200">
                        <span class="text-sm text-gray-500"><?= e($_SESSION['user_nama'] ?? '') ?></span>
                        <a href="<?= BASE_URL ?>/auth/logout" 
                           class="text-sm bg-red-50 text-red-600 px-3 py-1.5 rounded-lg hover:bg-red-100 transition font-medium">
                            Logout
                        </a>
                    </div>
                <?php else: ?>
                    <a href="<?= BASE_URL ?>/auth/login" 
                       class="text-sm bg-primary-600 text-white px-4 py-2 rounded-lg hover:bg-primary-700 transition font-medium">
                        Login
                    </a>
                <?php endif; ?>
            </div>

            <!-- Mobile Hamburger Button -->
            <button type="button" id="mobileMenuBtn" 
                    class="sm:hidden inline-flex items-center justify-center p-2 rounded-lg text-gray-500 hover:text-gray-700 hover:bg-gray-100 transition"
                    onclick="document.getElementById('mobileMenu').classList.toggle('hidden')">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
        </div>

        <!-- Mobile Menu -->
        <div id="mobileMenu" class="hidden sm:hidden border-t border-gray-100 pb-4 pt-2 space-y-2">
            <a href="<?= BASE_URL ?>/" class="block px-3 py-2 text-sm font-medium text-gray-600 hover:text-primary-600 hover:bg-gray-50 rounded-lg transition">Home</a>
            
            <?php if (isLoggedIn()): ?>
                <a href="<?= BASE_URL ?>/history" class="block px-3 py-2 text-sm font-medium text-gray-600 hover:text-primary-600 hover:bg-gray-50 rounded-lg transition">Riwayat</a>
                <div class="border-t border-gray-100 pt-2 mt-2 px-3">
                    <p class="text-sm text-gray-500 mb-2"><?= e($_SESSION['user_nama'] ?? '') ?></p>
                    <a href="<?= BASE_URL ?>/auth/logout" 
                       class="block text-sm bg-red-50 text-red-600 px-3 py-2 rounded-lg hover:bg-red-100 transition font-medium text-center">
                        Logout
                    </a>
                </div>
            <?php else: ?>
                <a href="<?= BASE_URL ?>/auth/login" 
                   class="block text-sm bg-primary-600 text-white px-3 py-2 rounded-lg hover:bg-primary-700 transition font-medium text-center">
                    Login
                </a>
            <?php endif; ?>
        </div>
    </div>
</nav>
