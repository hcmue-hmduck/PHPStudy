<?php
    $url_db = 'localhost';
    $name_db = 'test3';
    $username_db = 'root';
    $password_db = '';

    $mycon = new mysqli($url_db, $username_db, $password_db, $name_db);

    $query = "SELECT username, password
            FROM user
            WHERE id = 1";

    $result = $mycon->query($query);

    while($row = $result->fetch_assoc()) {
        echo $row['username'] . "<br>" . $row['password'];
    }
?>