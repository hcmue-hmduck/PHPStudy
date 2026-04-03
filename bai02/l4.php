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
        "130" => "Tâm",
        "223" => "Thảo",
        "025" => "Hùng",
        "026" => "Hương",
        "027" => "Tuấn"
    );

    echo $sinhviens["223"]; 
    echo "<br>";

    echo var_dump($sinhviens);
    echo "<br>";

    foreach ($sinhviens as $masv => $tensv) {
        echo "Mã sinh viên:  $masv, Tên sinh viên: $tensv <br>";
    }
    ?>
</body>

</html>