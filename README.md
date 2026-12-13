# Cổng thông tin sinh viên

Ứng dụng web Laravel 13 hỗ trợ sinh viên quản lý hồ sơ, đăng ký học phần và theo dõi học phí.

## Chức năng đã có

- Đăng nhập, khóa tạm sau 5 lần sai, logout và phân quyền Student/Admin/QA.
- Xem và cập nhật hồ sơ theo whitelist; đổi mật khẩu; chặn cập nhật một phần khi validation lỗi.
- Tìm lớp, đăng ký/hủy; kiểm tra giới hạn 30 tín chỉ, sĩ số, lịch học, tiên quyết và trùng đăng ký.
- Tính học phí 450.000 VND/tín chỉ và khấu trừ số dư do sinh viên đóng thừa; không áp dụng học bổng.
- Các hàm nghiệp vụ độc lập về tín chỉ, lịch học, tiên quyết và chia học phí để kiểm thử hộp đen.
- Hóa đơn, thanh toán, idempotency theo request ID và hoàn tiền.
- Dashboard quản trị, nhật ký hệ thống và chức năng khôi phục dữ liệu theo phân quyền.
- REST API dùng HTTP Basic.

## Chạy nhanh

Yêu cầu PHP 8.3+, Composer 2 và MySQL 8.4 với engine InnoDB. Cấu hình mặc định dùng tài khoản MySQL `root` không mật khẩu trên máy cục bộ.

```powershell
cd C:\laravel\KTPM\software-testing-lab
composer install
Copy-Item .env.example .env
php artisan key:generate
mysql -u root -e "CREATE DATABASE IF NOT EXISTS software_testing_lab CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
mysql -u root -e "CREATE DATABASE IF NOT EXISTS software_testing_lab_test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
php artisan migrate:fresh --seed
php artisan serve
```

Mở `http://127.0.0.1:8000`.

## Kiểm thử

```powershell
php artisan test
```

Bộ test dùng riêng database `software_testing_lab_test` và gồm ba nhóm `Unit`, `Integration`, `Feature`.

Đặc tả và cách thực hiện bài kiểm thử nằm tại `docs/DAC_TA_KIEM_THU_DON_VI_VA_TICH_HOP.md`.

## API

API dùng HTTP Basic. Giao ước đầy đủ nằm tại `docs/OpenAPI.yaml`.

```bash
curl -u <username>:<password> http://127.0.0.1:8000/api/me
curl -u <username>:<password> http://127.0.0.1:8000/api/sections
```

## Tài liệu kỹ thuật

- `docs/ARCHITECTURE.md`: kiến trúc và luồng nghiệp vụ.
- `docs/DECISIONS.md`: các quyết định kỹ thuật và giới hạn hiện tại.
- `docs/OpenAPI.yaml`: giao ước REST API.
- `docs/SRS_DANG_NHAP_VA_HO_SO_SINH_VIEN.docx`: đặc tả đăng nhập và hồ sơ sinh viên.
