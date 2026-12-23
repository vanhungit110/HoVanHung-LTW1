
---
# Lab 5 - So sánh PDO với MySQL và SQLite

- **Giống nhau:** Dùng chung cách tạo đối tượng `new PDO($dsn, ...)`, cùng phương thức truy vấn (`query()`, `prepare()`, `execute()`, `fetchAll(PDO::FETCH_ASSOC)`), xử lý lỗi bằng `try...catch...finally` và đóng kết nối bằng cách gán `$conn = null;`.
- **Khác nhau:** MySQL cần `host`, `port`, `dbname`, `username`, `password` (`mysql:host=...;port=...;dbname=...;charset=utf8mb4`); còn SQLite chỉ cần đường dẫn file (`sqlite:...`), không cần chạy server riêng.
