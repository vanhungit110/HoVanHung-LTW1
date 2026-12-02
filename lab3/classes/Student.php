<?php

class Student
{
    // Properties
    public string $studentId;
    public string $fullName;
    public string $gender;
    public int $birthYear;
    public float $scoreHtml;
    public float $scoreCss;
    public float $scorePhp;

    // Constructor
    public function __construct(
        string $studentId,
        string $fullName,
        string $gender,
        int $birthYear,
        float $scoreHtml,
        float $scoreCss,
        float $scorePhp
    ) {
        $this->studentId = $studentId;
        $this->fullName = $fullName;
        $this->gender = $gender;
        $this->birthYear = $birthYear;
        $this->scoreHtml = $scoreHtml;
        $this->scoreCss = $scoreCss;
        $this->scorePhp = $scorePhp;
    }

    /**
     * Tính tổng điểm 3 môn
     * @return float
     */
    public function getTotalScore(): float
    {
        return $this->scoreHtml + $this->scoreCss + $this->scorePhp;
    }

    /**
     * Tính tuổi của sinh viên dựa trên năm hiện tại
     * @return int
     */
    public function getAge(): int
    {
        return (int)date("Y") - $this->birthYear;
    }

    /**
     * Tính điểm trung bình của 3 môn (làm tròn 2 chữ số thập phân)
     * @return float
     */
    public function getAverage(): float
    {
        return round($this->getTotalScore() / 3, 2);
    }

    /**
     * Xếp loại học lực dựa trên điểm trung bình
     * @return string
     */
    public function getRank(): string
    {
        $avg = $this->getAverage();
        if ($avg >= 9.0) {
            return "Xuất sắc";
        } elseif ($avg >= 8.0) {
            return "Giỏi";
        } elseif ($avg >= 6.5) {
            return "Khá";
        } elseif ($avg >= 5.0) {
            return "Trung bình";
        } else {
            return "Yếu";
        }
    }

    /**
     * Kiểm tra điều kiện đạt học bổng (ĐTB >= 8.0 và không có môn nào dưới 7.0)
     * @return string
     */
    public function getScholarship(): string
    {
        if (
            $this->getAverage() >= 8.0 &&
            $this->scoreHtml >= 7.0 &&
            $this->scoreCss >= 7.0 &&
            $this->scorePhp >= 7.0
        ) {
            return "Đạt";
        }
        return "Không";
    }

    /**
     * Hiển thị thông tin sinh viên dạng 1 dòng <tr> trong bảng
     * @return void
     */
    public function showInfo(): void
    {
        echo "
            <tr>
                <td>{$this->studentId}</td>
                <td>{$this->fullName}</td>
                <td>{$this->gender}</td>
                <td>{$this->birthYear}</td>
                <td>{$this->getAge()}</td>
                <td>{$this->scoreHtml}</td>
                <td>{$this->scoreCss}</td>
                <td>{$this->scorePhp}</td>
                <td class='fw-bold'>{$this->getTotalScore()}</td>
                <td class='fw-bold text-primary'>{$this->getAverage()}</td>
                <td>{$this->getRank()}</td>
                <td>{$this->getScholarship()}</td>
            </tr>
        ";
    }
}