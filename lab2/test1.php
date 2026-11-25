<?php
$menus = ["Trang chủ", "Tin tức", "Liên hệ", "Giới thiệu"];

$subjects = ["HTML", "CSS", "JavaScript", "PHP", "MySQL"];

$students = [
    [
        "id" => "SV001",
        "name" => "Nguyễn Văn An",
        "gender" => "Nam",
        "class" => "CNTT1"
    ],
    [
        "id" => "SV002",
        "name" => "Trần Thị Bình",
        "gender" => "Nữ",
        "class" => "CNTT2"
    ],
    [
        "id" => "SV003",
        "name" => "Lê Văn Cường",
        "gender" => "Nam",
        "class" => "CNTT1"
    ],
    [
        "id" => "SV004",
        "name" => "Phạm Thị Dung",
        "gender" => "Nữ",
        "class" => "CNTT3"
    ]
];

$faculties = [
    "Công nghệ thông tin",
    "Quản trị kinh doanh",
    "Kế toán",
    "Ngôn ngữ Anh"
];

$classes = [
    "A1" => "CNTT1",
    "A2" => "CNTT2",
    "A3" => "CNTT3",
    "A4" => "CNTT4"
];

$genders = ["Nam", "Nữ", "Khác"];

$hobbies = [
    "LT" => "Lập trình",
    "DS" => "Đọc sách",
    "AN" => "Âm nhạc",
    "DL" => "Du lịch",
    "TT" => "Thể thao"
];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test 1 - Lab 2</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            padding: 20px;
            background-color: #f8f9fa;
            color: #333;
        }

        nav {
            background: rgb(4, 40, 94);
            margin-bottom: 30px;
            border-radius: 6px;
            overflow: hidden;
        }

        nav ul {
            list-style: none;
            display: flex;
        }

        nav li {
            flex: 1;
        }

        nav a {
            color: white;
            text-decoration: none;
            font-weight: bold;
            display: block;
            padding: 15px;
            text-align: center;
            transition: background 0.3s;
        }

        nav ul li:hover {
            background: #084298;
        }

        .s1 {
            max-width: 500px;
            margin: 0 auto 35px auto;
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.15);
        }

        .s1 h3 {
            text-align: center;
            color: #0d6efd;
            margin-bottom: 15px;
        }

        .s1 ul {
            list-style: none;
        }

        .s1 li {
            padding: 12px;
            margin-bottom: 10px;
            background: #e7f1ff;
            border-left: 5px solid #0d6efd;
            border-radius: 5px;
            transition: 0.3s;
            cursor: pointer;
        }

        .s1 li:hover {
            background: #cfe2ff;
            transform: translateX(5px);
        }

        .s1 .total-count {
            text-align: right;
            font-weight: bold;
            color: #084298;
            margin-top: 10px;
            font-size: 14px;
        }

        .s2 {
            max-width: 900px;
            margin: 0 auto 35px auto;
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.15);
        }

        .s2 h3 {
            margin-bottom: 15px;
            color: #0d6efd;
        }

        .s2 table {
            width: 100%;
            border-collapse: collapse;
        }

        .s2 th,
        .s2 td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: center;
        }

        .s2 th {
            background-color: #0d6efd;
            color: white;
        }

        .s2 tbody tr:nth-child(odd) {
            background-color: #f5f6f7;
        }

        .s2 tbody tr:hover {
            background-color: #d9e7fa;
        }

        .s3 {
            max-width: 600px;
            margin: 0 auto 40px auto;
            background: #fff;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.15);
        }

        .s3 h3 {
            text-align: center;
            color: #0d6efd;
            margin-bottom: 20px;
        }

        .s3 form > div {
            margin-bottom: 15px;
        }

        .s3 .form-label {
            display: block;
            font-weight: bold;
            margin-bottom: 6px;
        }

        .s3 input[type="text"],
        .s3 select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 14px;
        }

        .s3 .option-group {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
        }

        .s3 .option-group label {
            display: flex;
            align-items: center;
            gap: 5px;
            cursor: pointer;
        }

        .s3 .btn-group {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }

        .s3 button {
            flex: 1;
            padding: 10px 15px;
            border: none;
            border-radius: 5px;
            font-weight: bold;
            font-size: 15px;
            cursor: pointer;
            transition: opacity 0.2s;
        }

        .s3 button[type="submit"] {
            background-color: #0d6efd;
            color: #fff;
        }

        .s3 button[type="reset"] {
            background-color: #6c757d;
            color: #fff;
        }

        .s3 button:hover {
            opacity: 0.9;
        }
    </style>
</head>
<body>

    <nav>
        <ul>
            <?php foreach ($menus as $menu) { ?>
                <li>
                    <a href="#"><?= $menu ?></a>
                </li>
            <?php } ?>
        </ul>
    </nav>

    <section class="s1">
        <h3>Danh sách ngôn ngữ sử dụng trong môn học</h3>
        <ul>
            <?php foreach ($subjects as $subject) { ?>
                <li><?= $subject ?></li>
            <?php } ?>
        </ul>
        <p class="total-count">Tổng số môn học: <?= count($subjects) ?></p>
    </section>

    <section class="s2">
        <h3>Danh sách sinh viên</h3>
        <table>
            <thead>
                <tr>
                    <th>STT</th>
                    <th>Mã sinh viên</th>
                    <th>Họ và tên</th>
                    <th>Giới tính</th>
                    <th>Lớp</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($students as $index => $student) { ?>
                    <tr>
                        <td><?= $index + 1 ?></td>
                        <td><?= $student["id"] ?></td>
                        <td><?= $student["name"] ?></td>
                        <td><?= $student["gender"] ?></td>
                        <td><?= $student["class"] ?></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </section>

    <section class="s3">
        <h3>ĐĂNG KÝ THÔNG TIN SINH VIÊN</h3>
        <form action="#" method="post">
            <div>
                <label class="form-label" for="fullname">Họ và tên</label>
                <input type="text" id="fullname" name="fullname" placeholder="Nhập họ và tên sinh viên" required>
            </div>

            <div>
                <label class="form-label" for="faculty">Khoa</label>
                <select id="faculty" name="faculty">
                    <?php foreach ($faculties as $faculty) { ?>
                        <option value="<?= $faculty ?>"><?= $faculty ?></option>
                    <?php } ?>
                </select>
            </div>

            <div>
                <label class="form-label" for="class">Lớp</label>
                <select id="class" name="class">
                    <?php foreach ($classes as $key => $class) { ?>
                        <option value="<?= $key ?>"><?= $class ?></option>
                    <?php } ?>
                </select>
            </div>

            <div>
                <label class="form-label">Giới tính</label>
                <div class="option-group">
                    <?php foreach ($genders as $index => $gender) { ?>
                        <label>
                            <input type="radio" name="gender" value="<?= $gender ?>" <?= $index === 0 ? "checked" : "" ?>>
                            <?= $gender ?>
                        </label>
                    <?php } ?>
                </div>
            </div>

            <div>
                <label class="form-label">Sở thích</label>
                <div class="option-group">
                    <?php foreach ($hobbies as $key => $hobby) { ?>
                        <label>
                            <input type="checkbox" name="hobbies[]" value="<?= $key ?>">
                            <?= $hobby ?>
                        </label>
                    <?php } ?>
                </div>
            </div>

            <div class="btn-group">
                <button type="submit">Đăng ký</button>
                <button type="reset">Làm mới</button>
            </div>
        </form>
    </section>

</body>
</html>