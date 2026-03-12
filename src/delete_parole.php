<?php
include "connection.php";

// $sql = "DELETE FROM parole WHERE id='{$_GET['id']}'";
// $query = mysqli_query($con,$sql) or die(mysqli_error($con));
##########################################
$sql = "DELETE FROM parole WHERE id = ?";
$stmt = $con->prepare($sql);
$stmt->execute([$_GET['id']]);

header('Location:parole.php');
?>