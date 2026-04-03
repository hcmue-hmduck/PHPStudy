<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <?php
    $original = array("a", "b", "c", "d", "e");
    $insert = array("x");

    // thêm tại vị trí thứ 3, 0 xóa phần tử nào
    array_splice($original, 3, 0, $insert);

    echo var_dump($original);
    ?>
</body>

</html>