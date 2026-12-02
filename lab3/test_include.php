<?php
echo "<h3>1. Thử nghiệm include_once & require_once (nhúng nhiều lần)</h3>";
// Chỉ hiển thị 1 lần duy nhất dù gọi 2 lần
include_once __DIR__ . "/includes/header.php";
include_once __DIR__ . "/includes/header.php";

echo "<div class='container my-4'>";
echo "<h3>2. Thử nghiệm nhúng file KHÔNG tồn tại</h3>";

// include file không tồn tại: Báo lỗi Warning nhưng code bên dưới VẪN CHẠY tiếp
include __DIR__ . "/includes/file_khong_ton_tai.php";
echo "<p class='text-success'>Dòng này VẪN HIỂN THỊ sau khi lệnh include bị lỗi.</p>";

// require file không tồn tại: Báo lỗi Fatal Error và DỪNG TOÀN BỘ chương trình ngay lập tức
require __DIR__ . "/includes/file_khong_ton_tai.php";
echo "<p class='text-danger'>Dòng này KHÔNG BAO GIỜ chạy được vì require đã dừng chương trình.</p>";
echo "</div>";
?>