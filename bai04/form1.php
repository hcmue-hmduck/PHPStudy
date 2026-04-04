<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="result1.php" method="post" enctype="multipart/form-data">
        <label>Username:</label>
        <input type="text" name="input_username"/>

        <br>

        <label>Password:</label>
        <input type="password" name="input_password"/>

        <br>

        <label>Avatar</label>
        <input type="file" name="input_avatar"/>

        <br>

        <button type="submit" value="Login" name="btn_submit"> Sign up </button>
    </form>

</body>
</html>