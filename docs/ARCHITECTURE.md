# Kiến trúc Cổng thông tin sinh viên

## Mục đích

Hệ thống cung cấp các chức năng học vụ qua giao diện web và REST API, với nghiệp vụ được tổ chức thành các dịch vụ độc lập và lưu trữ trong cơ sở dữ liệu quan hệ.

## Cấu trúc

```text
Blade UI / REST API
        |
Controllers + validation + ownership checks
        |
RegistrationService / InvoiceService / PaymentService / Integration services
        |
CreditLoadPolicy / ScheduleConflictChecker / PrerequisiteChecker / Calculators
        |
Eloquent models + transaction + database constraints
        |
MySQL 8.4 / InnoDB
```

Controller chỉ điều phối request/response. Các hàm nghiệp vụ độc lập cung cấp hợp đồng đầu vào/đầu ra để kiểm thử đơn vị hộp đen. Service tích hợp phối hợp các hàm và provider; provider có thể được thay bằng stub khi kiểm thử tích hợp. `DomainRuleException` mang mã lỗi, HTTP status và chi tiết để UI và API dùng cùng một quy ước phản hồi.

## Module

- Authentication: đăng nhập, giới hạn lần sai, session và vai trò.
- Profile: trường readonly và whitelist email/phone/address.
- Catalog/Registration: học kỳ, lớp, giới hạn 30 tín chỉ, capacity, schedule, prerequisite.
- Billing: học phí theo tín chỉ khấu trừ số dư do sinh viên đóng thừa, chia đợt, invoice snapshot, payment và refund.
- Administration: dữ liệu khởi tạo, dashboard quản trị và nhật ký hệ thống.

## Dữ liệu và thời gian

Timestamp lưu UTC; giao diện chuyển sang `Asia/Ho_Chi_Minh`. Dữ liệu khởi tạo dùng học kỳ `HK1-2026`, mở từ 01/10/2026 đến trước 01/02/2027. Website dùng database `software_testing_lab`; kiểm thử dùng database MySQL tách biệt `software_testing_lab_test`.

## Ranh giới bảo mật

Sinh viên chỉ được truy cập hồ sơ, đăng ký, hóa đơn và thanh toán gắn với tài khoản hiện tại. Chức năng khôi phục dữ liệu yêu cầu vai trò được cấp quyền và chỉ chạy trong các môi trường cho phép.
