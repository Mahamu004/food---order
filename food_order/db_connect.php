<?php
$conn = mysqli_connect("localhost", "root", "", "food_order_clean");

if (!$conn) {
    die("DB CONNECTION FAILED: " . mysqli_connect_error());
}
?>
