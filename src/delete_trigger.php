<?php
require_once 'connection.php';


$sql1 = "DROP TRIGGER IF EXISTS BeforeDeleteImagine";
$sql2 = "CREATE TRIGGER BeforeDeleteImagine BEFORE DELETE ON images FOR EACH ROW
BEGIN
    INSERT INTO log_activitate(tabel, status, edtime) VALUES ('images', 'DELETED', NOW());
END";

$stmt1 = $con->prepare($sql1);
$stmt2 = $con->prepare($sql2);
$stmt1->execute();
$stmt2->execute();