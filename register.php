<?php
include __DIR__ . "/db/baglanti.php";

if(isset($_POST["register"])){

    $username = $_POST["username"];
    $password = $_POST["password"];

    $conn->query("
        INSERT INTO users(username,password)
        VALUES('$username','$password')
    ");

    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Kayıt Ol</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="login-container">

    <h2>Kayıt Ol</h2>

    <form method="POST">

        <input type="text"
               name="username"
               placeholder="Kullanıcı Adı">

        <input type="password"
               name="password"
               placeholder="Şifre">

        <button name="register">
            Kaydol
        </button>

    </form>

</div>

</body>
</html>