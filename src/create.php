<?php
require_once 'connection.php';



$con->exec("CREATE TABLE IF NOT EXISTS date_utilizatori(
    id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(100) NOT NULL,
    password VARCHAR(100) NOT NULL,
    remember_token VARCHAR(100)
)");

$con->exec("CREATE TABLE IF NOT EXISTS images(
    id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100) NOT NULL,
    image VARCHAR(255) NOT NULL,
    user_email VARCHAR(100) NOT NULL
)");

$con->exec("CREATE TABLE IF NOT EXISTS parole(
    id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100),
    email VARCHAR(100) NOT NULL,
    password VARCHAR(100) NOT NULL,
    user_email VARCHAR(100) NOT NULL
)");

$con->exec("CREATE TABLE IF NOT EXISTS notite(
    id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100) NOT NULL,
    content TEXT NOT NULL,
    user_email VARCHAR(100) NOT NULL,
    important TINYINT(1) DEFAULT 0
)");

$con->exec("CREATE TABLE IF NOT EXISTS log_activitate(
    id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    tabel VARCHAR(50),
    status VARCHAR(50),
    edtime DATETIME
)");



$sql1 = "DROP PROCEDURE IF EXISTS CreateTables";
$stmt1 = $con->prepare($sql1);
$stmt1->execute();

$con->setAttribute(PDO::ATTR_EMULATE_PREPARES, true);
$sql2 = "CREATE PROCEDURE CreateTables()
BEGIN
    SELECT 'Tables already created';
END";
$stmt2 = $con->prepare($sql2);
$stmt2->execute();


$sql3 = "CALL CreateTables()";
$con->query($sql3);

echo "Tabelele au fost create cu succes!";
?>
<br/><a href="index.php">Back</a>