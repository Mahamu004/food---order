<?php
session_start();
include("../db_connect.php");

$message_id = $_POST['message_id'];
$reply = $_POST['reply'];

mysqli_query($conn, "
    INSERT INTO replies (message_id, admin_reply)
    VALUES ($message_id, '$reply')
");

header("Location: view_messages.php?reply=sent");
exit();
