# Đặc tả chức năng đăng nhập và hồ sơ sinh viên

## 1. Phạm vi

Tài liệu mô tả yêu cầu chức năng cho đăng nhập, xem hồ sơ và cập nhật thông tin cá nhân của sinh viên.

## 2. Yêu cầu chức năng

### AUTH-01 — Đăng nhập

Người dùng có tài khoản đang hoạt động phải đăng nhập được khi tên đăng nhập và mật khẩu đều đúng. Khi một trong hai thông tin sai, hệ thống phải từ chối đăng nhập và hiển thị cùng một thông báo chung, không cho biết tài khoản có tồn tại hay không.

### AUTH-02 — Giới hạn đăng nhập sai

Hệ thống phải khóa tạm tài khoản ngay tại lần nhập sai thứ 5 liên tiếp. Thời gian khóa là 15 phút. Trong thời gian khóa, mật khẩu đúng cũng không tạo phiên đăng nhập. Đăng nhập đúng trước khi đạt giới hạn phải đặt lại bộ đếm sai.

### AUTH-03 — Đổi mật khẩu

Sinh viên phải nhập đúng mật khẩu hiện tại trước khi đổi mật khẩu. Mật khẩu mới phải có từ 8 đến 64 ký tự, chứa chữ và số, đồng thời phải khác mật khẩu hiện tại.

### PROF-01 — Xem hồ sơ

Sau khi đăng nhập, sinh viên phải xem được mã sinh viên, họ tên, ngày sinh, khoa, khóa học, email, số điện thoại, địa chỉ và số dư học phí của chính mình.

### PROF-02 — Trường chỉ đọc

Mã sinh viên, họ tên, ngày sinh, khoa, khóa học và số dư học phí là dữ liệu chỉ đọc. Sinh viên không được thay đổi các trường này qua chức năng cập nhật hồ sơ.

### PROF-03 — Cập nhật thông tin liên hệ

Sinh viên chỉ được cập nhật email, số điện thoại và địa chỉ. Sau khi lưu thành công, tải lại trang phải hiển thị đúng dữ liệu mới.

### PROF-04 — Quy tắc số điện thoại

Số điện thoại được phép để trống. Khi có giá trị, số điện thoại phải có đúng 10 chữ số và bắt đầu bằng `0`. Dữ liệu 9 chữ số, 11 chữ số, chứa chữ hoặc không bắt đầu bằng `0` phải bị từ chối.

### PROF-05 — Quy tắc email

Email phải đúng định dạng, không dài quá 254 ký tự và phải duy nhất không phân biệt chữ hoa, chữ thường. Khi email không hợp lệ hoặc đã tồn tại, hệ thống phải từ chối cập nhật.

### PROF-06 — Tính nguyên tử khi cập nhật

Một lần lưu hồ sơ phải được xử lý nguyên tử. Nếu bất kỳ trường nào không hợp lệ, không trường nào trong cùng yêu cầu được phép thay đổi. Hệ thống phải hiển thị lỗi và giữ nguyên dữ liệu trước khi gửi biểu mẫu.
