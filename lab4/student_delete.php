<?php
require_once __DIR__ . "/dao/StudentDAO.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST" || !isset($_POST["id"])) {
    header("Location: student_index.php");
    exit;
}

$studentDAO = new StudentDAO();
$id = (int)$_POST["id"];

$student = $studentDAO->getById($id);
if ($student == null) {
    echo "Không tìm thấy sinh viên cần xóa. <a href='student_index.php'>Quay lại</a>";
    exit;
}

if ($studentDAO->delete($id)) {
    header("Location: student_index.php");
    exit;
} else {
    echo "Xóa sinh viên thất bại! <a href='student_index.php'>Quay lại</a>";
}