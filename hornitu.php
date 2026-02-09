<?php
session_start();
include("conexion.php");

// Comprobar sesión
if (!isset($_SESSION['erabiltzailea'])) {
    header("Location: Login.php");
    exit();
}

$erabiltzailea = $_SESSION['erabiltzailea'];

// Obtener datos del usuario (hornitzaile)
$sql = "SELECT Bz_id, rol FROM bezeroak WHERE erabiltzailea = ? LIMIT 1";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "s", $erabiltzailea);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$bezero = mysqli_fetch_assoc($result);

if (!$bezero || $bezero['rol'] !== 'hornitzaile') {
    die("Ez duzu baimenik orri hau ikusteko.");
}

$hornitzaile_id = $bezero['Bz_id'];
$mezua = "";

// PROCESAR FORMULARIO
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $izena = $_POST['izena'];
    $deskripzioa = $_POST['deskripzioa'];
    $stock = (int)$_POST['stock'];
    $egoera = $_POST['egoera'];

    // IMAGEN
    $ruta_imagen = null;

    if (!empty($_FILES['irudia']['name'])) {
        $carpeta = "Pictures/";

        if (!is_dir($carpeta)) {
            mkdir($carpeta, 0777, true);
        }

        $ext = strtolower(pathinfo($_FILES['irudia']['name'], PATHINFO_EXTENSION));
        $permitidas = ['jpg', 'jpeg', 'png', 'webp', 'jfif'];

        if (!in_array($ext, $permitidas)) {
            die("Irudi formatua ez da onartzen.");
        }

        $nombre_img = time() . "_" . basename($_FILES['irudia']['name']);
        $ruta_imagen = $carpeta . $nombre_img;

        move_uploaded_file($_FILES['irudia']['tmp_name'], $ruta_imagen);
    }

    // INSERTAR PRODUCTO
    $sql_insert = "INSERT INTO produktuak 
        (izena, deskripzioa, prezioa, egoera, stock, irudia, hornitzaile_id)
        VALUES (?, ?, NULL, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql_insert);
    mysqli_stmt_bind_param(
        $stmt,
        "sssisi",
        $izena,
        $deskripzioa,
        $egoera,
        $stock,
        $ruta_imagen,
        $hornitzaile_id
    );

    if (mysqli_stmt_execute($stmt)) {
        $mezua = "✔ Produktua ondo bidali da.";
    } else {
        $mezua = "❌ Errorea produktua gordetzean.";
    }
}
?>

<!DOCTYPE html>
<html lang="eu">
<head>
    <meta charset="UTF-8">
    <title>Produktua bidali</title>
    <link rel="stylesheet" href="diseinua.css">
</head>
<body>

<header>
  <div class="nav-bar">
    <nav>
      <img src="Pictures/logo.png" class="logo" alt="Re-Tech Logo">
      <ul class="center-menu">
        <li><a href="sarrera2.php">Sarrera</a></li>
        <li><a href="index1.php">Denda</a></li>
        <li><a href="gure_enpresa2.php">Gure enpresa</a></li>
        <li><a href="berriak2.php">Berriak</a></li>
        <li><a href="formularioa2.php">Kontaktua</a></li>
        <li><a href="hornitu.php">Hornitu</a></li>
      </ul>

      <ul class="right-menu">
        <li class="user-menu">
            <img src="Pictures/user.png" class="logo user-icon" id="userIcon" alt="Usuario">
            <ul class="dropdown" id="userDropdown">
                <li><a href="perfil1.php">Profila</a></li>
                <li><a href="historial1.php">Historiala</a></li>
                <li><a href="logout.php">Irten</a></li>
            </ul>
        </li>
        <li>
            <a href="Carrito1.php">
                <img src="Pictures/carrito.png" class="logo" alt="Carrito">
            </a>
        </li>
      </ul>
    </nav>
  </div>
</header>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const userIcon = document.getElementById("userIcon");
    const dropdown = document.getElementById("userDropdown");

    userIcon.addEventListener("click", function (e) {
        e.stopPropagation();
        dropdown.style.display =
            dropdown.style.display === "block" ? "none" : "block";
    });

    document.addEventListener("click", function () {
        dropdown.style.display = "none";
    });
});
</script>

<main>
<div class="formulario-container">
  <div class="formulario">

    <h2>PRODUKTUA BIDALI</h2>

    <form method="post" enctype="multipart/form-data">

      <label for="izena">Produktuen izena</label>
      <input type="text" id="izena" name="izena" required>

      <label for="deskripzioa">Deskribapena</label>
      <textarea id="deskripzioa" name="deskripzioa"></textarea>

      <label for="stock">Kantitatea</label>
      <input type="number" id="stock" name="stock" min="1" required>

      <label for="egoera">Egoera</label>
      <select id="egoera" name="egoera" required>
        <option value="estropeatuta">Estropeatuta</option>
        <option value="aztertzeko">Konponduta</option>
      </select>

      <label for="irudia">Produktuen argazkia</label>
      <input type="file" id="irudia" name="irudia" accept="image/*">

      <button type="submit">Bidali produktua</button>

    </form>

    <?php if ($mezua): ?>
      <p style="text-align:center; font-weight:bold;">
        <?= htmlspecialchars($mezua) ?>
      </p>
    <?php endif; ?>

  </div>
</div>
</main>

</body>
</html>
