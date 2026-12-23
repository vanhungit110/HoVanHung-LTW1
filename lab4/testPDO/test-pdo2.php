<?php
$database = __DIR__ . "/data/student_db.sqlite";
$stmt = null;
$conn = null;

try {
    $dsn = "sqlite:$database";
    $conn = new PDO($dsn);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Tao bang neu chua co
    $conn->exec("CREATE TABLE IF NOT EXISTS students (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        studentcode TEXT NOT NULL UNIQUE,
        fullname TEXT NOT NULL,
        phone TEXT,
        gender TEXT NOT NULL,
        created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
    )");

    // Them du lieu mau neu bang dang trong
    $count = (int)$conn->query("SELECT COUNT(*) FROM students")->fetchColumn();
    if ($count === 0) {
        $conn->exec("INSERT INTO students (studentcode, fullname, phone, gender) VALUES
            ('SV001', 'Nguyễn Văn An', '0901234561', 'Nam'),
            ('SV002', 'Trần Thị Bình', '0901234562', 'Nữ'),
            ('SV003', 'Lê Văn Minh', '0901234563', 'Nam'),
            ('SV004', 'Phạm Thị Lan', '0901234564', 'Nữ'),
            ('SV005', 'Hoàng Văn Nam', '0901234565', 'Nam')
        ");
    }

    echo "Kết nối SQLite thành công!<br><pre>";
    $stmt = $conn->query("SELECT * FROM students");
    $students = $stmt->fetchAll(PDO::FETCH_ASSOC);
    print_r($students);
    echo "</pre>";
} catch (PDOException $e) {
    echo "Lỗi: " . $e->getMessage();
} finally {
    $stmt = null;
    $conn = null;
}
