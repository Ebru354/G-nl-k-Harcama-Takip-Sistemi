<?php

$baglanti = new mysqli("localhost", "root", "", "sanal_asistan");

$kullanici_adi = $_POST['kullanici_adi'];
$sifre = $_POST['sifre'];

$sql = "INSERT INTO kullanicilar (kullanici_adi, sifre)
VALUES ('$kullanici_adi', '$sifre')";

if($baglanti->query($sql))
{
    echo "Kayıt başarılı!";
}
else
{
    echo "Hata oluştu!";
}

?>