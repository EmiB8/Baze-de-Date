<?php
session_start();
include "connection.php";

$email = $_POST["email"];
$password = $_POST["password"];
$captcha_answer = $_POST['captcha_answer'] ?? null;

// Verifică CAPTCHA
if ($captcha_answer != $_SESSION['captcha_result']) {
    echo "<script>alert('Captcha greșit. Încercați din nou.'); window.location.href = 'login.php';</script>";
    exit;
}

// Verifică dacă utilizatorul există
// $sql = "SELECT * FROM date_utilizatori WHERE email=? AND password=?";
// $stmt = mysqli_prepare($con, $sql);
// mysqli_stmt_bind_param($stmt, "ss", $email, $password);
// mysqli_stmt_execute($stmt);
// $result = mysqli_stmt_get_result($stmt);
##########################################
$sql = "SELECT * FROM date_utilizatori WHERE email=? AND password=?";
$stmt = $con->prepare($sql);
$stmt->execute([$email, $password]);
$result = $stmt->fetchAll();


if (count($result) >= 1) {
    $_SESSION['email'] = $email;

    if (isset($_POST['remember_me'])) {
        $token = bin2hex(random_bytes(32));

        // $update = "UPDATE date_utilizatori SET remember_token=? WHERE email=?";
        // $stmt = mysqli_prepare($con, $update);
        // mysqli_stmt_bind_param($stmt, "ss", $token, $email);
        // mysqli_stmt_execute($stmt);
        ##########################################
        $update = "UPDATE date_utilizatori SET remember_token=? WHERE email=?";
        $stmt = $con->prepare($update);
        $stmt->execute([$token, $email]);

        setcookie("remember_token", $token, time() + (86400 * 30), "/", "", false, true);
    } else {
        setcookie("remember_token", "", time() - 3600, "/", "", false, true);
    }

    header("Location: index.php");
} else {
    echo "<script>alert('Email sau parolă greșite.'); window.location.href = 'login.php';</script>";
}
?>