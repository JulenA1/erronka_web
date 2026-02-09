<?php
session_start();
include("conexion.php");

// Recuperar rol del usuario logueado
$rol = $_SESSION['rol']; // siempre existe según tu base de datos
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Berriak | Re-Tech</title>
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
                <li><a href="historial.php">Historiala</a></li>
                <li><a href="logout.php">Irten</a></li>
            </ul>
        </li>
        <li>
            <a href="Carrito.php">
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
<main class="noticias">
  <div class="noticia">
    <img src="Pictures/data.png" alt="Noticia 1">
    <div class="info">
      <h3>Etorkizuna datuen inguruan biratzen da</h3>
      <p class="resumen">2025eko martxoaren 9a — Datuak bihurtu dira gaur egungo baliabiderik baliotsuena, eta enpresek zein erakundeek adimen artifizialaren eta analisiaren bidez erabakiak gidatzen dituzte.</p>
      <a href="Berria11.php" class="ver-mas">Gehiago ikusi</a>
    </div>
  </div>

  <div class="noticia">
    <img src="Pictures/cuantico.png" alt="Noticia 2">
    <div class="info">
      <h3>Espainiako lehen ordenagailu kuantikoa Bartzelonan aurkeztu dute</h3>
      <p class="resumen">Bartzelona, 2025eko otsailaren 6a — Barcelona Supercomputing Center-ek Espainiako lehen ordenagailu kuantikoa aurkeztu du, teknologia guztiz europarrarekin egina.</p>
      <a href="Berria22.php" class="ver-mas">Gehiago ikusi</a>
    </div>
  </div>

  <div class="noticia">
    <img src="Pictures/open.png" alt="Noticia 3">
    <div class="info">
      <h3>Málagak OpenSouthCode 2025 hartuko du, software librearen ekitaldi nagusia</h3>
      <p class="resumen">Málaga, 2025eko maiatzaren 22a — OpenSouthCode 2025ek ehunka garatzaile eta ikertzaile bilduko ditu software librearen eta teknologia etikoaren alde.</p>
      <a href="Berria33.php" class="ver-mas">Gehiago ikusi</a>
    </div>
  </div>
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
