<?php
class Human
{
    public $name;
    public $age;
    public $gender;
    public $phone;

    public function __construct($name, $age, $gender, $phone)
    {
        $this->name = $name;
        $this->age = $age;
        $this->gender = $gender;
        $this->phone = $phone;
    }

    public function introduce()
    {
        echo "Xin chào, tôi tên là " . $this->name . ", tôi " . $this->age . " tuổi";
        echo "<br>";
        echo "Giới tính " . $this->gender . ", số điện thoại " . $this->phone;
    }
}

class Student extends Human
{
    public $studentId;
    public $major;
    public $GPA;

    public function __construct($name, $age, $gender, $phone, $studentId, $major, $GPA)
    {
        parent::__construct($name, $age, $gender, $phone);
        $this->studentId = $studentId;
        $this->major = $major;
        $this->GPA = $GPA;
    }

    public function introduce()
    {
        parent::introduce();
        echo "<br>";
        echo "Mã sinh viên: " . $this->studentId . ", chuyên ngành: " . $this->major . ", điểm trung bình: " . $this->GPA;
    }

    public function graduate()
    {
        if ($this->GPA >= 2.0) {
            echo "Đủ điều kiện tốt nghiệp.";
        } else {
            echo "Không đủ điều kiện tốt nghiệp.";
        }
    }
}

$long = new Student("Long", 20, "Nam", "0123456789", "SV001", "Công nghệ thông tin", 3.5);
$long->introduce();
echo "<br>";
$long->graduate();