<?php
session_start();
if (!isset($_SESSION['admin'])) { header("Location: admin_login.php"); exit(); }
include("../db_connect.php");


$id = $_GET['id'];
$food = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM food_items WHERE id=$id"));

if (isset($_POST['update'])) {
    $name = $_POST['name'];
    $price = $_POST['price'];

    if ($_FILES['image']['name'] != "") {
        $img = $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], "uploads/".$img);
    } else {
        $img = $food['image'];
    }

    mysqli_query($conn, "UPDATE food_items SET item_name='$name', price='$price', image='$img' WHERE id=$id");

    header("Location: admin_dashboard.php");
}
?>
<!DOCTYPE html>
<html>
<head><title>Edit Food</title></head>
<body>
<h2>Edit Food Item</h2>
<form method="POST" enctype="multipart/form-data">
    <input type="text" name="name" value="<?= $food['item_name'] ?>" required><br><br>
    <input type="number" name="price" value="<?= $food['price'] ?>" required><br><br>
    <input type="file" name="image"><br><br>
    <button name="update">Update</button>
</form>
</body>
</html>
