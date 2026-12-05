# Website Phúc Bình Holding

Web tĩnh chạy bằng Jekyll trên GitHub Pages, quản trị bài viết bằng [Sveltia CMS](https://github.com/sveltia/sveltia-cms).

- Web: https://nguyenanh1812.github.io/phucbinhholding/
- Trang quản trị: https://nguyenanh1812.github.io/phucbinhholding/admin/

## Đăng bài

1. Vào trang quản trị, chọn **Sign in with Token**, dán GitHub token (xem bên dưới).
2. **Bài viết → New**: điền tiêu đề, ngày, chuyên mục, ảnh bìa, tóm tắt, nội dung. Ảnh kéo thả trực tiếp vào ô nội dung được.
3. Bấm **Save**. Bài được lưu vào repo, khoảng 1 phút sau hiện trên web ở mục Tin tức và trang chủ (3 bài mới nhất).

Bài đặt ngày trong tương lai sẽ chưa hiện cho tới khi web build lại sau ngày đó.

## Tạo token cho người đăng bài

Người đăng bài cần tài khoản GitHub được mời vào repo (Settings → Collaborators), rồi tạo token:

1. GitHub → Settings → Developer settings → Personal access tokens → **Fine-grained tokens** → Generate new token.
2. Repository access: **Only select repositories** → chọn `nguyenanh1812/phucbinhholding`.
3. Permissions → Repository permissions → **Contents: Read and write**.
4. Copy token, dán vào trang quản trị. Token chỉ lưu trên trình duyệt của người đó.

## Gắn tên miền phucbinhholding.com

1. Ở nhà cung cấp tên miền, trỏ DNS:
   - 4 bản ghi **A** cho `@`: 185.199.108.153, 185.199.109.153, 185.199.110.153, 185.199.111.153
   - 1 bản ghi **CNAME** cho `www` → `nguyenanh1812.github.io`
2. Repo → Settings → Pages → Custom domain: `phucbinhholding.com`, bật **Enforce HTTPS**.
3. Trong `_config.yml` đổi `url: "https://phucbinhholding.com"` và `baseurl: ""`.
