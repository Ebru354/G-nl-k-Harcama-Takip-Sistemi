
<?php
session_start();

if(!isset($_SESSION["user"])){

    header("Location: login.php");
    exit;
}
?>

<?php
include __DIR__ . "/db/baglanti.php";
if (isset($_POST["update"])) {
    $id = $_POST["id"];
    $name = $_POST["name"];
    $amount = $_POST["amount"];

    $conn->query("UPDATE expenses SET name='$name', amount='$amount' WHERE id=$id");
}

// EKLEME
if (isset($_POST["add"])) {
    $name = $_POST["name"];
    $amount = $_POST["amount"];

    if (!empty($name) && !empty($amount)) {
        $conn->query("INSERT INTO expenses (name, amount) VALUES ('$name', '$amount')");
    }
}

// SİLME
if (isset($_GET["delete"])) {
    $id = $_GET["delete"];
    $conn->query("DELETE FROM expenses WHERE id=$id");
}

// VERİLERİ ÇEK
$result = $conn->query("SELECT * FROM expenses ORDER BY id DESC");

// TOPLAM
$totalResult = $conn->query("SELECT SUM(amount) as total FROM expenses");
$totalRow = $totalResult->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Harcama Takip</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<div class="container">

<h1>Günlük Harcama Takip Sistemi</h1>

<form method="POST">
    <input type="hidden" name="id" id="id">

    <input type="text" name="name" id="name" placeholder="Harcama adı">
    <input type="number" name="amount" id="amount" placeholder="Tutar">

    <button name="add">Ekle</button>
    <button name="update">Güncelle</button>
</form>

<h3>Toplam Harcama: <?php echo $totalRow["total"] ?? 0; ?> TL</h3>

<table>
<tr>
    <th>Ad</th>
    <th>Tutar</th>
    <th>İşlemler</th>
</tr>

<?php while($row = $result->fetch_assoc()) { ?>
<tr>
    <td><?php echo $row["name"]; ?></td>
    <td><?php echo $row["amount"]; ?> TL</td>
    <td>
    <a href="#"
       onclick="editRow(
           <?php echo $row['id']; ?>,
           '<?php echo $row['name']; ?>',
           '<?php echo $row['amount']; ?>'
       )">
       Düzenle
    </a>

    |

    <a class="delete"
       href="?delete=<?php echo $row['id']; ?>">
       Sil
    </a>
</td>
</tr>
<?php } ?>

</table>

</div>
<script> function editRow(id, name, amount) { 
    document.getElementById("id").value = id; 
    document.getElementById("name").value = name; 
    document.getElementById("amount").value = amount; 
    } </script>

</body>
</html>
