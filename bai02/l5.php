<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <?php
    $sinhviens = array(
        "130" => array("name" => "Tâm", "age" => 21, "major" => "CNTT"),
        "223" => array("name" => "Thảo", "age" => 20, "major" => "GDTH"),
    );

    echo $sinhviens["223"]["name"];
    echo "<br>";

    foreach ($sinhviens as $masv => $sv) {
        echo "Mã sinh viên:  $masv, Tên sinh viên: {$sv['name']}, Tuổi: {$sv['age']}, Chuyên ngành: {$sv['major']} <br>";
    }
    ?>
</body>

</html>