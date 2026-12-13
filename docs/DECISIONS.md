# Quyết định triển khai

## Quyết định đã khóa

1. Laravel 13, PHP 8.3, Blade và CSS thuần được dùng để giảm phụ thuộc frontend và đơn giản hóa việc triển khai.
2. Toàn bộ hệ thống và bộ kiểm thử dùng MySQL 8.4/InnoDB. Database kiểm thử được tách khỏi database website.
3. UI dùng session auth. API nội bộ dùng HTTP Basic theo `username`; cần thay bằng token auth khi mở API ra bên ngoài.
4. Một invoice cho mỗi Student–Term. Invoice `paid/refunded` không bị ghi đè bởi việc đồng bộ học phí.
5. Dịch vụ thanh toán xử lý các kết quả `success`, `failure`, `timeout`; request ID giống nhau trả lại giao dịch cũ, khác payload trả 409.
6. Refund MVP là hoàn toàn bộ, tối đa một lần.
7. Tài khoản được phân quyền có thể khôi phục dữ liệu ban đầu và sẽ bị đăng xuất sau thao tác.
8. Giới hạn đăng ký là 30 tín chỉ mỗi học kỳ. Học phí không xét học bổng; tổng phải đóng bằng học phí tín chỉ trừ số dư do sinh viên đã đóng thừa.
9. Các quy tắc tín chỉ, trùng lịch, tiên quyết và phép tính tài chính được tách thành hàm nghiệp vụ có hợp đồng công khai để kiểm thử hộp đen.

## Giới hạn cần hoàn thiện trước khi triển khai thực tế

- Thêm bảng adjustment riêng cho trường hợp hủy lớp sau khi hóa đơn đã Paid.
- Thay HTTP Basic bằng token auth nếu API được mở ra ngoài mạng nội bộ.
- Bổ sung khóa unique có điều kiện/generation column trên MySQL và test concurrency bằng hai process thật.
- Bổ sung OTP email, avatar, audit thay đổi hồ sơ và performance suite (các yêu cầu Should).
- Cấu hình GitHub Actions, kiểm thử trình duyệt và quy trình phát hành tự động.
