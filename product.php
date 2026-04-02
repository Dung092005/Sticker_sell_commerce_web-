<?php
require_once 'includes/functions.php';

$slug = $_GET['slug'] ?? '';
$product = getProductBySlug($slug);

if (!$product) {
    header('HTTP/1.0 404 Not Found');
    $pageTitle = 'Không tìm thấy';
    require_once 'includes/header.php';
    echo '<div class="max-w-7xl mx-auto px-6 py-20 text-center"><p class="text-gray-400 text-lg">Sản phẩm không tồn tại.</p></div>';
    require_once 'includes/footer.php';
    exit;
}

$pageTitle = $product['name'];
$relatedProducts = getRelatedProducts($product['id'], $product['category_id'], 4);

require_once 'includes/header.php';
?>

<main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-20">
    <!-- Breadcrumb -->
    <nav class="flex items-center gap-2 text-sm py-6 text-gray-500">
        <a href="<?= SITE_URL ?>" class="hover:text-brand transition-colors">Trang chủ</a>
        <span>/</span>
        <a href="<?= SITE_URL ?>/category.php?slug=<?= e($product['category_slug']) ?>" class="hover:text-brand transition-colors"><?= e($product['category_name']) ?></a>
        <span>/</span>
        <span class="text-brand font-medium"><?= e($product['name']) ?></span>
    </nav>

    <!-- Product Detail -->
    <section class="grid grid-cols-1 lg:grid-cols-2 gap-12 mb-20 items-start">
        <!-- Product Image -->
        <div class="relative group">
            <div class="absolute -inset-1 bg-gradient-to-r from-accent/40 to-brand/40 rounded-custom blur opacity-25"></div>
            <div class="relative glass-card rounded-custom overflow-hidden aspect-square flex items-center justify-center p-8">
                <img src="<?= getProductImage($product['image']) ?>" alt="<?= e($product['name']) ?>" class="w-full h-full object-contain drop-shadow-xl">
            </div>
        </div>

        <!-- Product Info -->
        <div class="flex flex-col space-y-8 py-4">
            <div>
                <a href="<?= SITE_URL ?>/category.php?slug=<?= e($product['category_slug']) ?>" class="text-brand text-xs font-bold uppercase tracking-widest mb-2 block hover:underline">
                    <?= e($product['category_name']) ?>
                </a>
                <h1 class="text-4xl md:text-5xl font-extrabold text-textmain mb-4 leading-tight">
                    <?= e($product['name']) ?>
                </h1>
                <div class="flex items-center space-x-4">
                    <span class="text-3xl font-bold text-textmain"><?= formatPrice($product['price']) ?></span>
                    <span class="px-3 py-1 bg-accent/20 text-gray-700 text-xs font-semibold rounded-full border border-accent/40">Còn hàng</span>
                </div>
            </div>

            <div class="space-y-4 text-gray-600">
                <p class="text-lg leading-relaxed">
                    <?= nl2br(e($product['description'])) ?>
                </p>
                <ul class="space-y-2 list-disc list-inside text-sm">
                    <li>Chống nước & chống thời tiết</li>
                    <li>Viền cắt chính xác mềm mại</li>
                    <li>Công nghệ keo dễ bóc</li>
                </ul>
            </div>

            <div class="pt-6 border-t border-gray-100 space-y-4">
                <a href="<?= FB_CONTACT_URL ?>" target="_blank" class="w-full py-4 px-8 bg-brand text-white font-bold rounded-custom flex items-center justify-center space-x-3 hover:brightness-105 transition-all shadow-lg shadow-brand/25">
                    <svg class="w-6 h-6 fill-current" viewBox="0 0 24 24">
                        <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                    </svg>
                    <span>LIÊN HỆ MUA HÀNG</span>
                </a>
            </div>
        </div>
    </section>

    <!-- Related Products -->
    <?php if (!empty($relatedProducts)): ?>
    <section class="mt-24">
        <div class="flex items-end justify-between mb-8">
            <div>
                <h2 class="text-2xl font-bold text-textmain">Sản Phẩm Liên Quan</h2>
                <p class="text-gray-500 text-sm mt-1">Sticker cùng chủ đề</p>
            </div>
            <a href="<?= SITE_URL ?>/category.php?slug=<?= e($product['category_slug']) ?>" class="text-brand text-sm font-semibold hover:underline">
                Xem tất cả
            </a>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <?php foreach ($relatedProducts as $related): ?>
            <a href="product.php?slug=<?= e($related['slug']) ?>" class="glass-card rounded-custom p-4 border border-gray-100 group hover:translate-y-[-4px] transition-all">
                <div class="aspect-square rounded-lg mb-4 overflow-hidden bg-white/40 p-4">
                    <img src="<?= getProductImage($related['image']) ?>" alt="<?= e($related['name']) ?>" class="w-full h-full object-contain group-hover:scale-110 transition-transform">
                </div>
                <h3 class="font-bold text-textmain truncate"><?= e($related['name']) ?></h3>
                <p class="text-brand font-semibold text-sm mt-1"><?= formatPrice($related['price']) ?></p>
            </a>
            <?php endforeach; ?>
        </div>
    </section>
    <?php endif; ?>
</main>

<?php require_once 'includes/footer.php'; ?>
