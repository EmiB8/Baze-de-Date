<?php
require_once 'connection.php';


$sql1 = "DROP TRIGGER IF EXISTS BeforeUpdateParola";
$sql2 = "CREATE TRIGGER BeforeUpdateParola BEFORE UPDATE ON parole FOR EACH ROW
BEGIN
    SET NEW.username = UPPER(NEW.username);
END";

$stmt1 = $con->prepare($sql1);
$stmt2 = $con->prepare($sql2);
$stmt1->execute();
$stmt2->execute();

$sql3 = "DROP TRIGGER IF EXISTS AfterUpdateParola";
$sql4 = "CREATE TRIGGER AfterUpdateParola AFTER UPDATE ON parole FOR EACH ROW
BEGIN
    INSERT INTO log_activitate(tabel, status, edtime) VALUES ('parole', 'UPDATED', NOW());
END";

$stmt3 = $con->prepare($sql3);
$stmt4 = $con->prepare($sql4);
$stmt3->execute();
$stmt4->execute();