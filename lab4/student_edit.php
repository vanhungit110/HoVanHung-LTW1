<?php
require_once __DIR__ . "/dao/StudentDAO.php";
$studentDAO = new StudentDAO();

if (!isset($_GET["id"])) {
    header("Location: student_index.php");
    exit;
}

$id = (int)$_GET["id"];
$student = $studentDAO->getById($id);
if ($student == null) {
    require_once __DIR__ . "/includes/header.php";
    echo '<div class="container my-4"><div class="alert alert-warning">Không tìm thấy sinh viên!</div><a href="student_index.php" class="btn btn-secondary">Quay lại</a></div>';
    require_once __DIR__ . "/includes/footer.php";
    exit;
}

$message = "";
$studentCode = $student->studentCode;
$fullName = $student->fullName;
$phone = $student->phone ?? "";
$gender = $student->gender;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $studentCode = trim($_POST["studentCode"] ?? "");
    $fullName = trim($_POST["fullName"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $gender = $_POST["gender"] ?? "Nam";

    if ($studentCode == "" || $fullName == "") {
        $message = "Vui lòng nhập đầy đủ mã sinh viên và họ tên!";
    } else {
        $updated = new Student($studentCode, $fullName, $phone !== "" ? $phone : null, $gender);
        $updated->id = $id;
        if ($studentDAO->update($updated)) {
            header("Location: student_index.php");
            exit;
        } else {
            $message = "Cập nhật thất bại!";
        }
    }
}

require_once __DIR__ . "/includes/header.php";
?>

<div class="container my-4">
    <h4 class="mb-3">Cập nhật sinh viên</h4>

    <?php if ($message != ""): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <form method="post" class="bg-white p-3 border rounded">
        <div class="mb-3">
            <label class="form-label">Mã sinh viên</label>
            <input type="text" name="studentCode" class="form-control" value="<?= htmlspecialchars($studentCode) ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Họ và tên</label>
            <input type="text" name="fullName" class="form-control" value="<?= htmlspecialchars($fullName) ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Số điện thoại</label>
            <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($phone) ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Giới tính</label>
            <div class="form-check">
                <input class="form-check-input" type="radio" name="gender" value="Nam" <?= $gender == "Nam" ? "checked" : "" ?>>
                <label class="form-check-label">Nam</label>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="radio" name="gender" value="Nữ" <?= $gender == "Nữ" ? "checked" : "" ?>>
                <label class="form-check-label">Nữ</label>
            </div>
        </div>

        <button type="submit" class="btn btn-primary">Cập nhật</button>
        <a href="student_index.php" class="btn btn-secondary">Quay lại</a>
    </form>
</div>

<?php require_once __DIR__ . "/includes/footer.php"; ?>