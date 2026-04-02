<?php
$pageTitle = 'Dashboard';
require_once 'includes/header.php';

$totalProducts = countProducts();
$totalCategories = countCategories();
$recentProducts = getAllProducts(5);
?>

<!-- Header -->
<header class="h-20 flex items-center justify-between px-8 bg-white/80 backdrop-blur-md border-b border-ui-border sticky top-0 z-10">
    <div>
        <h1 class="text-2xl font-bold tracking-tight text-ui-text">Dashboard</h1>
        <p class="text-sm text-ui-muted">Tổng quan cửa hàng</p>
    </div>
</header>

<!-- Content -->
<div class="p-8">
    <!-- Stats -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white rounded-custom p-6 border border-ui-border shadow-sm">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-custom bg-brand flex items-center justify-center">
                    <svg class="w-6 h-6 text-ui-text" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                </div>
                <div>
                    <p class="text-ui-muted text-sm">Tổng sản phẩm</p>
                    <p class="text-3xl font-bold text-ui-text"><?= $totalProducts ?></p>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-custom p-6 border border-ui-border shadow-sm">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-custom bg-accent flex items-center justify-center">
                    <svg class="w-6 h-6 text-ui-text" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"></path></svg>
                </div>
                <div>
                    <p class="text-ui-muted text-sm">Tổng danh mục</p>
                    <p class="text-3xl font-bold text-ui-text"><?= $totalCategories ?></p>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-custom p-6 border border-ui-border shadow-sm">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-custom bg-green-100 flex items-center justify-center">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <div>
                    <p class="text-ui-muted text-sm">Trạng thái</p>
                    <p class="text-lg font-bold text-green-600">Đang hoạt động</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Products -->
    <div class="bg-white rounded-custom border border-ui-border overflow-hidden shadow-sm">
        <div class="px-6 py-4 border-b border-ui-border flex items-center justify-between">
            <h2 class="font-bold text-ui-text">Sản phẩm gần đây</h2>
            <a href="products.php" class="text-sm text-brand-dark hover:underline font-medium">Xem tất cả</a>
        </div>
        <?php if (empty($recentProducts)): ?>
        <div class="p-8 text-center text-ui-muted">Chưa có sản phẩm nào</div>
        <?php else: ?>
        <table class="w-full">
            <thead>
                <tr class="bg-brand/5 border-b border-ui-border">
                    <th class="px-6 py-4 text-left text-xs font-bold text-ui-muted uppercase tracking-widest">Ảnh</th>
                    <th class="px-6 py-4 text-left text-xs font-bold text-ui-muted uppercase tracking-widest">Tên sản phẩm</th>
                    <th class="px-6 py-4 text-left text-xs font-bold text-ui-muted uppercase tracking-widest">Danh mục</th>
                    <th class="px-6 py-4 text-left text-xs font-bold text-ui-muted uppercase tracking-widest">Giá</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-ui-border">
                <?php foreach ($recentProducts as $product): ?>
                <tr class="table-row-hover">
                    <td class="px-6 py-4">
                        <img src="<?= getProductImage($product['image']) ?>" alt="" class="w-12 h-12 rounded-custom object-cover border border-ui-border">
                    </td>
                    <td class="px-6 py-4 font-medium text-ui-text"><?= e($product['name']) ?></td>
                    <td class="px-6 py-4">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-brand/40 text-ui-text"><?= e($product['category_name']) ?></span>
                    </td>
                    <td class="px-6 py-4 text-ui-text"><?= formatPrice($product['price']) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
