<?php
require_once __DIR__ . "/dao/StudentDAO.php";
$studentDAO = new StudentDAO();
$message = "";

$studentCode = "";
$fullName = "";
$phone = "";
$gender = "Nam";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $studentCode = trim($_POST["studentCode"] ?? "");
    $fullName = trim($_POST["fullName"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $gender = $_POST["gender"] ?? "Nam";

    if ($studentCode == "" || $fullName == "") {
        $message = "Vui lòng nhập mã sinh viên và họ tên!";
    } else {
        $student = new Student($studentCode, $fullName, $phone !== "" ? $phone : null, $gender);
        if ($studentDAO->insert($student)) {
            header("Location: student_index.php");
            exit;
        } else {
            $message = "Thêm sinh viên thất bại (có thể trùng mã SV)!";
        }
    }
}

require_once __DIR__ . "/includes/header.php";
?>

<div class="container my-4">
    <h4 class="mb-3">Thêm sinh viên</h4>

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

        <button type="submit" class="btn btn-primary">Lưu</button>
        <a href="student_index.php" class="btn btn-secondary">Quay lại</a>
    </form>
</div>

<?php require_once __DIR__ . "/includes/footer.php"; ?>