<?php
session_start();
include "connection.php";
require_once 'delete_trigger.php';

if (!isset($_SESSION['email'])) {
    die("Please log in.");
}

$id = $_GET['id'];
$user_email = $_SESSION['email'];

// $sql = "SELECT * FROM images WHERE id='$id' AND user_email = '$user_email';";
// $query = mysqli_query($con, $sql) or die(mysqli_error($con));
// if (mysqli_num_rows($query) === 0) {
//     die("Image not found or not yours.");
// }
// $row = mysqli_fetch_array($query);
// unlink($row['image']);
// $sql2 = "DELETE FROM images WHERE id='$id'";
// mysqli_query($con, $sql2) or die(mysqli_error($con));
##########################################
$sql = "SELECT * FROM images WHERE id = ? AND user_email = ?";
$stmt = $con->prepare($sql);
$stmt->execute([$id, $user_email]);
$row = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$row) {
    die("Image not found or not yours.");
}

unlink($row['image']);

$sql2 = "DELETE FROM images WHERE id = ?";
$stmt2 = $con->prepare($sql2);
$stmt2->execute([$id]);

header('Location: poze.php');
?>