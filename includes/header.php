<?php
require_once __DIR__ . '/functions.php';
$categories = getAllCategories();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? e($pageTitle) . ' - ' : '' ?>Tiji Shop</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Spline+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: '#FFB7CE',
                        accent: '#FFF9C4',
                        textmain: '#4A4A4A',
                        lightbg: '#FFFEF9',
                    },
                    borderRadius: {
                        'custom': '12px',
                    },
                    fontFamily: {
                        sans: ['Spline Sans', 'sans-serif'],
                    },
                }
            }
        }
    </script>
    <style>
        .glass-card {
            background: rgba(255, 255, 255, 0.4);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.5);
            box-shadow: 0 8px 32px 0 rgba(255, 183, 206, 0.15);
        }
        
        .liquid-blob {
            filter: blur(60px);
            opacity: 0.4;
            z-index: -1;
        }

        .hero-gradient {
            background: linear-gradient(135deg, #FFF9C4 0%, #FFB7CE 50%, #B2EBF2 100%);
            background-size: 200% 200%;
            animation: gradientShift 10s ease infinite;
        }

        @keyframes gradientShift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .sticker-hover:hover {
            transform: translateY(-8px) rotate(2deg);
            transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        }
    </style>
</head>
<body class="bg-lightbg text-textmain font-sans selection:bg-brand selection:text-white min-h-screen relative overflow-x-hidden">
    <!-- Background Blobs -->
    <div class="fixed top-[-10%] left-[-10%] w-[40vw] h-[40vw] rounded-full bg-accent liquid-blob"></div>
    <div class="fixed bottom-[-10%] right-[-10%] w-[50vw] h-[50vw] rounded-full bg-brand liquid-blob"></div>
    
    <!-- Header -->
    <header class="sticky top-0 z-50 px-6 py-4">
        <nav class="max-w-7xl mx-auto flex items-center justify-between glass-card p-4 rounded-custom">
            <a href="<?= SITE_URL ?>" class="flex items-center gap-2">
                <div class="w-8 h-8 rounded-full hero-gradient"></div>
                <span class="text-xl font-extrabold tracking-tight text-textmain">TI<span class="text-brand">JI</span></span>
            </a>
            <div class="hidden md:flex items-center gap-8 font-semibold text-gray-600">
                <a href="<?= SITE_URL ?>" class="hover:text-brand transition-colors">Trang chủ</a>
                <?php foreach (array_slice($categories, 0, 4) as $cat): ?>
                    <a href="<?= SITE_URL ?>/category.php?slug=<?= e($cat['slug']) ?>" class="hover:text-brand transition-colors"><?= e($cat['name']) ?></a>
                <?php endforeach; ?>
            </div>
            <div class="flex items-center gap-4">
                <a href="<?= FB_CONTACT_URL ?>" target="_blank" class="bg-brand text-white px-6 py-2 rounded-custom font-bold hover:scale-105 transition-transform active:scale-95 shadow-lg shadow-brand/20">
                    Liên hệ
                </a>
            </div>
        </nav>
    </header>
