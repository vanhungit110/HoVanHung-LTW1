<?php require __DIR__ . "/includes/header.php"; ?>

<!-- Main Content -->
<main class="container my-5">
    <!-- Hero Section -->
    <section class="hero-section p-5 mb-5 shadow-sm">
        <h1 class="display-5 fw-bold">Chào mừng đến với Website PHP</h1>
        <p class="col-md-8 fs-5">
            Đây là bài thực hành Lab 03 môn Lập trình Web 1. Nội dung tập trung vào cách tổ chức mã nguồn khoa học, tách và tái sử dụng giao diện Header/Footer bằng PHP.
        </p>
        <a href="about.php" class="btn btn-light btn-lg fw-bold text-primary">Tìm hiểu thêm</a>
    </section>

    <!-- Nội dung chính -->
    <section class="mb-4">
        <h2>Giới thiệu kỹ thuật tách file</h2>
        <p>
            Việc tách riêng phần đầu trang (<code>header.php</code>) và chân trang (<code>footer.php</code>) giúp giảm thiểu sự lặp lại mã nguồn HTML trên nhiều trang khác nhau. Khi cần chỉnh sửa menu hoặc thông tin bản quyền, lập trình viên chỉ cần cập nhật tại một file duy nhất.
        </p>
    </section>

    <section class="mb-4">
        <h2>Ưu điểm của Bootstrap 5</h2>
        <p>
            Kết hợp PHP với framework Bootstrap 5 giúp xây dựng giao diện chuẩn Responsive nhanh chóng, hỗ trợ sẵn các thành phần như Navbar, Grid System, Card, Table và Form.
        </p>
    </section>
</main>

<?php require __DIR__ . "/includes/footer.php"; ?>