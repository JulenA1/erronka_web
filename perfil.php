<?php
session_start();

// Si no hay sesión activa, redirige al login
if (!isset($_SESSION['erabiltzailea'])) {
    header("Location: Login.php");
    exit();
}

include("conexion.php");

// Recuperar datos del usuario logueado
$erabiltzailea = $_SESSION['erabiltzailea'];
$rol = $_SESSION['rol']; // Siempre existe

$sql = "SELECT * FROM bezeroak WHERE erabiltzailea = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "s", $erabiltzailea);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$usuario = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="eu">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Perfil | Re-Tech</title>
    <link rel="stylesheet" href="diseinua.css">
</head>
<body>

<header>
  <div class="nav-bar">
    <nav>
      <img src="Pictures/logo.png" class="logo" alt="Re-Tech Logo">
      <ul class="center-menu">
        <li><a href="sarrera1.php">Sarrera</a></li>
        <li><a href="index1.php">Denda</a></li>
        <li><a href="gure_enpresa1.php">Gure enpresa</a></li>
        <li><a href="berriak1.php">Berriak</a></li>
        <li><a href="formularioa1.php">Kontaktua</a></li>
        <?php if ($rol === 'hornitzaile'): ?>
            <li><a href="hornitu.php">Hornitu</a></li>
        <?php endif; ?>
      </ul>

      <ul class="right-menu">
        <li class="user-menu">
            <img src="Pictures/user.png" class="logo user-icon" id="userIcon" alt="Usuario">
            <ul class="dropdown" id="userDropdown">
                <li><a href="perfil.php">Profila</a></li>
                <li><a href="logout.php">Saioa itxi</a></li>
            </ul>
        </li>
        <li>
            <img src="Pictures/carrito.png" class="logo" alt="Carrito">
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

<main class="perfil-container">

    <img src="Pictures/user.png" alt="Usuario" class="user-avatar">

    <h2>Nire profila</h2>

    <p><strong>Erabiltzailea:</strong> <?= htmlspecialchars($usuario['erabiltzailea']) ?></p>
    <p><strong>Izena:</strong> <?= htmlspecialchars($usuario['izena']) ?></p>
    <p><strong>Abizena:</strong> <?= htmlspecialchars($usuario['abizenak']) ?></p>
    <p><strong>Nan:</strong> <?= htmlspecialchars($usuario['Nan']) ?></p>
    <p><strong>Helbidea:</strong> <?= htmlspecialchars($usuario['helbidea']) ?></p>
    <p><strong>Email:</strong> <?= htmlspecialchars($usuario['email']) ?></p>

</main>

<footer>
  <div class="footer-content">
    <div class="footer-left">
      <h3>Re-Tech</h3>
      <p>&copy; 2025 Eskubide guztiak erreserbatuta</p>
    </div>
    <div class="footer-center">
      <p>Helbidea: Arranomendia, 2, 20240 Ordizia, Gipuzkoa</p>
      <p>Email: contacto@miweb.com</p>
      <p>Tel: +34 600 123 456</p>
    </div>
    <div class="footer-right">
      <h4>Gure sare sozialak</h4>
      <ul>
        <li><a href="#">Facebook</a></li>
        <li><a href="#">Instagram</a></li>
        <li><a href="#">Twitter</a></li>
      </ul>
    </div>
  </div>
</footer>

</body>
</html>
