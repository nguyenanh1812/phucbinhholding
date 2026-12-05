# Website Phúc Bình Holding

PHP 8.1+ và SQLite, không cần tạo database riêng. Trang quản trị nằm ở `/admin`.

## Cấu trúc

| Thư mục / file | Nội dung |
|---|---|
| `index.php`, `tin-tuc.php`, `bai-viet.php`, `lien-he.php` | Các trang công khai |
| `admin/` | Trang quản trị: bài viết, tin nhắn liên hệ, tài khoản |
| `app/config.php` | Tên web, chuyên mục, email nhận thông báo |
| `app/theme/` | Giao diện: header, footer, trang chủ |
| `assets/` | CSS, JS, ảnh của giao diện |
| `data/` | **Dữ liệu**: `site.sqlite` (bài viết, tin nhắn, tài khoản). Không đưa lên git |
| `uploads/` | **Ảnh tải lên** từ trang quản trị. Không đưa lên git |

## Chạy thử trên máy

```bash
php -d upload_max_filesize=16M -d post_max_size=20M -S 127.0.0.1:5501 router.php
```

Mở http://127.0.0.1:5501, trang quản trị ở http://127.0.0.1:5501/admin

## Đưa lên hosting Mắt Bão (Premium Cloud Hosting)

1. Trong bảng điều khiển (Plesk/DirectAdmin), chọn **PHP 8.1 trở lên** cho tên miền `phucbinhholding.com`.
2. Tải **toàn bộ** thư mục này lên thư mục gốc của tên miền (`httpdocs` hoặc `public_html`) bằng File Manager hoặc FTP, **trừ** nội dung trong `data/` và `uploads/` (chỉ giữ file `.htaccess` trong 2 thư mục này). Nhớ bật hiện file ẩn để không sót `.htaccess` và `.user.ini`.
3. Bảo đảm `data/` và `uploads/` **ghi được** (quyền 755; nếu báo lỗi thì 775).
4. Bật **SSL miễn phí (Let's Encrypt)** và chuyển hướng HTTPS trong bảng điều khiển.
5. Mở `https://phucbinhholding.com/admin`. Trang **Cài đặt lần đầu** hiện ra và tạo file `data/SETUP_KEY`. Mở file đó trong File Manager để lấy mã, rồi tạo tài khoản quản trị. File mã tự xoá sau khi tạo xong.
6. Vào **Tài khoản → Thêm người quản trị** để tạo tài khoản cho người đăng bài.
7. Kiểm tra: `https://phucbinhholding.com/data/site.sqlite` phải báo **403 Forbidden**.

Muốn nhận email khi có người gửi form liên hệ: điền `notify_email` trong `app/config.php`. Có thể dùng luôn email theo hosting, ví dụ `lienhe@phucbinhholding.com`.

## Cập nhật code về sau

Chỉ tải đè các file code. **Không bao giờ ghi đè hay xoá `data/` và `uploads/`** trên hosting, vì đó là bài viết và ảnh thật.

## Sao lưu

Hosting có sao lưu tự động. Muốn chủ động thì định kỳ tải về `data/site.sqlite` và thư mục `uploads/`, hai thứ này là toàn bộ nội dung web.
