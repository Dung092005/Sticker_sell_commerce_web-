<?php
session_start();
require_once __DIR__ . '/../../includes/functions.php';

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    if (basename($_SERVER['PHP_SELF']) !== 'login.php') {
        redirect(ADMIN_URL . '/login.php');
    }
}

$flash = getFlashMessage();
$currentPage = basename($_SERVER['PHP_SELF'], '.php');
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? e($pageTitle) . ' - ' : '' ?>Admin - Tiji Shop</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Spline+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: { DEFAULT: '#FDF2B3', dark: '#F9E675', light: '#FEF9E0' },
                        accent: { DEFAULT: '#FDE2E4', dark: '#FAD2D4', light: '#FFF5F6' },
                        ui: { bg: '#FBFBFA', sidebar: '#FFFFFF', border: '#EBEBE8', text: '#2D2D2D', muted: '#71716F' }
                    },
                    fontFamily: { sans: ['Spline Sans', 'sans-serif'] },
                    borderRadius: { 'custom': '12px' }
                }
            }
        }
    </script>
    <style>
        .glass-morphism {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(0, 0, 0, 0.05);
        }
        .table-row-hover:hover {
            background: rgba(253, 226, 228, 0.3);
            transition: all 0.2s ease;
        }
    </style>
</head>
<body class="bg-ui-bg text-ui-text font-sans min-h-screen">
    <div class="flex h-screen overflow-hidden">
        <?php if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in']): ?>
        <!-- Sidebar -->
        <aside class="w-64 bg-ui-sidebar border-r border-ui-border hidden md:flex flex-col z-20">
            <div class="p-6">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-custom bg-brand flex items-center justify-center text-ui-text font-bold text-xl shadow-sm">T</div>
                    <span class="font-bold text-xl tracking-tight text-ui-text">Tiji</span>
                </div>
            </div>
            <nav class="flex-1 px-4 py-4 space-y-2">
                <a href="<?= ADMIN_URL ?>" class="flex items-center gap-3 px-4 py-3 rounded-custom <?= $currentPage === 'index' ? 'bg-brand text-ui-text font-semibold shadow-sm border border-brand-dark/20' : 'text-ui-muted hover:text-ui-text hover:bg-brand/10' ?> transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                    Dashboard
                </a>
                <a href="<?= ADMIN_URL ?>/categories.php" class="flex items-center gap-3 px-4 py-3 rounded-custom <?= $currentPage === 'categories' ? 'bg-brand text-ui-text font-semibold shadow-sm border border-brand-dark/20' : 'text-ui-muted hover:text-ui-text hover:bg-accent/20' ?> transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"></path></svg>
                    Danh mục
                </a>
                <a href="<?= ADMIN_URL ?>/products.php" class="flex items-center gap-3 px-4 py-3 rounded-custom <?= $currentPage === 'products' ? 'bg-brand text-ui-text font-semibold shadow-sm border border-brand-dark/20' : 'text-ui-muted hover:text-ui-text hover:bg-accent/20' ?> transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                    Sản phẩm
                </a>
                <a href="<?= SITE_URL ?>" target="_blank" class="flex items-center gap-3 px-4 py-3 rounded-custom text-ui-muted hover:text-ui-text hover:bg-accent/20 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                    Xem Website
                </a>
            </nav>
            <div class="p-6 border-t border-ui-border">
                <a href="<?= ADMIN_URL ?>/logout.php" class="flex items-center gap-3 text-ui-muted hover:text-red-500 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                    Đăng xuất
                </a>
            </div>
        </aside>
        <?php endif; ?>
        
        <!-- Main Content -->
        <main class="flex-1 overflow-y-auto bg-ui-bg">
            <?php if ($flash): ?>
            <div class="mx-8 mt-4 p-4 rounded-custom <?= $flash['type'] === 'success' ? 'bg-green-50 text-green-700 border border-green-200' : 'bg-red-50 text-red-700 border border-red-200' ?>">
                <?= e($flash['message']) ?>
            </div>
            <?php endif; ?>
