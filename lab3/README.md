# Lab 03 - Tổ chức mã nguồn trong PHP

## Phân biệt `include`, `require`, `include_once`, `require_once`

| Lệnh | File không tồn tại | Nhúng nhiều lần |
| :--- | :--- | :--- |
| **`include`** | Báo **Warning**, code bên dưới vẫn chạy tiếp. | Nhúng lặp lại nhiều lần (dễ trùng giao diện/lỗi code). |
| **`require`** | Báo **Fatal Error**, dừng chương trình ngay lập tức. | Nhúng lặp lại nhiều lần. |
| **`include_once`** | Báo **Warning**, code bên dưới vẫn chạy tiếp. | Chỉ nhúng tối đa **1 lần**, gọi thêm sẽ bỏ qua. |
| **`require_once`** | Báo **Fatal Error**, dừng chương trình ngay lập tức. | Chỉ nhúng tối đa **1 lần**, gọi thêm sẽ bỏ qua. |

**Nhận xét nhanh:**
- Dùng **`require` / `require_once`** cho các file quan trọng (giao diện `header/footer`, kết nối DB, file chứa hàm/class) để tránh chạy tiếp khi thiếu file.
- Ưu tiên **`_once`** khi nhúng file chứa `function` hoặc `class` để không bị lỗi khai báo trùng.
- Dùng **`include`** cho các thành phần phụ, thiếu cũng không làm sập trang[cite: 5].
## Câu C - Thực hành Function trong PHP

- **Mục đích và lợi ích của Function:** Đóng gói một khối lệnh thực hiện chức năng cụ thể để tái sử dụng nhiều lần, giúp code gọn gàng, dễ đọc, dễ bảo trì và hạn chế lặp code.
- **Các loại Function đã sử dụng:**
  - *Hàm có sẵn của PHP (Built-in functions):* `number_format()`.
  - *Hàm tự định nghĩa (User-defined functions):* `formatPrice()`, `getTotalQuantity()`, `getTotalPrice()`, `showProductTable()`.
- **Phân biệt Parameter và Argument:**
  - *Parameter (Tham số):* Biến khai báo trong định nghĩa hàm (VD: `$price`, `$currency`).
  - *Argument (Đối số):* Giá trị thực tế truyền vào khi gọi hàm (VD: `320000`, `"VNĐ"`).
- **Hàm sử dụng tham số mặc định:** `formatPrice($price, $currency = "đ", $decimals = 0)` và `showProductTable($products, $tableTitle, $currency = "đ", $decimals = 0)`.
- **Phân biệt `return` và `echo`:**
  - `return`: Trả về giá trị từ hàm để gán biến hoặc tính toán tiếp, đồng thời kết thúc hàm.
  - `echo`: Xuất trực tiếp chuỗi/HTML ra màn hình trình duyệt, không trả về giá trị để tính toán.
- **Lợi ích của việc tổ chức hàm dùng chung trong file riêng (`common.php`):** Tách biệt phần xử lý logic và giao diện, dễ quản lý và chỉ cần nhúng (`require_once`) ở bất kỳ trang nào cần dùng. 
## Câu D - Thực hành Class & Object trong PHP

- **Khi nào dùng Function, khi nào dùng Class và Object:**
  - *Function:* Dùng cho các tác vụ xử lý độc lập, đơn giản (định dạng tiền, tính tổng, xử lý chuỗi).
  - *Class & Object:* Dùng khi cần mô hình hóa các thực thể có dữ liệu (thuộc tính) và hành vi (phương thức) gắn liền với nhau (như Sinh viên, Sản phẩm, Đơn hàng).
- **Ý nghĩa từ khóa `$this`:** Đại diện cho chính đối tượng hiện tại đang gọi phương thức, dùng để truy cập các thuộc tính và phương thức bên trong nội bộ lớp đó.
- **Ý nghĩa toán tử mũi tên (`->`):** Dùng để truy xuất thuộc tính hoặc gọi phương thức của một đối tượng (VD: `$student->showInfo()`).
- **Lợi ích của tái sử dụng phương thức (Method Reuse):** Tránh viết lặp lại logic tính toán (như `getRank()` gọi lại `getAverage()`, `showInfo()` gọi lại `getTotalScore()`), giúp dễ bảo trì và cập nhật công thức tại một nơi duy nhất.