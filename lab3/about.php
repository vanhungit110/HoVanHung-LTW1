<?php require __DIR__ . "/includes/header.php"; ?>

<!-- Main Content -->
<main class="container my-5">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h3 class="mb-0">Giới thiệu về Website</h3>
        </div>
        <div class="card-body">
            <h5 class="card-title">Mục tiêu thực hành Lab 03</h5>
            <p class="card-text">
                Trang <strong>about.php</strong> này được tạo ra để kiểm chứng khả năng tái sử dụng giao diện của <code>header.php</code> và <code>footer.php</code>.
            </p>
            <ul>
                <li>Không cần viết lại thẻ <code>&lt;head&gt;</code>, link CSS hay thanh Navbar.</li>
                <li>Không cần viết lại phần Footer hay nhúng lại file JavaScript.</li>
                <li>Khi thay đổi nội dung ở <code>header.php</code> hoặc <code>footer.php</code>, cả <strong>index.php</strong> và <strong>about.php</strong> đều tự động cập nhật theo.</li>
            </ul>
            <a href="index.php" class="btn btn-secondary">Quay lại Trang chủ</a>
        </div>
    </div>
</main>

<?php require __DIR__ . "/includes/footer.php"; ?>