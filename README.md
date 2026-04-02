# Sticker Shop - Website Bán Sticker

Website cửa hàng bán sticker với giao diện Liquid Glass hiện đại, được xây dựng bằng PHP thuần và MySQL.

## Tech Stack

- **Backend:** PHP 7.4+
- **Database:** MySQL 5.7+
- **Frontend:** HTML5, Tailwind CSS, Vanilla JavaScript
- **UI Style:** Liquid Glass Design

## Yêu cầu hệ thống

- PHP 7.4 trở lên
- MySQL 5.7 trở lên
- Apache với mod_rewrite (hoặc XAMPP/WAMP/MAMP)

## Cài đặt

### 1. Clone hoặc copy project

Copy thư mục `sell_sticker` vào thư mục `htdocs` của XAMPP (hoặc tương đương).

### 2. Tạo Database

1. Mở phpMyAdmin (http://localhost/phpmyadmin)
2. Tạo database mới tên `sticker_shop`
3. Import file `setup.sql` hoặc chạy nội dung SQL trong file đó

### 3. Cấu hình

Mở file `config/database.php` và chỉnh sửa nếu cần:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'sticker_shop');
define('DB_USER', 'root');
define('DB_PASS', '');

define('SITE_URL', 'http://localhost/sell_sticker');
define('FB_CONTACT_URL', 'https://m.me/nguyen.tien.dung.607341');
```

### 4. Phân quyền thư mục uploads

```bash
chmod -R 755 uploads/
```

## Truy cập

- **Website**: http://localhost/sell_sticker
- **Admin**: http://localhost/sell_sticker/admin

### Tài khoản Admin mặc định (Demo)

- Username: `admin`
- Password: `admin123`

> **Lưu ý:** Hãy đổi mật khẩu admin sau khi cài đặt.

## Cấu trúc thư mục

```
sell_sticker/
├── admin/              # Admin panel
│   ├── includes/       # Header, footer admin
│   ├── index.php       # Dashboard
│   ├── login.php       # Đăng nhập
│   ├── categories.php  # Quản lý danh mục
│   └── products.php    # Quản lý sản phẩm
├── assets/
│   ├── css/            # Stylesheets
│   ├── js/             # JavaScript
│   └── images/         # Ảnh mặc định
├── config/             # Cấu hình database
├── includes/           # Functions & includes
├── uploads/            # Ảnh upload
│   ├── categories/
│   └── products/
├── index.php           # Trang chủ
├── category.php        # Trang danh mục
├── product.php         # Trang chi tiết sản phẩm
└── setup.sql           # SQL khởi tạo database
```

## Tính năng

### Frontend
- Trang chủ hiển thị danh mục và sản phẩm
- Trang danh mục với breadcrumb
- Trang chi tiết sản phẩm với sản phẩm liên quan
- Nút liên hệ Facebook Messenger
- Responsive design (mobile-friendly)
- UI Liquid Glass hiện đại

### Admin
- Đăng nhập bảo mật
- Dashboard thống kê
- CRUD danh mục (thêm, sửa, xóa)
- CRUD sản phẩm (thêm, sửa, xóa)
- Upload ảnh với validation
- Tự động tạo slug từ tên (hỗ trợ tiếng Việt)
- Bảo vệ CSRF

## Bảo mật

- Prepared statements chống SQL Injection
- htmlspecialchars() chống XSS
- CSRF token cho các form
- Password hash với bcrypt
- .htaccess bảo vệ thư mục config

## Thay đổi link Facebook

Mở `config/database.php` và sửa:

```php
define('FB_CONTACT_URL', 'https://m.me/YOUR_FB_PAGE');
```

Thay bằng username Facebook page của bạn.

## Author

**Nguyễn Tiến Dũng**

- Facebook: [Nguyễn Tiến Dũng](https://www.facebook.com/nguyen.tien.dung.607341)
- GitHub: [Dung092005](https://github.com/Dung092005)

## License

MIT License
