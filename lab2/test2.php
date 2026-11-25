<?php
$navMenus = [
    ["title" => "Trang chủ", "href" => "#"],
    ["title" => "Sản phẩm", "href" => "#products"],
    ["title" => "Thương hiệu", "href" => "#brands"],
    ["title" => "Nhận báo giá", "href" => "#quote"],
    ["title" => "Liên hệ", "href" => "#footer"]
];

$defaultImage = "images/default-product.jpg";
$products = [
    ["name" => "iPhone 16 Pro Max 256GB", "price" => 34990000, "image" => $defaultImage],
    ["name" => "Samsung Galaxy S25 Ultra", "price" => 31990000, "image" => $defaultImage],
    ["name" => "MacBook Air M3 13 inch", "price" => 27490000, "image" => $defaultImage],
    ["name" => "Laptop Dell XPS 13 9340", "price" => 42500000, "image" => $defaultImage],
    ["name" => "Laptop Asus ROG Strix G16", "price" => 35900000, "image" => $defaultImage],
    ["name" => "Tai nghe Sony WH-1000XM5", "price" => 7990000, "image" => $defaultImage],
    ["name" => "Màn hình LG UltraGear 27 inch", "price" => 6850000, "image" => $defaultImage],
    ["name" => "iPad Air M2 11 inch WiFi", "price" => 16990000, "image" => $defaultImage]
];

$brands = [
    ["name" => "Apple", "slogan" => "Think Different"],
    ["name" => "Samsung", "slogan" => "Do What You Can't"],
    ["name" => "Dell", "slogan" => "Purely You"],
    ["name" => "Asus", "slogan" => "In Search of Incredible"],
    ["name" => "Sony", "slogan" => "Be Moved"],
    ["name" => "LG", "slogan" => "Life's Good"]
];

$categories = [
    "phone" => "Điện thoại thông minh",
    "laptop" => "Laptop văn phòng & Gaming",
    "tablet" => "Máy tính bảng",
    "accessory" => "Phụ kiện & Màn hình"
];

$quoteMethods = [
    "email" => "Qua Email",
    "phone" => "Gọi điện thoại trực tiếp",
    "zalo" => "Nhắn tin qua Zalo"
];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TechStore - Trang giới thiệu sản phẩm</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            scroll-behavior: smooth;
        }

        .hero-banner {
            background: linear-gradient(135deg, #04285e 0%, #0d6efd 100%);
            color: #fff;
            padding: 60px 0;
        }

        .hero-banner img {
            max-height: 280px;
            object-fit: cover;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.25);
        }

        .product-card {
            border: none;
            border-radius: 10px;
            overflow: hidden;
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }

        .product-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.12);
        }

        .product-card img {
            height: 200px;
            object-fit: cover;
            background-color: #e9ecef;
        }

        .product-price {
            color: #dc3545;
            font-size: 1.1rem;
            font-weight: 700;
        }

        .brand-card {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 20px 15px;
            text-align: center;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .brand-card:hover {
            background: #0d6efd;
            color: #fff;
            border-color: #0d6efd;
            transform: translateY(-4px);
            box-shadow: 0 8px 18px rgba(13, 110, 253, 0.25);
        }

        .brand-card:hover .brand-slogan {
            color: #dbeafe;
        }

        .brand-logo-circle {
            width: 52px;
            height: 52px;
            margin: 0 auto 10px auto;
            border-radius: 50%;
            background: #e7f1ff;
            color: #0d6efd;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 1.25rem;
        }

        .brand-slogan {
            font-size: 0.8rem;
            color: #6c757d;
            transition: color 0.3s ease;
        }

        footer {
            background-color: #04285e;
            color: #e2e8f0;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="#">
                <span class="badge bg-primary fs-6">TS</span>
                <span>TechStore</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNavbar">
                <ul class="navbar-nav ms-auto">
                    <?php foreach ($navMenus as $item) { ?>
                        <li class="nav-item">
                            <a class="nav-link px-3" href="<?= $item['href'] ?>"><?= $item['title'] ?></a>
                        </li>
                    <?php } ?>
                </ul>
            </div>
        </div>
    </nav>

    <section class="hero-banner">
        <div class="container">
            <div class="row align-items-center g-4">
                <div class="col-lg-7">
                    <h1 class="display-5 fw-bold mb-3">TechStore – Thế Giới Công Nghệ Chính Hãng</h1>
                    <p class="lead mb-4">
                        Chuyên cung cấp điện thoại, laptop, máy tính bảng và phụ kiện công nghệ cao cấp với mức giá cạnh tranh cùng chính sách bảo hành uy tín toàn quốc.
                    </p>
                    <a href="#products" class="btn btn-light btn-lg fw-semibold text-primary">Khám phá sản phẩm</a>
                </div>
                <div class="col-lg-5 text-center">
                    <img
                        src="https://images.unsplash.com/photo-1519389950473-47ba0277781c?auto=format&fit=crop&w=800&q=80"
                        alt="Banner TechStore"
                        class="img-fluid"
                    >
                </div>
            </div>
        </div>
    </section>

    <section id="products" class="py-5">
        <div class="container">
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
                <h2 class="fw-bold text-primary mb-0">Danh sách sản phẩm</h2>
                <span class="badge bg-primary fs-6">Tổng số sản phẩm: <?= count($products) ?></span>
            </div>

            <div class="row g-4">
                <?php foreach ($products as $product) { ?>
                    <div class="col-12 col-md-6 col-lg-3">
                        <div class="card h-100 shadow-sm product-card">
                            <img
                                src="<?= $product['image'] ?>"
                                class="card-img-top"
                                alt="<?= $product['name'] ?>"
                                onerror="this.onerror=null; this.src='https://placehold.co/400x300/e7f1ff/0d6efd?text=TechStore+Product';"
                            >
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title fs-6 fw-bold"><?= $product['name'] ?></h5>
                                <p class="product-price mb-3">
                                    <?= number_format($product['price'], 0, ',', '.') ?> đ
                                </p>
                                <div class="mt-auto d-flex gap-2">
                                    <a href="#" class="btn btn-outline-primary btn-sm flex-fill">Xem chi tiết</a>
                                    <a href="#" class="btn btn-primary btn-sm flex-fill">Mua ngay</a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php } ?>
            </div>
        </div>
    </section>

    <section id="brands" class="py-5 bg-white">
        <div class="container">
            <h2 class="fw-bold text-center text-primary mb-4">Thương hiệu nổi bật</h2>
            <div class="row g-3">
                <?php foreach ($brands as $brand) { ?>
                    <div class="col-6 col-md-4 col-lg-2">
                        <div class="brand-card h-100">
                            <div class="brand-logo-circle">
                                <?= strtoupper(substr($brand['name'], 0, 1)) ?>
                            </div>
                            <h6 class="fw-bold mb-1"><?= $brand['name'] ?></h6>
                            <div class="brand-slogan"><?= $brand['slogan'] ?></div>
                        </div>
                    </div>
                <?php } ?>
            </div>
        </div>
    </section>

    <section id="quote" class="py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm p-4">
                        <h2 class="fw-bold text-center text-primary mb-4">Đăng ký nhận báo giá</h2>
                        <form action="#" method="post">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="customerName" class="form-label fw-semibold">Họ và tên</label>
                                    <input type="text" class="form-control" id="customerName" name="fullname" placeholder="Nguyễn Văn A" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="customerEmail" class="form-label fw-semibold">Email</label>
                                    <input type="email" class="form-control" id="customerEmail" name="email" placeholder="example@gmail.com" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="customerPhone" class="form-label fw-semibold">Số điện thoại</label>
                                    <input type="tel" class="form-control" id="customerPhone" name="phone" placeholder="0901 234 567" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="productCategory" class="form-label fw-semibold">Danh mục sản phẩm quan tâm</label>
                                    <select class="form-select" id="productCategory" name="category">
                                        <?php foreach ($categories as $key => $catName) { ?>
                                            <option value="<?= $key ?>"><?= $catName ?></option>
                                        <?php } ?>
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-semibold d-block">Hình thức nhận báo giá</label>
                                    <div class="d-flex flex-wrap gap-4">
                                        <?php
                                        $isFirst = true;
                                        foreach ($quoteMethods as $key => $label) {
                                        ?>
                                            <div class="form-check">
                                                <input
                                                    class="form-check-input"
                                                    type="radio"
                                                    name="quote_method"
                                                    id="method_<?= $key ?>"
                                                    value="<?= $key ?>"
                                                    <?= $isFirst ? "checked" : "" ?>
                                                >
                                                <label class="form-check-label" for="method_<?= $key ?>">
                                                    <?= $label ?>
                                                </label>
                                            </div>
                                        <?php
                                            $isFirst = false;
                                        }
                                        ?>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <label for="requestNote" class="form-label fw-semibold">Nội dung yêu cầu</label>
                                    <textarea class="form-control" id="requestNote" name="note" rows="4" placeholder="Nhập tên sản phẩm, số lượng hoặc yêu cầu chi tiết..."></textarea>
                                </div>
                                <div class="col-12 d-flex justify-content-end gap-2 mt-3">
                                    <button type="reset" class="btn btn-secondary px-4">Làm mới</button>
                                    <button type="submit" class="btn btn-primary px-4">Gửi yêu cầu</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer id="footer" class="py-4">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-6">
                    <h5 class="fw-bold text-white">Cửa hàng công nghệ TechStore</h5>
                    <p class="mb-1 small">Hệ thống phân phối thiết bị điện tử chính hãng, giao hàng toàn quốc.</p>
                    <p class="mb-0 small">Giờ làm việc: 08:00 – 21:00 (Thứ 2 – Chủ nhật)</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <h5 class="fw-bold text-white">Thông tin liên hệ</h5>
                    <p class="mb-1 small">Địa chỉ: 123 Đường Công Nghệ, TP. Hồ Chí Minh</p>
                    <p class="mb-1 small">Hotline: 1900 1234 | Email: hotro@techstore.vn</p>
                </div>
            </div>
            <hr class="border-secondary my-3">
            <p class="text-center small mb-0">&copy; 2026 TechStore. Lab 2 - Lập trình Web 1 (PHP &amp; MySQL).</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>