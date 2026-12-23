<?php
require_once __DIR__ . "/../models/Student.php";

$host = "localhost";
$port = 3306;
$database = "hovanhung_mydb1";
$username = "root";
$password = "";

$keyword = trim($_GET["keyword"] ?? "");
$editId = isset($_GET["edit_id"]) ? (int)$_GET["edit_id"] : 0;
$editStudent = null;
$students = [];
$msg = "";
$error = "";
$conn = null;
$stmt = null;

try {
    $dsn = "mysql:host=$host;port=$port;dbname=$database;charset=utf8mb4";
    $conn = new PDO($dsn, $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $action = $_POST["action"] ?? "";

        if ($action === "add") {
            $sv = new Student(
                trim($_POST["studentCode"] ?? ""),
                trim($_POST["fullName"] ?? ""),
                trim($_POST["phone"] ?? "") ?: null,
                $_POST["gender"] ?? "Nam"
            );
            $stmt = $conn->prepare("INSERT INTO students (studentcode, fullname, phone, gender) VALUES (:code, :name, :phone, :gender)");
            $stmt->execute([
                "code" => $sv->studentCode,
                "name" => $sv->fullName,
                "phone" => $sv->phone,
                "gender" => $sv->gender
            ]);
            $msg = "Thêm sinh viên thành công!";
        } elseif ($action === "update") {
            $stmt = $conn->prepare("UPDATE students SET studentcode = :code, fullname = :name, phone = :phone, gender = :gender WHERE id = :id");
            $stmt->execute([
                "code" => trim($_POST["studentCode"] ?? ""),
                "name" => trim($_POST["fullName"] ?? ""),
                "phone" => trim($_POST["phone"] ?? "") ?: null,
                "gender" => $_POST["gender"] ?? "Nam",
                "id" => (int)($_POST["id"] ?? 0)
            ]);
            $msg = "Cập nhật sinh viên thành công!";
            $editId = 0;
        } elseif ($action === "delete") {
            $stmt = $conn->prepare("DELETE FROM students WHERE id = :id");
            $stmt->execute(["id" => (int)($_POST["id"] ?? 0)]);
            $msg = "Xóa sinh viên thành công!";
        }
    }

    if ($editId > 0) {
        $stmt = $conn->prepare("SELECT * FROM students WHERE id = :id");
        $stmt->execute(["id" => $editId]);
        $r = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($r) {
            $editStudent = new Student($r["studentcode"], $r["fullname"], $r["phone"], $r["gender"]);
            $editStudent->id = (int)$r["id"];
        }
    }

    if ($keyword !== "") {
        $stmt = $conn->prepare("SELECT * FROM students WHERE fullname LIKE :keyword ORDER BY id DESC");
        $stmt->execute(["keyword" => "%" . $keyword . "%"]);
    } else {
        $stmt = $conn->query("SELECT * FROM students ORDER BY id DESC");
    }

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $s = new Student($row["studentcode"], $row["fullname"], $row["phone"], $row["gender"]);
        $s->id = (int)$row["id"];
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
    <title>CRUD sinh viên - PDO</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container my-4">
    <h3 class="mb-3">DANH SÁCH SINH VIÊN (PDO CRUD)</h3>

    <?php if ($msg !== ""): ?>
        <div class="alert alert-success"><?= htmlspecialchars($msg) ?></div>
    <?php endif; ?>
    <?php if ($error !== ""): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <!-- Form Them / Sua -->
    <form method="post" class="bg-white p-3 border rounded mb-4">
        <h6><?= $editStudent ? "Cập nhật sinh viên" : "Thêm sinh viên mới" ?></h6>
        <input type="hidden" name="action" value="<?= $editStudent ? "update" : "add" ?>">
        <?php if ($editStudent): ?>
            <input type="hidden" name="id" value="<?= $editStudent->id ?>">
        <?php endif; ?>
        <div class="row g-2">
            <div class="col-md-2">
                <input type="text" name="studentCode" class="form-control" placeholder="Mã SV" required value="<?= htmlspecialchars($editStudent->studentCode ?? "") ?>">
            </div>
            <div class="col-md-4">
                <input type="text" name="fullName" class="form-control" placeholder="Họ và tên" required value="<?= htmlspecialchars($editStudent->fullName ?? "") ?>">
            </div>
            <div class="col-md-2">
                <input type="text" name="phone" class="form-control" placeholder="Điện thoại" value="<?= htmlspecialchars($editStudent->phone ?? "") ?>">
            </div>
            <div class="col-md-2">
                <select name="gender" class="form-select">
                    <option value="Nam" <?= ($editStudent && $editStudent->gender === "Nam") ? "selected" : "" ?>>Nam</option>
                    <option value="Nữ" <?= ($editStudent && $editStudent->gender === "Nữ") ? "selected" : "" ?>>Nữ</option>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-1">
                <button type="submit" class="btn btn-primary w-100"><?= $editStudent ? "Lưu" : "+ Thêm" ?></button>
                <?php if ($editStudent): ?>
                    <a href="test-pdo4.php" class="btn btn-secondary">Hủy</a>
                <?php endif; ?>
            </div>
        </div>
    </form>

    <!-- Tim kiem -->
    <form method="get" class="d-flex gap-2 mb-3">
        <input type="text" name="keyword" class="form-control" placeholder="Nhập họ tên cần tìm..." value="<?= htmlspecialchars($keyword) ?>">
        <button type="submit" class="btn btn-primary text-nowrap">Tìm kiếm</button>
    </form>

    <p>Tìm thấy <strong><?= count($students) ?></strong> sinh viên</p>

    <table class="table table-bordered table-hover bg-white">
        <thead class="table-light">
            <tr>
                <th>STT</th>
                <th>Mã SV</th>
                <th>Họ tên</th>
                <th>Điện thoại</th>
                <th>Giới tính</th>
                <th width="140">Thao tác</th>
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
                    <td>
                        <a href="test-pdo4.php?edit_id=<?= $sv->id ?>&keyword=<?= urlencode($keyword) ?>" class="btn btn-warning btn-sm">Sửa</a>
                        <form method="post" class="d-inline" onsubmit="return confirm('Xóa sinh viên này?');">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?= $sv->id ?>">
                            <button type="submit" class="btn btn-danger btn-sm">Xóa</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
</html>
