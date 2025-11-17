<?php
session_start();
include "../db_connect.php";
if(!isset($_SESSION['admin'])){ header("Location: admin_login.php"); exit(); }

$result = $conn->query("SELECT * FROM food_items ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<body>
<h2>Menu Items</h2>

<table border="1" cellpadding="10">
<tr>
    <th>ID</th><th>Name</th><th>Price</th><th>Image</th><th>Action</th>
</tr>
<?php while($row = $result->fetch_assoc()){ ?>
<tr>
    <td><?= $row['id']; ?></td>
    <td><?= $row['name']; ?></td>
    <td><?= $row['price']; ?></td>
    <td><img src="<?= $row['image']; ?>" width="100"></td>
    <td>
        <a href="edit_food.php?id=<?= $row['id']; ?>">Edit</a> | 
        <a href="delete_food.php?id=<?= $row['id']; ?>">Delete</a>
    </td>
</tr>
<?php } ?>
</table>

</body>
</html>
