<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>L4</title>
</head>
<body>
    <?php
        $data = array(1, 9, 18, 17, 58, 7, 36);

        function ktSNT($a) {
            if ($a < 2) {
                return false;
            }
            for ($i=2; $i<=sqrt($a); $i++) {
                if ($a % $i == 0) {
                    return false;
                }
            }
            return true;
        }
         
        foreach ($data as $value) {
            if (ktSNT ($value)) {
                echo "$value là số nguyên tố <br>";
            }
            else {
                echo "$value không là số nguyên tố <br>";
            }
        }
    ?>
</body>
</html>