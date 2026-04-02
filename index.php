<?php
$pageTitle = 'Trang chủ';
require_once 'includes/header.php';

$products = getAllProducts();
$categories = getAllCategories();
?>

<main>
    <!-- Hero Section -->
    <section class="relative px-6 py-16 md:py-24 overflow-hidden">
        <div class="max-w-7xl mx-auto grid md:grid-cols-2 gap-12 items-center">
            <div class="z-10">
                <span class="inline-block px-4 py-1 rounded-full bg-brand/10 text-brand font-bold text-sm mb-6 border border-brand/20">
                    BỘ SƯU TẬP MỚI
                </span>
                <h1 class="text-5xl md:text-7xl font-extrabold mb-6 leading-tight text-textmain">
                    Tô Màu Cuộc <span class="text-transparent bg-clip-text hero-gradient">Sống</span> Của Bạn
                </h1>
                <p class="text-lg text-gray-500 mb-8 max-w-lg">
                    Sticker thẩm mỹ cao cấp với lớp phủ mềm mại. Chống nước, chống nắng, được thiết kế để mang lại nụ cười cho những vật dụng hàng ngày của bạn.
                </p>
                <div class="flex flex-wrap gap-4">
                    <a href="#products" class="bg-brand text-white px-8 py-4 rounded-custom font-extrabold text-lg hover:brightness-105 transition-all shadow-xl shadow-brand/25">
                        Khám Phá Ngay
                    </a>
                    <a href="#categories" class="glass-card px-8 py-4 rounded-custom font-bold text-lg hover:bg-white/60 transition-colors text-textmain">
                        Xem Danh Mục
                    </a>
                </div>
            </div>
            <div class="relative group">
                <div class="w-full aspect-square glass-card rounded-custom p-8 flex items-center justify-center relative overflow-hidden">
                    <div class="absolute inset-0 hero-gradient opacity-10 group-hover:opacity-20 transition-opacity"></div>
                    <img src="<?= SITE_URL ?>/assets/images/default-product.svg" alt="Featured Stickers" class="w-4/5 h-4/5 object-contain drop-shadow-xl sticker-hover rounded-lg">
                </div>
                <div class="absolute -top-4 -right-4 w-24 h-24 bg-accent/40 blur-2xl rounded-full"></div>
                <div class="absolute -bottom-6 -left-6 w-32 h-32 bg-brand/40 blur-2xl rounded-full"></div>
            </div>
        </div>
    </section>

    <!-- Categories Section -->
    <section id="categories" class="px-6 py-16">
        <div class="max-w-7xl mx-auto">
            <div class="flex items-end justify-between mb-12">
                <div>
                    <h2 class="text-3xl font-extrabold mb-2 text-textmain">Danh Mục</h2>
                    <p class="text-gray-400">Khám phá bộ sưu tập sticker theo chủ đề</p>
                </div>
            </div>
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-6">
                <?php foreach ($categories as $category): ?>
                <a href="category.php?slug=<?= e($category['slug']) ?>" class="group sticker-hover">
                    <div class="glass-card rounded-custom overflow-hidden p-6 text-center aspect-square flex flex-col items-center justify-center">
                        <img src="<?= getCategoryImage($category['image']) ?>" alt="<?= e($category['name']) ?>" class="w-20 h-20 object-cover rounded-full mb-4 group-hover:scale-110 transition-transform border-2 border-brand/20">
                        <h3 class="font-bold text-lg text-textmain"><?= e($category['name']) ?></h3>
                        <p class="text-sm text-gray-400 mt-1"><?= countProductsByCategory($category['id']) ?> sản phẩm</p>
                    </div>
                </a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Products Section -->
    <section id="products" class="px-6 py-20 bg-white/30">
        <div class="max-w-7xl mx-auto">
            <div class="flex items-end justify-between mb-12">
                <div>
                    <h2 class="text-3xl font-extrabold mb-2 text-textmain">Sản Phẩm Mới</h2>
                    <p class="text-gray-400">Những thiết kế ngọt ngào vừa có mặt tại shop</p>
                </div>
            </div>
            
            <?php if (empty($products)): ?>
            <div class="text-center py-20">
                <p class="text-gray-400 text-lg">Chưa có sản phẩm nào. Quay lại sau nhé!</p>
            </div>
            <?php else: ?>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                <?php foreach ($products as $product): ?>
                <a href="product.php?slug=<?= e($product['slug']) ?>" class="group sticker-hover">
                    <div class="glass-card rounded-custom overflow-hidden mb-4 p-4 aspect-square flex items-center justify-center">
                        <img src="<?= getProductImage($product['image']) ?>" alt="<?= e($product['name']) ?>" class="w-full h-full object-cover rounded-md group-hover:scale-110 transition-transform">
                    </div>
                    <div class="flex justify-between items-start">
                        <div>
                            <span class="text-[10px] uppercase tracking-widest text-brand font-black mb-1 block"><?= e($product['category_name']) ?></span>
                            <h3 class="font-bold text-lg mb-1 text-textmain"><?= e($product['name']) ?></h3>
                            <p class="text-gray-400 font-bold"><?= formatPrice($product['price']) ?></p>
                        </div>
                        <button class="bg-brand/10 hover:bg-brand text-brand hover:text-white p-2 rounded-full transition-colors">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                            </svg>
                        </button>
                    </div>
                </a>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
    </section>
</main>

<?php require_once 'includes/footer.php'; ?>
