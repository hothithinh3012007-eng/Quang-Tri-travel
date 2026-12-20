# Quang Tri Travel

PHP thuần theo mô hình MVC, chạy trên XAMPP và MySQL.

## Cấu trúc

```text
app/
  Controllers/     Điều phối request và dữ liệu cho view
  Core/            Router, kết nối cơ sở dữ liệu và helper
  Models/          Dữ liệu tour và người dùng
  Views/           Giao diện HTML theo từng trang
config/            Cấu hình kết nối MySQL
database/          SQL khởi tạo cơ sở dữ liệu
public/
  css/             Giao diện
  images/          Ảnh địa điểm (SVG minh họa và ảnh CC BY 2.0; xem IMAGE_CREDITS.md)
  js/              Tương tác phía trình duyệt
  index.php        Front controller
```

## Chạy trên XAMPP

1. Đặt thư mục dự án trong `C:\xampp\htdocs`.
2. Mở phpMyAdmin, import `database/schema.sql`.
3. Sao chép `.env.example` thành `.env` rồi cập nhật `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS` theo cấu hình MySQL của bạn. File `.env` đã được Git bỏ qua; các biến môi trường được thiết lập sẵn trên máy chủ sẽ được ưu tiên.
4. Bật Apache và MySQL trong XAMPP, sau đó mở `http://localhost/QuangTriTravel/`.
5. Để các URL như `/tours` hoạt động, bật `mod_rewrite` và cho phép `.htaccess` bằng `AllowOverride All`.

PHP cần extension `pdo_mysql`. Tài khoản đăng ký và thông tin tour được lưu trong MySQL; `database/schema.sql` tạo các bảng và thêm 17 tour mẫu.

## Các trang

- `/` — Trang chủ
- `/tours` — Danh sách tour và tìm kiếm
- `/tours/{slug}` — Chi tiết tour
- `/account` — Tài khoản
- `/register` — Đăng ký
- `/login` — Đăng nhập
