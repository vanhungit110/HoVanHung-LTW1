CREATE DATABASE IF NOT EXISTS hovanhung_mydb1
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE hovanhung_mydb1;

-- Bảng students
CREATE TABLE IF NOT EXISTS students (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    studentcode VARCHAR(20) NOT NULL UNIQUE,
    fullname VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NULL,
    gender VARCHAR(20) NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dữ liệu mẫu bảng students (tạo SV001..SV005, sửa SĐT SV001, xóa SV002 đúng yêu cầu Câu B)
INSERT INTO students (studentcode, fullname, phone, gender) VALUES
('SV001', 'Trần Văn A', NULL, 'Nam'),
('SV002', 'Trần Thị B', '0901234567', 'Nữ'),
('SV003', 'Lê Văn C', '0912345678', 'Nam'),
('SV004', 'Phạm Thị D', '0923456789', 'Nữ'),
('SV005', 'Hoàng Văn E', '0934567890', 'Nam');

UPDATE students SET phone = '0987654321' WHERE studentcode = 'SV001';
DELETE FROM students WHERE studentcode = 'SV002';

-- Bảng courses
CREATE TABLE IF NOT EXISTS courses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    course_code VARCHAR(20) NOT NULL,
    course_name VARCHAR(100) NOT NULL,
    credits INT NOT NULL,
    tuition_fee DECIMAL(10,0),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Thêm 5 học phần, cập nhật PHP101 và xóa WEB201 đúng yêu cầu Câu B.4
INSERT INTO courses (course_code, course_name, credits, tuition_fee) VALUES
('PHP101', 'PHP MySQL', 3, 2500000),
('WEB201', 'Thiết kế Web', 2, 1800000),
('DB301', 'Cơ sở dữ liệu', 3, 2200000),
('JAVA101', 'Lập trình Java', 4, 3000000),
('NET201', '.NET C#', 3, 2800000);

UPDATE courses SET tuition_fee = 2700000 WHERE course_code = 'PHP101';
DELETE FROM courses WHERE course_code = 'WEB201';