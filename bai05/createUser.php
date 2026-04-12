<?php
    $url_db = 'localhost';
    $name_db = 'test3';
    $username_db = 'root';
    $password_db = '';

    $mycon = new mysqli($url_db, $username_db, $password_db, $name_db);

    $query1 = "INSERT INTO user(username, password) VALUE (
        'namnguyen', 'abcd123'
    )";

    $result = $mycon->query($query1);

    echo $result ? "Đã thêm user thành công<br>" : "Thêm user k thành công <br>";
?>