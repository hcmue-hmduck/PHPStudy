<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>L3</title>
</head>
<body>
    <?php
        $car = array("Volvo", "BMW", "Toyota");
        echo $car[1] . "<br>";

        $car[] = "Vinfast";
        
        echo var_dump($car) . "<br>";

        for ($i = 0; $i < count($car); $i++) {
            echo "Hãng xe: {$car[$i]}<br>";
        }

        foreach ($car as $value) {
            echo "Hãng xe: {$value}<br>";
        }

        echo "<br>";

        sort($car);
        echo var_dump($car) . "<br>";
        rsort($car);
        echo var_dump($car);
    ?>
</body>
</html>