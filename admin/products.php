<?php
$pageTitle = 'Quản lý sản phẩm';
require_once 'includes/header.php';

$action = $_GET['action'] ?? 'list';
$id = $_GET['id'] ?? null;
$filterCategory = $_GET['category'] ?? null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $csrf = $_POST['csrf_token'] ?? '';
    
    if (!verifyCSRFToken($csrf)) {
        setFlashMessage('danger', 'Lỗi bảo mật');
        redirect(ADMIN_URL . '/products.php');
    }
    
    $pdo = getDB();
    
    if (isset($_POST['save'])) {
        $name = trim($_POST['name'] ?? '');
        $slug = trim($_POST['slug'] ?? '');
        $categoryId = $_POST['category_id'] ?? null;
        $description = trim($_POST['description'] ?? '');
        $price = (int)($_POST['price'] ?? 0);
        $productId = $_POST['product_id'] ?? null;
        
        if (empty($name) || empty($categoryId)) {
            setFlashMessage('danger', 'Vui lòng nhập đầy đủ thông tin');
            redirect(ADMIN_URL . '/products.php?action=' . ($productId ? 'edit&id=' . $productId : 'add'));
        }
        
        if (empty($slug)) $slug = generateSlug($name);
        
        $image = null;
        if (!empty($_FILES['image']['name'])) {
            $upload = uploadImage($_FILES['image'], 'products');
            if ($upload['success']) {
                $image = $upload['filename'];
            } else {
                setFlashMessage('danger', $upload['message']);
                redirect(ADMIN_URL . '/products.php?action=' . ($productId ? 'edit&id=' . $productId : 'add'));
            }
        }
        
        if ($productId) {
            $oldProduct = getProductById($productId);
            $sql = "UPDATE products SET name = ?, slug = ?, category_id = ?, description = ?, price = ?, updated_at = NOW()";
            $params = [$name, $slug, $categoryId, $description, $price];
            
            if ($image) {
                $sql .= ", image = ?";
                $params[] = $image;
                if ($oldProduct['image']) deleteImage($oldProduct['image'], 'products');
            }
            
            $sql .= " WHERE id = ?";
            $params[] = $productId;
            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);
            setFlashMessage('success', 'Cập nhật sản phẩm thành công');
        } else {
            $stmt = $pdo->prepare("INSERT INTO products (name, slug, category_id, image, description, price) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$name, $slug, $categoryId, $image, $description, $price]);
            setFlashMessage('success', 'Thêm sản phẩm thành công');
        }
        redirect(ADMIN_URL . '/products.php');
    }
    
    if (isset($_POST['delete'])) {
        $productId = $_POST['product_id'] ?? null;
        if ($productId) {
            $product = getProductById($productId);
            if ($product['image']) deleteImage($product['image'], 'products');
            $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
            $stmt->execute([$productId]);
            setFlashMessage('success', 'Xóa sản phẩm thành công');
        }
        redirect(ADMIN_URL . '/products.php');
    }
}

$categories = getAllCategories();
$editProduct = null;
if ($action === 'edit' && $id) {
    $editProduct = getProductById($id);
    if (!$editProduct) {
        setFlashMessage('danger', 'Sản phẩm không tồn tại');
        redirect(ADMIN_URL . '/products.php');
    }
}

$products = $filterCategory ? getProductsByCategory($filterCategory) : getAllProducts();
$csrfToken = generateCSRFToken();
?>

<!-- Header -->
<header class="h-20 flex items-center justify-between px-8 bg-white/80 backdrop-blur-md border-b border-ui-border sticky top-0 z-10">
    <div>
        <h1 class="text-2xl font-bold tracking-tight text-ui-text">
            <?= $action === 'edit' ? 'Sửa sản phẩm' : ($action === 'add' ? 'Thêm sản phẩm' : 'Quản lý sản phẩm') ?>
        </h1>
        <p class="text-sm text-ui-muted">Quản lý danh sách sticker</p>
    </div>
    <?php if ($action === 'list'): ?>
    <a href="?action=add" class="bg-accent hover:bg-accent-dark text-ui-text font-bold py-2.5 px-6 rounded-custom transition-all flex items-center gap-2 shadow-sm border border-accent-dark/10">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
        Thêm sản phẩm
    </a>
    <?php else: ?>
    <a href="<?= ADMIN_URL ?>/products.php" class="text-ui-muted hover:text-ui-text font-medium">← Quay lại</a>
    <?php endif; ?>
</header>

<div class="p-8">
<?php if ($action === 'add' || $action === 'edit'): ?>
    <!-- Form -->
    <div class="max-w-3xl mx-auto bg-white rounded-custom border border-ui-border p-8 shadow-sm">
        <form method="POST" enctype="multipart/form-data" class="space-y-6">
            <input type="hidden" name="csrf_token" value="<?= $csrfToken ?>">
            <?php if ($editProduct): ?>
            <input type="hidden" name="product_id" value="<?= $editProduct['id'] ?>">
            <?php endif; ?>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-semibold text-ui-muted mb-2">Tên sản phẩm *</label>
                    <input type="text" name="name" value="<?= e($editProduct['name'] ?? '') ?>" 
                           class="w-full px-4 py-3 rounded-custom border border-ui-border focus:border-accent focus:ring-accent"
                           oninput="document.getElementById('slug').value = generateSlug(this.value)" required>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-ui-muted mb-2">Slug</label>
                    <input type="text" name="slug" id="slug" value="<?= e($editProduct['slug'] ?? '') ?>"
                           class="w-full px-4 py-3 rounded-custom border border-ui-border focus:border-accent focus:ring-accent">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-ui-muted mb-2">Danh mục *</label>
                    <select name="category_id" class="w-full px-4 py-3 rounded-custom border border-ui-border focus:border-accent focus:ring-accent" required>
                        <option value="">-- Chọn danh mục --</option>
                        <?php foreach ($categories as $cat): ?>
                        <option value="<?= $cat['id'] ?>" <?= (isset($editProduct['category_id']) && $editProduct['category_id'] == $cat['id']) ? 'selected' : '' ?>><?= e($cat['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-ui-muted mb-2">Giá (VNĐ) *</label>
                    <input type="number" name="price" value="<?= e($editProduct['price'] ?? '0') ?>" min="0"
                           class="w-full px-4 py-3 rounded-custom border border-ui-border focus:border-accent focus:ring-accent" required>
                </div>
            </div>
            
            <div>
                <label class="block text-sm font-semibold text-ui-muted mb-2">Mô tả</label>
                <textarea name="description" rows="4" class="w-full px-4 py-3 rounded-custom border border-ui-border focus:border-accent focus:ring-accent"><?= e($editProduct['description'] ?? '') ?></textarea>
            </div>
            
            <div>
                <label class="block text-sm font-semibold text-ui-muted mb-2">Ảnh sản phẩm</label>
                <div class="border-2 border-dashed border-ui-border rounded-custom p-8 text-center hover:border-accent transition-colors cursor-pointer">
                    <input type="file" name="image" accept="image/*" class="hidden" id="imageInput" onchange="previewImage(this, 'imagePreview')">
                    <label for="imageInput" class="cursor-pointer">
                        <svg class="w-10 h-10 mx-auto text-ui-muted/40 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        <span class="text-ui-muted font-medium">Click để upload</span>
                    </label>
                </div>
                <div id="imagePreview" class="mt-4">
                    <?php if ($editProduct && $editProduct['image']): ?>
                    <img src="<?= getProductImage($editProduct['image']) ?>" alt="" class="w-24 h-24 rounded-custom object-cover">
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="pt-4 flex gap-3 border-t border-ui-border">
                <a href="<?= ADMIN_URL ?>/products.php" class="flex-1 px-4 py-3 rounded-custom border border-ui-border bg-white hover:bg-ui-bg transition-colors font-semibold text-ui-muted text-center">Hủy</a>
                <button type="submit" name="save" class="flex-1 px-4 py-3 rounded-custom bg-accent hover:bg-accent-dark text-ui-text font-bold transition-all shadow-sm">Lưu sản phẩm</button>
            </div>
        </form>
    </div>
<?php else: ?>
    <!-- Filter -->
    <div class="mb-6 flex gap-4 items-center">
        <span class="text-sm text-ui-muted font-medium">Lọc theo:</span>
        <select onchange="window.location.href='?category='+this.value" class="px-4 py-2 rounded-custom border border-ui-border focus:border-accent focus:ring-accent text-sm">
            <option value="">Tất cả</option>
            <?php foreach ($categories as $cat): ?>
            <option value="<?= $cat['id'] ?>" <?= $filterCategory == $cat['id'] ? 'selected' : '' ?>><?= e($cat['name']) ?></option>
            <?php endforeach; ?>
        </select>
        <?php if ($filterCategory): ?>
        <a href="<?= ADMIN_URL ?>/products.php" class="text-sm text-accent-dark hover:underline">Xóa bộ lọc</a>
        <?php endif; ?>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-custom border border-ui-border overflow-hidden shadow-sm">
        <?php if (empty($products)): ?>
        <div class="p-8 text-center text-ui-muted">Chưa có sản phẩm nào</div>
        <?php else: ?>
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-brand/5 border-b border-ui-border">
                        <th class="px-6 py-4 text-xs font-bold text-ui-muted uppercase tracking-widest">Ảnh</th>
                        <th class="px-6 py-4 text-xs font-bold text-ui-muted uppercase tracking-widest">Tên sản phẩm</th>
                        <th class="px-6 py-4 text-xs font-bold text-ui-muted uppercase tracking-widest">Danh mục</th>
                        <th class="px-6 py-4 text-xs font-bold text-ui-muted uppercase tracking-widest">Giá</th>
                        <th class="px-6 py-4 text-xs font-bold text-ui-muted uppercase tracking-widest text-right">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-ui-border">
                    <?php foreach ($products as $product): ?>
                    <tr class="table-row-hover">
                        <td class="px-6 py-4">
                            <img src="<?= getProductImage($product['image']) ?>" alt="" class="w-12 h-12 rounded-custom object-cover border border-ui-border">
                        </td>
                        <td class="px-6 py-4">
                            <div class="font-medium text-ui-text"><?= e($product['name']) ?></div>
                            <div class="text-xs text-ui-muted"><?= e($product['slug']) ?></div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-brand/40 text-ui-text"><?= e($product['category_name']) ?></span>
                        </td>
                        <td class="px-6 py-4 font-medium text-ui-text"><?= formatPrice($product['price']) ?></td>
                        <td class="px-6 py-4 text-right space-x-2">
                            <a href="?action=edit&id=<?= $product['id'] ?>" class="inline-block p-2 hover:bg-brand rounded-custom text-ui-text transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                            </a>
                            <form method="POST" class="inline" onsubmit="return confirmDelete('Xóa sản phẩm này?')">
                                <input type="hidden" name="csrf_token" value="<?= $csrfToken ?>">
                                <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                                <button type="submit" name="delete" class="p-2 hover:bg-red-100 rounded-custom text-red-500 transition-colors">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                </button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
<?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>
