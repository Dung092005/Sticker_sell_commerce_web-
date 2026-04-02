<?php
require_once 'includes/functions.php';

$slug = $_GET['slug'] ?? '';
$category = getCategoryBySlug($slug);

if (!$category) {
    header('HTTP/1.0 404 Not Found');
    $pageTitle = 'Không tìm thấy';
    require_once 'includes/header.php';
    echo '<div class="max-w-7xl mx-auto px-6 py-20 text-center"><p class="text-gray-400 text-lg">Danh mục không tồn tại.</p></div>';
    require_once 'includes/footer.php';
    exit;
}

$pageTitle = $category['name'];
$products = getProductsByCategory($category['id']);
$allCategories = getAllCategories();

require_once 'includes/header.php';
?>

<main class="max-w-7xl mx-auto px-6 py-12 flex flex-col md:flex-row gap-8">
    <!-- Sidebar Filter -->
    <aside class="w-full md:w-64 space-y-8">
        <section>
            <h3 class="text-xs font-bold uppercase tracking-widest text-brand mb-4">Danh Mục</h3>
            <ul class="space-y-3">
                <?php foreach ($allCategories as $cat): ?>
                <li>
                    <a href="category.php?slug=<?= e($cat['slug']) ?>" class="flex items-center justify-between group">
                        <?php if ($cat['id'] == $category['id']): ?>
                        <span class="text-sm font-bold text-brand"><?= e($cat['name']) ?></span>
                        <span class="text-xs text-brand/70"><?= countProductsByCategory($cat['id']) ?></span>
                        <?php else: ?>
                        <span class="text-sm font-medium text-gray-600 group-hover:text-brand transition-colors"><?= e($cat['name']) ?></span>
                        <span class="text-xs text-gray-400"><?= countProductsByCategory($cat['id']) ?></span>
                        <?php endif; ?>
                    </a>
                </li>
                <?php endforeach; ?>
            </ul>
        </section>
    </aside>

    <!-- Product Grid -->
    <section class="flex-1">
        <!-- Header -->
        <div class="flex flex-col md:flex-row md:items-center justify-between mb-10 gap-4">
            <div class="flex items-center gap-4">
                <img src="<?= getCategoryImage($category['image']) ?>" alt="<?= e($category['name']) ?>" class="w-16 h-16 rounded-full object-cover border-2 border-brand/20">
                <div>
                    <h1 class="text-4xl font-extrabold text-textmain"><?= e($category['name']) ?></h1>
                    <p class="text-gray-500 text-sm"><?= count($products) ?> sản phẩm trong danh mục</p>
                </div>
            </div>
        </div>

        <?php if (empty($products)): ?>
        <div class="text-center py-20">
            <p class="text-gray-400 text-lg">Chưa có sản phẩm nào trong danh mục này.</p>
        </div>
        <?php else: ?>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php foreach ($products as $product): ?>
            <a href="product.php?slug=<?= e($product['slug']) ?>" class="glass-card rounded-custom group overflow-hidden transition-all duration-300 hover:translate-y-[-4px] hover:shadow-[0_20px_40px_rgba(255,183,206,0.15)]">
                <div class="relative aspect-square bg-accent/10 overflow-hidden flex items-center justify-center p-8">
                    <img src="<?= getProductImage($product['image']) ?>" alt="<?= e($product['name']) ?>" class="w-full h-full object-contain transform group-hover:scale-110 transition-transform duration-500">
                </div>
                <div class="p-5">
                    <div class="flex justify-between items-start mb-2">
                        <h3 class="font-bold text-lg group-hover:text-brand transition-colors text-textmain"><?= e($product['name']) ?></h3>
                        <span class="text-brand font-bold"><?= formatPrice($product['price']) ?></span>
                    </div>
                    <p class="text-xs text-gray-500 mb-6 leading-relaxed line-clamp-2"><?= e($product['description']) ?></p>
                    <button class="w-full py-3 bg-brand/10 border border-brand/10 rounded-custom text-xs font-bold uppercase tracking-widest hover:bg-brand hover:text-white transition-all text-brand">
                        Xem Chi Tiết
                    </button>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </section>
</main>

<?php require_once 'includes/footer.php'; ?>
