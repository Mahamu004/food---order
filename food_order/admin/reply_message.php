<?php
session_start();
include("../db_connect.php");

// Check if admin is logged in
if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}

if (!isset($_GET['id'])) {
    die("Message ID missing!");
}

$id = $_GET['id'];

// Fetch the selected message
$sql = "SELECT * FROM contact_messages WHERE id = $id";
$res = mysqli_query($conn, $sql);
$message = mysqli_fetch_assoc($res);

if (!$message) {
    die("Message not found!");
}

// Handle reply submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $reply = $_POST['reply'];

    $sql2 = "UPDATE contact_messages 
             SET reply = '$reply', reply_date = NOW() 
             WHERE id = $id";

    mysqli_query($conn, $sql2);

    header("Location: view_messages.php?msg=replied");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Reply Message</title>
    <style>
        body { font-family: Arial; background:#f4f4f4; padding:20px; }
        .box {
            width: 50%;
            margin:auto;
            background:white;
            padding:20px;
            border-radius:10px;
            box-shadow:0 0 10px rgba(0,0,0,0.1);
        }
        textarea {
            width:100%;
            height:150px;
            padding:10px;
        }
        button {
            background:#ff4d4d;
            color:white;
            border:none;
            padding:10px 20px;
            font-size:16px;
            border-radius:5px;
            cursor:pointer;
        }
    </style>
</head>

<body>
<div class="box">
    <h2>Reply to Message</h2>

    <p><b>Name:</b> <?= $message['name'] ?></p>
    <p><b>Email:</b> <?= $message['email'] ?></p>
    <p><b>Message:</b><br><?= $message['message'] ?></p>

    <form method="POST">
        <label><b>Your Reply:</b></label>
        <textarea name="reply" required></textarea>
        <br><br>
        <button type="submit">Send Reply</button>
    </form>
</div>
</body>
</html>
