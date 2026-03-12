<?php
session_start();
include "connection.php";

if (isset($_SESSION['email'])) {
    $email = $_SESSION['email'];
    // $query = "UPDATE date_utilizatori SET remember_token=NULL WHERE email=?";
    // $stmt = mysqli_prepare($con, $query);
    // mysqli_stmt_bind_param($stmt, "s", $email);
    // mysqli_stmt_execute($stmt);
    ##########################################
    $query = "UPDATE date_utilizatori SET remember_token=NULL WHERE email=?";
    $stmt = $con->prepare($query);
    $stmt->execute([$email]);
}

setcookie("remember_token", "", time() - 3600, "/", "", false, true);

session_unset();
session_destroy();

header("Location: index.php");
exit();
?>