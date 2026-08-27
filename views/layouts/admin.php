<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle ?? 'Admin') ?> — <?= APP_NAME ?> Admin</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        sidebar: {
                            bg: '#2d2553',
                            hover: '#3d3573',
                            active: '#6c5ce7',
                        },
                        primary: {
                            50: '#faf5ff',
                            100: '#f3e8ff',
                            200: '#e9d5ff',
                            300: '#d8b4fe',
                            400: '#c084fc',
                            500: '#a855f7',
                            600: '#9333ea',
                            700: '#7e22ce',
                            800: '#6b21a8',
                            900: '#581c87',
                        }
                    },
                    fontFamily: {
                        'sans': ['Inter', 'system-ui', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/custom.css">
</head>
<body class="font-sans antialiased bg-gray-100 min-h-screen">

    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <?php include __DIR__ . '/../components/sidebar.php'; ?>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col min-w-0">
            <!-- Top Bar -->
            <header class="bg-white shadow-sm border-b border-gray-200 px-4 sm:px-6 py-4 flex items-center justify-between gap-3">
                <!-- Mobile sidebar toggle + title -->
                <div class="flex items-center gap-3 min-w-0">
                    <button type="button" class="lg:hidden text-gray-500 hover:text-gray-700 transition p-1 shrink-0" onclick="toggleSidebar()">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                    <h1 class="text-lg sm:text-xl font-semibold text-gray-800 truncate"><?= e($pageTitle ?? 'Dashboard') ?></h1>
                </div>
                <div class="flex items-center gap-2 sm:gap-3 shrink-0">
                    <span class="text-sm text-gray-500 hidden sm:inline">Halo, <?= e($_SESSION['user_nama'] ?? 'Admin') ?></span>
                    <a href="<?= BASE_URL ?>/auth/logout" class="text-sm text-red-500 hover:text-red-700 font-medium">Logout</a>
                </div>
            </header>

            <!-- Flash Messages -->
            <div class="px-4 sm:px-6 pt-4">
                <?php if ($flash_success = getFlash('success')): ?>
                <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg flex items-center justify-between mb-4">
                    <span class="text-sm">✅ <?= e($flash_success) ?></span>
                    <button onclick="this.parentElement.remove()" class="text-green-500 hover:text-green-700 text-lg ml-2 shrink-0">&times;</button>
                </div>
                <?php endif; ?>
                <?php if ($flash_error = getFlash('error')): ?>
                <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg flex items-center justify-between mb-4">
                    <span class="text-sm">❌ <?= e($flash_error) ?></span>
                    <button onclick="this.parentElement.remove()" class="text-red-500 hover:text-red-700 text-lg ml-2 shrink-0">&times;</button>
                </div>
                <?php endif; ?>
            </div>

            <!-- Page Content -->
            <main class="flex-1 p-4 sm:p-6">
                <?= $content ?? '' ?>
            </main>
        </div>
    </div>

    <script src="<?= BASE_URL ?>/assets/js/app.js"></script>
</body>
</html>
