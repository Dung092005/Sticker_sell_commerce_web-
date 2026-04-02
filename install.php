<?php
session_start();
$message = '';
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $host = 'localhost';
    $user = $_POST['db_user'] ?? 'root';
    $pass = $_POST['db_pass'] ?? '';
    
    try {
        $pdo = new PDO("mysql:host=$host", $user, $pass, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
        ]);
        
        $sql = file_get_contents(__DIR__ . '/setup.sql');
        $pdo->exec($sql);
        
        $configFile = __DIR__ . '/config/database.php';
        $config = file_get_contents($configFile);
        $config = preg_replace("/define\('DB_PASS', '.*?'\);/", "define('DB_PASS', '$pass');", $config);
        file_put_contents($configFile, $config);
        
        $success = true;
        $message = "Database đã được tạo thành công!";
        
    } catch (PDOException $e) {
        $message = "Lỗi: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cài đặt Tiji Shop</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Spline+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: { brand: '#FFB7CE', accent: '#FFF9C4' },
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
<body class="min-h-screen bg-[#FFFEF9] font-sans flex items-center justify-center relative overflow-hidden">
    <div class="fixed top-[-20%] left-[-10%] w-[40vw] h-[40vw] rounded-full bg-accent liquid-blob"></div>
    <div class="fixed bottom-[-20%] right-[-10%] w-[50vw] h-[50vw] rounded-full bg-brand liquid-blob"></div>
    
    <div class="w-full max-w-md p-8 bg-white/90 backdrop-blur-xl rounded-custom shadow-xl border border-white/50 relative z-10">
        <div class="text-center mb-8">
            <div class="w-16 h-16 mx-auto rounded-full bg-gradient-to-br from-accent to-brand flex items-center justify-center text-2xl font-bold text-gray-800 shadow-lg mb-4">T</div>
            <h1 class="text-2xl font-bold text-gray-800">Tiji Shop</h1>
            <p class="text-gray-500 text-sm mt-1">Cài đặt Database MySQL</p>
        </div>
        
        <?php if ($message): ?>
        <div class="mb-6 p-4 rounded-custom <?= $success ? 'bg-green-50 text-green-600 border border-green-100' : 'bg-red-50 text-red-600 border border-red-100' ?> text-sm">
            <?= htmlspecialchars($message) ?>
        </div>
        <?php endif; ?>
        
        <?php if ($success): ?>
        <div class="flex gap-4 justify-center">
            <a href="index.php" class="px-6 py-3 bg-brand text-white font-bold rounded-custom hover:brightness-105 transition-all shadow-lg">🏠 Trang chủ</a>
            <a href="admin/login.php" class="px-6 py-3 bg-accent text-gray-800 font-bold rounded-custom hover:brightness-105 transition-all shadow-lg">🔐 Admin</a>
        </div>
        <div class="mt-6 p-4 bg-gray-50 rounded-custom text-sm text-gray-600">
            <strong>Đăng nhập Admin:</strong><br>
            Username: admin<br>
            Password: admin123
        </div>
        <?php else: ?>
        <form method="POST" class="space-y-6">
            <div>
                <label for="db_user" class="block text-sm font-semibold text-gray-600 mb-2">MySQL Username</label>
                <input type="text" id="db_user" name="db_user" value="root" 
                       class="w-full px-4 py-3 rounded-custom border border-gray-200 focus:border-brand focus:ring-brand" required>
            </div>
            
            <div>
                <label for="db_pass" class="block text-sm font-semibold text-gray-600 mb-2">MySQL Password</label>
                <input type="password" id="db_pass" name="db_pass" placeholder="Nhập mật khẩu MySQL"
                       class="w-full px-4 py-3 rounded-custom border border-gray-200 focus:border-brand focus:ring-brand">
            </div>
            
            <button type="submit" class="w-full py-3 px-4 bg-brand text-white font-bold rounded-custom hover:brightness-105 transition-all shadow-lg">
                🚀 Cài đặt Database
            </button>
        </form>
        <p class="mt-4 text-center text-gray-400 text-xs">
            Script sẽ tạo database <strong>sticker_shop</strong>
        </p>
        <?php endif; ?>
    </div>
</body>
</html>
