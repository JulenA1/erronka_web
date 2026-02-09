<?php

$servername = "192.168.115.67";
$erabizena = "Julen";
$pasahitza = "Julen12*";
$dbname = "erronka2";
$conn = new mysqli($servername, $erabizena, $pasahitza, $dbname);

if ($conn->connect_error) {
    die("Konexio errorea: " . $conn->connect_error);
}
?>