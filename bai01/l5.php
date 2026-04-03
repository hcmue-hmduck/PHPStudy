<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>L5</title>
</head>
<body>
    <?php
        $a = 3;
        $b = 6;
        $c = 3;
        // ax^2 + bx + c
        function process($a, $b, $c) {
            if ($a == 0) {
                if ($b == 0) {
                    if ($c == 0) {
                        echo "PT vô số nghiệm";
                        return;
                    }
                    else {
                        echo "PT vô nghiệm";
                        return;
                    }
                }
                else {
                    return -$c / $b;
                }
            }
            else {
                $delta = $b * $b - 4 * $a * $c;
                if ($delta < 0) {
                    echo "PT vô nghiệm";
                    return;
                }
                else if ($delta == 0) {
                    echo "PT có nghiệm kép: x = " . - $b / (2 * $a);
                    return;
                }
                else {
                    $x1 = (-$b - sqrt($delta))/(2 * $a);
                    $x2 = (-$b + sqrt($delta))/(2 * $a);
                    echo "PT có 2 nghiệm <br>";
                    echo "x1 = {$x1}<br>";
                    echo "x2 = {$x2}<br>";
                    return;
                }
            }
        }
        process($a, $b, $c);
    ?>
</body>
</html>