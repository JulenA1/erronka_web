<?php

$servername = "localhost";
$erabizena = "Julen";
$pasahitza = "Julen12*";
$dbname = "erronka2";
$conn = new mysqli($servername, $erabizena, $pasahitza, $dbname);

if ($conn->connect_error) {
    die("Konexio errorea: " . $conn->connect_error);
}
?>