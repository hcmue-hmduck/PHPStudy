<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    $cars = array("Toyota", "Honda", "Ford", "BMW", "Audi");

    // xóa phần tử tại vị trí thứ 2, 2 phần tử bị xóa
    array_splice($cars, 2, 2);

    echo var_dump($cars);
    echo "<br>";

    // sắp xếp mảng theo thứ tự tăng dần
    sort($cars); 
    echo var_dump($cars);
    echo "<br>";
    
    $number = array(5, 2, 9, 1, 5, 6);
    // sắp xếp mảng theo thứ tự giảm dần
    rsort($number);
    echo var_dump($number);
    ?>
</body>
</html>