<?php
require_once "connection.php";
session_start();

if (isset($_POST['upload'])) {
    $filename = md5(uniqid(time())) . basename($_FILES['image']['name']);
    $target_db = "images/" . $filename;
    $target_file = "/var/www/html/images/" . $filename;
    $text = $_POST['text'];
    $email = $_SESSION['email'];

    // $target = "./images/" . md5(uniqid(time())) . basename($_FILES['image']['name']);
    // $sql = "INSERT INTO images (title, image, user_email) VALUES ('$text', '$target', '$email')";
    // mysqli_query($con, $sql);
    
    
    $sql = "INSERT INTO images (title, image, user_email) VALUES (?, ?, ?)";
    $stmt = $con->prepare($sql);
    $stmt->execute([$text, $target_db, $email]);

    if (move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
        header('location:poze.php');
    } else {
        echo "Vai! Vai!";
    }
}
?>