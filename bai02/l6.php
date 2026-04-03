<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    $d = strtotime("2026-06-01 14:30:01");
    $d2 = mktime(14, 30, 1, 6, 1, 2026);
    
    echo "Ngày đặt hàng: ";
    echo date("d-m-Y H:i:s M-l", $d);
    echo "<br>";

    // echo date("d-m-Y H:i:s", $d2);
    // echo "<br>";

    // Hiển thị ngày giờ hiện tại
    // echo date("d-m-Y H:i:s");
    // echo "<br>";

    // modify time
    $description = "+1 day +2 hours +30 minutes";
    $newD = strtotime($description, $d);

    echo "Ngày giao hàng: ";
    echo date("d-m-Y H:i:s", $newD);
    echo "<br>";

    $description2 = "tomorrow";
    $newD2 = strtotime($description2, $newD);
    echo "Ngày trả hàng: ";
    echo date("d-m-Y H:i:s", $newD2);

    // date là kiểu dữ liệu đầy đủ Ymd His
    // day là kiểu dữ liệu chỉ có ngày, month là kiểu dữ liệu chỉ có tháng, year là kiểu dữ liệu chỉ có năm
    ?>
</body>
</html>