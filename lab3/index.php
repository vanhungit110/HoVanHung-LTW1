<?php
require __DIR__ . "/includes/header.php";
require_once __DIR__ . "/functions/common.php";

// Danh sách Laptop (10 sản phẩm)
$products_C1 = [
    ["id" => "LT001", "proname" => "Dell Inspiron 15", "quantity" => 10, "price" => 16500000],
    ["id" => "LT002", "proname" => "HP Pavilion 14", "quantity" => 8, "price" => 17200000],
    ["id" => "LT003", "proname" => "Asus Vivobook 15", "quantity" => 12, "price" => 14900000],
    ["id" => "LT004", "proname" => "Lenovo IdeaPad Slim 5", "quantity" => 7, "price" => 18500000],
    ["id" => "LT005", "proname" => "Acer Aspire 7 Gaming", "quantity" => 5, "price" => 19200000],
    ["id" => "LT006", "proname" => "MacBook Air M1", "quantity" => 6, "price" => 18900000],
    ["id" => "LT007", "proname" => "MSI Modern 14", "quantity" => 9, "price" => 13500000],
    ["id" => "LT008", "proname" => "Dell Vostro 3520", "quantity" => 11, "price" => 15800000],
    ["id" => "LT009", "proname" => "HP Victus 15", "quantity" => 4, "price" => 21500000],
    ["id" => "LT010", "proname" => "Asus TUF Gaming F15", "quantity" => 6, "price" => 22900000]
];

// Danh sách Phụ kiện máy tính (10 sản phẩm)
$products_C2 = [
    ["id" => "PK001", "proname" => "Chuột Logitech M331", "quantity" => 30, "price" => 320000],
    ["id" => "PK002", "proname" => "Bàn phím DareU EK87", "quantity" => 20, "price" => 690000],
    ["id" => "PK003", "proname" => "Tai nghe HyperX Cloud Stinger", "quantity" => 15, "price" => 950000],
    ["id" => "PK004", "proname" => "Lót chuột Logitech G240", "quantity" => 40, "price" => 250000],
    ["id" => "PK005", "proname" => "Webcam Logitech C270", "quantity" => 12, "price" => 550000],
    ["id" => "PK006", "proname" => "USB Kingston 64GB 3.2", "quantity" => 50, "price" => 180000],
    ["id" => "PK007", "proname" => "Ổ cứng SSD Samsung 500GB", "quantity" => 18, "price" => 1250000],
    ["id" => "PK008", "proname" => "Đế tản nhiệt Cooler Master", "quantity" => 25, "price" => 420000],
    ["id" => "PK009", "proname" => "Hub chuyển đổi Type-C Ugreen", "quantity" => 22, "price" => 490000],
    ["id" => "PK010", "proname" => "Balo Laptop chống sốc 15.6 inch", "quantity" => 16, "price" => 380000]
];
?>

<!-- Main Content -->
<main class="container my-5">
    <!-- Bảng 1: Sử dụng định dạng mặc định (VD: 16.500.000 đ) -->
    <section class="mb-5">
        <?php showProductTable($products_C1, "Danh sách Laptop"); ?>
    </section>

    <!-- Bảng 2: Sử dụng đơn vị VNĐ và 2 chữ số thập phân (VD: 320.000,00 VNĐ) -->
    <section class="mb-5">
        <?php showProductTable($products_C2, "Danh sách Phụ kiện máy tính", "VNĐ", 2); ?>
    </section>

    <section class="mb-5">
        <h2>Giới thiệu kỹ thuật tách hàm trong PHP</h2>
        <p>
            Các hàm xử lý định dạng tiền tệ, tính tổng số lượng, tổng giá nhập và render bảng HTML được gom vào file <code>functions/common.php</code> giúp code ở trang hiển thị gọn gàng và dễ bảo trì.
        </p>
    </section>
</main>

<?php require __DIR__ . "/includes/footer.php"; ?>