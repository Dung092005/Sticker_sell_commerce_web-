<?php
define('DB_HOST', 'localhost');
define('DB_NAME', 'sticker_shop');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

function getDB() {
    static $pdo = null;
    
    if ($pdo === null) {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ];
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            die("Kết nối database thất bại: " . $e->getMessage());
        }
    }
    
    return $pdo;
}

define('SITE_URL', 'http://localhost/sell_sticker');
define('ADMIN_URL', SITE_URL . '/admin');
define('UPLOADS_PATH', __DIR__ . '/../uploads');
define('UPLOADS_URL', SITE_URL . '/uploads');

define('FB_CONTACT_URL', 'https://m.me/nguyen.tien.dung.607341');
