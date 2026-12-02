# Lab 03 - Tổ chức mã nguồn trong PHP

## Phân biệt các lệnh nhúng file: `include`, `require`, `include_once`, `require_once`

### 1. Bảng so sánh tổng quan

| Lệnh | Khi file tồn tại | Khi file KHÔNG tồn tại | Khi nhúng cùng 1 file nhiều lần |
| :--- | :--- | :--- | :--- |
| **`include`** | Nhúng và thực thi nội dung file. | Phát sinh cảnh báo (**Warning**), chương trình **vẫn tiếp tục chạy** các dòng lệnh phía sau. | Nhúng lại toàn bộ nội dung file tương ứng với số lần gọi (dễ gây trùng lặp giao diện hoặc lỗi trùng tên hàm/biến). |
| **`require`** | Nhúng và thực thi nội dung file. | Phát sinh lỗi nghiêm trọng (**Fatal Error**), chương trình **dừng ngay lập tức** và không chạy các lệnh phía sau. | Nhúng lại toàn bộ nội dung file tương ứng với số lần gọi. |
| **`include_once`** | Nhúng và thực thi nội dung file. | Phát sinh cảnh báo (**Warning**), chương trình **vẫn tiếp tục chạy**. | Kiểm tra nếu file đã được nhúng trước đó thì **bỏ qua** (chỉ nhúng tối đa 1 lần). |
| **`require_once`** | Nhúng và thực thi nội dung file. | Phát sinh lỗi nghiêm trọng (**Fatal Error**), chương trình **dừng ngay lập tức**. | Kiểm tra nếu file đã được nhúng trước đó thì **bỏ qua** (chỉ nhúng tối đa 1 lần). |

### 2. Nhận xét và ứng dụng thực tế
- Dùng **`require`** hoặc **`require_once`** cho các thành phần bắt buộc phải có để trang web hoạt động (ví dụ: file cấu hình database, file chứa hàm dùng chung `common.php`, `header.php`, `footer.php`).
- Dùng **`_once`** (`require_once`, `include_once`) khi nhúng các file khai báo hàm (`function`) hoặc lớp (`class`) để tránh lỗi *Cannot redeclare function/class* nếu vô tình nhúng nhiều lần.
- Dùng **`include`** cho các thành phần phụ không bắt buộc (nếu thiếu cũng không làm hỏng toàn bộ trang web).