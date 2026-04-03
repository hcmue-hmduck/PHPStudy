<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <?php
    $fruits = array("Apple", "Banana", "Cherry");
    
    // thêm phần tử mới vào cuối mảng
    $fruits[] = "Orange";

    // thêm nhiều phần tử mới vào cuối mảng
    array_push($fruits, "Kiwi", "Lemon", "Durian");

    echo var_dump($fruits); // in draw value
    ?>
</body>

</html>