<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php 
        if(isset($_POST)){
            $my_username = $_POST['input_username'];
            $my_password = $_POST['input_password'];

            $my_avatar = $_FILES['input_avatar'];

            echo "Bạn đã đăng nhập thành công: {$my_username}";
            echo "<br>";

            echo "Tên file: {$my_avatar['name']}";
            echo "<br>";

            echo "Kích thước: {$my_avatar['size']}";
            echo "<br>";

            echo "Loại file: {$my_avatar['type']}";
            echo "<br>";

            $temp_path = $my_avatar['tmp_name'];
            $new_path = 'uploads/' . $my_avatar['name'];

            move_uploaded_file($temp_path, $new_path);

            // echo "<img src='{$new_path}'>";
        }
    ?>
    <img src="<?php echo $new_path; ?>">
</body>
</html>