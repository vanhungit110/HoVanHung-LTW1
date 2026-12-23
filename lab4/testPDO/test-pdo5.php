<?php
$server = "localhost";
$database = "hovanhung_mydb1";
$username = "sa";
$password = "123456";
$conn = null;

echo "<h3>Các PDO Driver hiện có:</h3><pre>";
print_r(PDO::getAvailableDrivers());
echo "</pre>";

try {
    $dsn = "sqlsrv:Server=$server;Database=$database;TrustServerCertificate=1";
    $conn = new PDO($dsn, $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "Kết nối SQL Server thành công!";
} catch (PDOException $e) {
    echo "Kết nối SQL Server thất bại: " . $e->getMessage();
} finally {
    $conn = null;
}
