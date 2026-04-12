<?php
    $url_db = 'localhost';
    $name_db = 'test3';
    $username_db = 'root';
    $password_db = '';

    $mycon = new mysqli($url_db, $username_db, $password_db, $name_db);

    $query1 = "CREATE TABLE IF NOT EXISTS user(
        id INT(5) AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) NOT NULL,
        password VARCHAR(32) NOT NULL
    )";

    $result = $mycon->query($query1);

    echo $result ? "Đã tạo bảng user thành công<br>" : "Tạo bảng user k thành công <br>";

    $query2 = "CREATE TABLE IF NOT EXISTS userdetail(
        id INT(5) AUTO_INCREMENT PRIMARY KEY,
        user_id INT(5) NOT NULL,
        first_name VARCHAR(50),
        last_name VARCHAR(50),
        phone_number VARCHAR(50),
        address VARCHAR(255),
        FOREIGN KEY (user_id) REFERENCES user(id) ON DELETE CASCADE
    )";

    $result = $mycon->query($query2);

    echo $result ? "Đã tạo bảng userdetail thành công<br>" : "Tạo bảng userdetail k thành công <br>";
?>