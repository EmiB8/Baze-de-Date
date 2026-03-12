<?php
//$con = mysqli_connect('mysql_db','root','toor','proiect1') or die(...);

$dbms = 'mysql';
$host = 'mysql_db';
$db = 'proiect1';
$user = 'root';
$pass = 'toor';

$dsn = "$dbms:host=$host";
$con = new PDO($dsn, $user, $pass);

$con->exec("CREATE DATABASE IF NOT EXISTS $db");
$con->exec("USE $db");
?>