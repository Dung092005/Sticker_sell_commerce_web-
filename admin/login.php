<?php
session_start();
require_once __DIR__ . '/../includes/functions.php';

if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    redirect(ADMIN_URL);
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($username) || empty($password)) {
        $error = 'Vui lòng nhập đầy đủ thông tin';
    } else {
        $pdo = getDB();
        $stmt = $pdo->prepare("SELECT * FROM admins WHERE username = ?");
        $stmt->execute([$username]);
        $admin = $stmt->fetch();
        
        if ($admin && password_verify($password, $admin['password_hash'])) {
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_username'] = $admin['username'];
            
            setFlashMessage('success', 'Đăng nhập thành công!');
            redirect(ADMIN_URL);
        } else {
            $error = 'Tên đăng nhập hoặc mật khẩu không đúng';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập Admin - Tiji Shop</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Spline+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com?plugins=forms"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: { DEFAULT: '#FDF2B3', dark: '#F9E675' },
                        accent: { DEFAULT: '#FDE2E4', dark: '#FAD2D4' },
                    },
                    fontFamily: { sans: ['Spline Sans', 'sans-serif'] },
                    borderRadius: { 'custom': '12px' }
                }
            }
        }
    </script>
    <style>
        .liquid-blob { filter: blur(80px); opacity: 0.5; }
    </style>
</head>
<body class="min-h-screen bg-[#FBFBFA] font-sans flex items-center justify-center relative overflow-hidden">
    <div class="fixed top-[-20%] left-[-10%] w-[40vw] h-[40vw] rounded-full bg-brand liquid-blob"></div>
    <div class="fixed bottom-[-20%] right-[-10%] w-[50vw] h-[50vw] rounded-full bg-accent liquid-blob"></div>
    
    <div class="w-full max-w-md p-8 bg-white rounded-custom shadow-xl border border-gray-100 relative z-10">
        <div class="text-center mb-8">
            <div class="w-16 h-16 mx-auto rounded-custom bg-brand flex items-center justify-center text-2xl font-bold text-gray-800 shadow-sm mb-4">T</div>
            <h1 class="text-2xl font-bold text-gray-800">Tiji Admin</h1>
            <p class="text-gray-500 text-sm mt-1">Đăng nhập để quản lý</p>
        </div>
        
        <?php if ($error): ?>
        <div class="mb-6 p-4 rounded-custom bg-red-50 text-red-600 text-sm border border-red-100">
            <?= e($error) ?>
        </div>
        <?php endif; ?>
        
        <form method="POST" class="space-y-6">
            <div>
                <label for="username" class="block text-sm font-semibold text-gray-600 mb-2">Tên đăng nhập</label>
                <input type="text" id="username" name="username" 
                       class="w-full px-4 py-3 rounded-custom border border-gray-200 focus:border-accent focus:ring-accent transition-all"
                       value="<?= e($_POST['username'] ?? '') ?>" required autofocus>
            </div>
            
            <div>
                <label for="password" class="block text-sm font-semibold text-gray-600 mb-2">Mật khẩu</label>
                <input type="password" id="password" name="password" 
                       class="w-full px-4 py-3 rounded-custom border border-gray-200 focus:border-accent focus:ring-accent transition-all" required>
            </div>
            
            <button type="submit" class="w-full py-3 px-4 bg-accent hover:bg-accent-dark text-gray-800 font-bold rounded-custom transition-all shadow-sm">
                Đăng nhập
            </button>
        </form>
        
        <p class="mt-6 text-center text-gray-400 text-xs">
            Mặc định: admin / admin123
        </p>
    </div>
</body>
</html>
