<?php
require_once __DIR__ . "/../models/Student.php";

$host = "localhost";
$port = 3306;
$database = "hovanhung_mydb1";
$username = "root";
$password = "";

$keyword = trim($_GET["keyword"] ?? "");
$students = [];
$error = "";
$stmt = null;
$conn = null;

try {
    $dsn = "mysql:host=$host;port=$port;dbname=$database;charset=utf8mb4";
    $conn = new PDO($dsn, $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if ($keyword !== "") {
        $sql = "SELECT * FROM students WHERE fullname LIKE :keyword ORDER BY id DESC";
        $stmt = $conn->prepare($sql);
        $stmt->execute(["keyword" => "%" . $keyword . "%"]);
    } else {
        $sql = "SELECT * FROM students ORDER BY id DESC";
        $stmt = $conn->query($sql);
    }

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $s = new Student($row["studentcode"], $row["fullname"], $row["phone"], $row["gender"]);
        $s->id = (int)$row["id"];
        $s->createdAt = $row["created_at"];
        $students[] = $s;
    }
} catch (PDOException $e) {
    $error = "Lỗi: " . $e->getMessage();
} finally {
    $stmt = null;
    $conn = null;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Tìm kiếm sinh viên - PDO</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container my-4">
    <h3 class="mb-3">DANH SÁCH SINH VIÊN</h3>

    <form method="get" class="d-flex gap-2 mb-3">
        <input type="text" name="keyword" class="form-control" placeholder="Nhập họ tên cần tìm..." value="<?= htmlspecialchars($keyword) ?>">
        <button type="submit" class="btn btn-primary text-nowrap">Tìm kiếm</button>
    </form>

    <?php if ($error !== ""): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <p>Tìm thấy <strong><?= count($students) ?></strong> sinh viên</p>

    <table class="table table-bordered table-hover bg-white">
        <thead class="table-light">
            <tr>
                <th>STT</th>
                <th>Mã SV</th>
                <th>Họ tên</th>
                <th>Điện thoại</th>
                <th>Giới tính</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($students as $i => $sv): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><?= htmlspecialchars($sv->studentCode) ?></td>
                    <td><?= htmlspecialchars($sv->fullName) ?></td>
                    <td><?= htmlspecialchars($sv->phone ?? "") ?></td>
                    <td><?= htmlspecialchars($sv->gender) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
</html>
