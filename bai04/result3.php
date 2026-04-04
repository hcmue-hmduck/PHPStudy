<?php
    $a = $_POST["input_a"];
    $b = $_POST["input_b"];
    $c = $_POST["input_c"];


    echo "Số a là: " . $a . "<br>" . "Số b là: " . $b ."<br>" . "Số c là: " . $c ."<br>" . "<br>";

    function giaiPT($a, $b, $c) {
        if ($a == 0) {
            if ($b == 0) {
                if ($c == 0) {
                    echo "Phương trình vô nghiệm";
                    return;
                }
                else {
                    echo "Phương trình có vô số nghiệm";
                    return;
                }
            }
            else {
                echo "Phương trình có nghiệm x = " . (- $c/$b);
                return;
            }
        }
        else {
            $delta = $b * $b - 4 * $a * $c;
            if ($delta < 0) {
                echo "Phương trình vô nghiệm";
                return;
            }
            if ($delta == 0) {
                echo "Phương trình có nghiệm kép x = " . (-$b / (2* $a));
                return;
            }

            $x1 = (-$b - sqrt($delta)) / (2* $a);
            $x2 = (-$b + sqrt($delta)) / (2* $a);

            echo "Phương trình có 2 nghiệm phân biệt: " . "<br>" . "x1 = " . $x1 ."<br>". "x2 = ". $x2;
        }
    }

    giaiPT($a, $b, $c);
    
?>