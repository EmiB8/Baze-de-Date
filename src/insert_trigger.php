<?php
require_once 'connection.php';
$con->setAttribute(PDO::ATTR_EMULATE_PREPARES, true);

$sql1 = "DROP TRIGGER IF EXISTS BeforeInsertNotita";
$sql2 = "CREATE TRIGGER BeforeInsertNotita
BEFORE INSERT ON notite FOR EACH ROW
BEGIN
    SET NEW.title = UPPER(NEW.title);
END";

$stmt1 = $con->prepare($sql1);
$stmt2 = $con->prepare($sql2);
$stmt1->execute();
$stmt2->execute();

$sql3 = "DROP TRIGGER IF EXISTS AfterInsertNotita";
$sql4 = "CREATE TRIGGER AfterInsertNotita AFTER INSERT ON notite FOR EACH ROW
BEGIN
    INSERT INTO log_activitate (tabel, status, edtime) VALUES ('notite', 'INSERTED', NOW());
END";

$stmt3 = $con->prepare($sql3);
$stmt4 = $con->prepare($sql4);
$stmt3->execute();
$stmt4->execute();

?>