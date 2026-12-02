<?php
require __DIR__ . "/includes/header.php";
require_once __DIR__ . "/classes/Student.php";

// Khởi tạo danh sách 10 sinh viên
$students = [
    new Student("SV001", "Nguyễn Văn An", "Nam", 2005, 8.5, 9.0, 7.5),
    new Student("SV002", "Trần Thị Bình", "Nữ", 2004, 9.0, 9.5, 9.0),
    new Student("SV003", "Lê Văn Cường", "Nam", 2005, 7.5, 8.0, 8.5),
    new Student("SV004", "Phạm Thị Dung", "Nữ", 2006, 6.5, 7.5, 8.0),
    new Student("SV005", "Hoàng Văn Em", "Nam", 2005, 8.0, 8.5, 9.0),
    new Student("SV006", "Đỗ Thị Giang", "Nữ", 2004, 5.5, 6.0, 5.0),
    new Student("SV007", "Vũ Minh Hải", "Nam", 2006, 4.0, 5.0, 4.5),
    new Student("SV008", "Bùi Ngọc Hân", "Nữ", 2005, 9.5, 9.0, 9.5),
    new Student("SV009", "Ngô Quốc Khánh", "Nam", 2003, 7.0, 6.5, 7.5),
    new Student("SV010", "Đặng Thu Lan", "Nữ", 2005, 8.5, 6.5, 9.0)
];
?>

<!-- Main Content -->
<main class="container my-5">
    <section class="mb-5">
        <h3 class="mb-3">Danh sách sinh viên</h3>
        <div class="table-responsive">
            <table class="table table-bordered table-hover table-striped align-middle text-center">
                <thead class="table-dark">
                    <tr>
                        <th>Mã SV</th>
                        <th class="text-start">Họ tên</th>
                        <th>Giới tính</th>
                        <th>Năm sinh</th>
                        <th>Tuổi</th>
                        <th>HTML</th>
                        <th>CSS</th>
                        <th>PHP</th>
                        <th>Tổng điểm</th>
                        <th>Điểm TB</th>
                        <th>Xếp loại</th>
                        <th>Học bổng</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    foreach ($students as $student) {
                        $student->showInfo();
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </section>
</main>

<?php require __DIR__ . "/includes/footer.php"; ?>