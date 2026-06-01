<?php
$conn = new mysqli("localhost", "root", "", "harcama");

if ($conn->connect_error) {
    die("DB Hatası: " . $conn->connect_error);
}
?>