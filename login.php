<?php
session_start();
session_destroy();
?>


<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

include __DIR__ . "/db/baglanti.php";



include __DIR__ . "/db/baglanti.php";

if(isset($_POST["login"])) {

    $username = $_POST["username"];
    $password = $_POST["password"];

    $result = $conn->query("
        SELECT *
        FROM users
        WHERE username='$username'
        AND password='$password'
    ");

    if($result->num_rows > 0){

        $_SESSION["user"] = $username;

        header("Location: index.php");
        exit;
    }
    else{
        echo "Hatalı giriş";
    }
}
?>


<!DOCTYPE html>
<html>

<head>
    <title>Giriş Yap</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<div class="login-container">

    <h2>Giriş Yap</h2>

    <form method="POST">

        <input type="text"
               name="username"
               placeholder="Kullanıcı Adı">

        <input type="password"
               name="password"
               placeholder="Şifre">

        <button name="login">
            Giriş Yap
        </button>

    </form>

    <a href="register.php">
    <button type="button">
        Kayıt Ol
    </button>
</a>


</div>

</body>
</html>