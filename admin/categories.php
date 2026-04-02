<?php
$pageTitle = 'Quản lý danh mục';
require_once 'includes/header.php';

$action = $_GET['action'] ?? 'list';
$id = $_GET['id'] ?? null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $csrf = $_POST['csrf_token'] ?? '';
    
    if (!verifyCSRFToken($csrf)) {
        setFlashMessage('danger', 'Lỗi bảo mật, vui lòng thử lại');
        redirect(ADMIN_URL . '/categories.php');
    }
    
    $pdo = getDB();
    
    if (isset($_POST['save'])) {
        $name = trim($_POST['name'] ?? '');
        $slug = trim($_POST['slug'] ?? '');
        $categoryId = $_POST['category_id'] ?? null;
        
        if (empty($name)) {
            setFlashMessage('danger', 'Vui lòng nhập tên danh mục');
            redirect(ADMIN_URL . '/categories.php?action=' . ($categoryId ? 'edit&id=' . $categoryId : 'add'));
        }
        
        if (empty($slug)) $slug = generateSlug($name);
        
        $image = null;
        if (!empty($_FILES['image']['name'])) {
            $upload = uploadImage($_FILES['image'], 'categories');
            if ($upload['success']) {
                $image = $upload['filename'];
            } else {
                setFlashMessage('danger', $upload['message']);
                redirect(ADMIN_URL . '/categories.php?action=' . ($categoryId ? 'edit&id=' . $categoryId : 'add'));
            }
        }
        
        if ($categoryId) {
            $oldCategory = getCategoryById($categoryId);
            $sql = "UPDATE categories SET name = ?, slug = ?, updated_at = NOW()";
            $params = [$name, $slug];
            
            if ($image) {
                $sql .= ", image = ?";
                $params[] = $image;
                if ($oldCategory['image']) deleteImage($oldCategory['image'], 'categories');
            }
            
            $sql .= " WHERE id = ?";
            $params[] = $categoryId;
            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);
            setFlashMessage('success', 'Cập nhật danh mục thành công');
        } else {
            $stmt = $pdo->prepare("INSERT INTO categories (name, slug, image) VALUES (?, ?, ?)");
            $stmt->execute([$name, $slug, $image]);
            setFlashMessage('success', 'Thêm danh mục thành công');
        }
        redirect(ADMIN_URL . '/categories.php');
    }
    
    if (isset($_POST['delete'])) {
        $categoryId = $_POST['category_id'] ?? null;
        if ($categoryId) {
            $productCount = countProductsByCategory($categoryId);
            if ($productCount > 0) {
                setFlashMessage('danger', 'Không thể xóa danh mục này vì có ' . $productCount . ' sản phẩm');
            } else {
                $category = getCategoryById($categoryId);
                if ($category['image']) deleteImage($category['image'], 'categories');
                $stmt = $pdo->prepare("DELETE FROM categories WHERE id = ?");
                $stmt->execute([$categoryId]);
                setFlashMessage('success', 'Xóa danh mục thành công');
            }
        }
        redirect(ADMIN_URL . '/categories.php');
    }
}

$categories = getAllCategories();
$editCategory = null;
if ($action === 'edit' && $id) {
    $editCategory = getCategoryById($id);
    if (!$editCategory) {
        setFlashMessage('danger', 'Danh mục không tồn tại');
        redirect(ADMIN_URL . '/categories.php');
    }
}
$csrfToken = generateCSRFToken();
?>

<!-- Header -->
<header class="h-20 flex items-center justify-between px-8 bg-white/80 backdrop-blur-md border-b border-ui-border sticky top-0 z-10">
    <div>
        <h1 class="text-2xl font-bold tracking-tight text-ui-text">
            <?= $action === 'edit' ? 'Sửa danh mục' : ($action === 'add' ? 'Thêm danh mục' : 'Quản lý danh mục') ?>
        </h1>
        <p class="text-sm text-ui-muted">Tổ chức và quản lý danh mục sản phẩm</p>
    </div>
    <?php if ($action === 'list'): ?>
    <a href="?action=add" class="bg-accent hover:bg-accent-dark text-ui-text font-bold py-2.5 px-6 rounded-custom transition-all flex items-center gap-2 shadow-sm border border-accent-dark/10">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
        Thêm danh mục
    </a>
    <?php else: ?>
    <a href="<?= ADMIN_URL ?>/categories.php" class="text-ui-muted hover:text-ui-text font-medium">← Quay lại</a>
    <?php endif; ?>
</header>

<div class="p-8">
<?php if ($action === 'add' || $action === 'edit'): ?>
    <!-- Form -->
    <div class="max-w-2xl mx-auto bg-white rounded-custom border border-ui-border p-8 shadow-sm">
        <form method="POST" enctype="multipart/form-data" class="space-y-6">
            <input type="hidden" name="csrf_token" value="<?= $csrfToken ?>">
            <?php if ($editCategory): ?>
            <input type="hidden" name="category_id" value="<?= $editCategory['id'] ?>">
            <?php endif; ?>
            
            <div>
                <label class="block text-sm font-semibold text-ui-muted mb-2">Tên danh mục *</label>
                <input type="text" name="name" value="<?= e($editCategory['name'] ?? '') ?>" 
                       class="w-full px-4 py-3 rounded-custom border border-ui-border focus:border-accent focus:ring-accent"
                       oninput="document.getElementById('slug').value = generateSlug(this.value)" required>
            </div>
            
            <div>
                <label class="block text-sm font-semibold text-ui-muted mb-2">Slug</label>
                <input type="text" name="slug" id="slug" value="<?= e($editCategory['slug'] ?? '') ?>"
                       class="w-full px-4 py-3 rounded-custom border border-ui-border focus:border-accent focus:ring-accent">
                <p class="text-xs text-ui-muted mt-1 italic">Để trống sẽ tự động tạo từ tên</p>
            </div>
            
            <div>
                <label class="block text-sm font-semibold text-ui-muted mb-2">Ảnh danh mục</label>
                <div class="border-2 border-dashed border-ui-border rounded-custom p-8 text-center hover:border-accent transition-colors cursor-pointer">
                    <input type="file" name="image" accept="image/*" class="hidden" id="imageInput" onchange="previewImage(this, 'imagePreview')">
                    <label for="imageInput" class="cursor-pointer">
                        <svg class="w-10 h-10 mx-auto text-ui-muted/40 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        <span class="text-ui-muted font-medium">Click để upload hoặc kéo thả</span>
                        <p class="text-xs text-ui-muted/60 mt-1">PNG, JPG, WEBP tối đa 2MB</p>
                    </label>
                </div>
                <div id="imagePreview" class="mt-4">
                    <?php if ($editCategory && $editCategory['image']): ?>
                    <img src="<?= getCategoryImage($editCategory['image']) ?>" alt="" class="w-24 h-24 rounded-custom object-cover">
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="pt-4 flex gap-3">
                <a href="<?= ADMIN_URL ?>/categories.php" class="flex-1 px-4 py-3 rounded-custom border border-ui-border bg-white hover:bg-ui-bg transition-colors font-semibold text-ui-muted text-center">Hủy</a>
                <button type="submit" name="save" class="flex-1 px-4 py-3 rounded-custom bg-accent hover:bg-accent-dark text-ui-text font-bold transition-all shadow-sm">Lưu danh mục</button>
            </div>
        </form>
    </div>
<?php else: ?>
    <!-- Table -->
    <div class="bg-white rounded-custom border border-ui-border overflow-hidden shadow-sm">
        <?php if (empty($categories)): ?>
        <div class="p-8 text-center text-ui-muted">Chưa có danh mục nào</div>
        <?php else: ?>
        <table class="w-full text-left">
            <thead>
                <tr class="bg-brand/5 border-b border-ui-border">
                    <th class="px-6 py-4 text-xs font-bold text-ui-muted uppercase tracking-widest">Ảnh</th>
                    <th class="px-6 py-4 text-xs font-bold text-ui-muted uppercase tracking-widest">Tên danh mục</th>
                    <th class="px-6 py-4 text-xs font-bold text-ui-muted uppercase tracking-widest">Slug</th>
                    <th class="px-6 py-4 text-xs font-bold text-ui-muted uppercase tracking-widest">Số SP</th>
                    <th class="px-6 py-4 text-xs font-bold text-ui-muted uppercase tracking-widest text-right">Thao tác</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-ui-border">
                <?php foreach ($categories as $category): ?>
                <tr class="table-row-hover">
                    <td class="px-6 py-4">
                        <img src="<?= getCategoryImage($category['image']) ?>" alt="" class="w-12 h-12 rounded-custom object-cover border border-ui-border">
                    </td>
                    <td class="px-6 py-4 font-medium text-ui-text"><?= e($category['name']) ?></td>
                    <td class="px-6 py-4 text-ui-muted text-sm"><?= e($category['slug']) ?></td>
                    <td class="px-6 py-4"><?= countProductsByCategory($category['id']) ?></td>
                    <td class="px-6 py-4 text-right space-x-2">
                        <a href="?action=edit&id=<?= $category['id'] ?>" class="inline-block p-2 hover:bg-brand rounded-custom text-ui-text transition-colors" title="Sửa">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                        </a>
                        <form method="POST" class="inline" onsubmit="return confirmDelete('Bạn có chắc chắn muốn xóa?')">
                            <input type="hidden" name="csrf_token" value="<?= $csrfToken ?>">
                            <input type="hidden" name="category_id" value="<?= $category['id'] ?>">
                            <button type="submit" name="delete" class="p-2 hover:bg-red-100 rounded-custom text-red-500 transition-colors" title="Xóa">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                            </button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
<?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>
