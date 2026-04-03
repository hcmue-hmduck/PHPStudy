<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>L2</title>
</head>
<body>
    <?php
        $chuoi = "Hello My Viet Nam My !";
        $chieudai = strlen($chuoi);
        $demtu = str_word_count($chuoi);
        echo "Chuỗi có {$chieudai} ký tự <br>";
        echo "Chuỗi có {$demtu} từ <br>";


        $child = "My";
        echo strpos($chuoi, $child) . "<br>"; //tìm vị trí chuỗi con trong chuỗi cha
        echo strrpos($chuoi, $child) . "<br>"; //tìm vị trí chuỗi con trong chuỗi cha từ phải sang
        echo strstr($chuoi, $child) ."<br>";

        echo substr($chuoi, 9, 8) ."<br>";


        echo str_replace("My", "Your", $chuoi) . "<br>";
    ?>
</body>
</html>