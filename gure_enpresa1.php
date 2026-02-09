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
    <title>Gure enpresa | Re-Tech</title>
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

<main class="empresa-bloque">
  <div class="landing-container">

    <!-- Bloque izquierdo: texto + imagen -->
    <div class="landing-left">
      <div class="info-block">
        <div class="texto">
          <h1>Re-Tech</h1>
          <p><strong>Re-Tech</strong> gara, Bilbon kokatutako enpresa bat, <strong>gailu elektronikoak fabrikatzen, saltzen eta konpontzen</strong> espezializatua. Teknologia aurreratua eta jasangarritasuna uztartzen ditugu, kalitatezko produktuak eta zerbitzuak eskaintzeko partikularrei eta enpresei.</p>
          <h2>Zer egiten dugu?</h2>
          <p>Ordenagailuak, tabletak eta smartphone-ak fabrikatzen ditugu, baita sistema eragileak, osagarriak eta gailu elektroniko osoak saltzen ere. Era berean, <strong>konponketa eta birgaitze</strong> zerbitzuak eskaintzen ditugu: bezero edo enpresek saltzeko edo konpontzeko ekarritako gailuak jasotzen ditugu, eta haien osagaiak berrerabiliz gailu berriak fabrikatzen ditugu, hondakinen murrizketa eta zirkulu ekonomikoaren sustapena lortuz.</p>
        </div>
        <img src="Pictures/goierri_eskola.png" alt="Goierri Eskola" class="landing-img">
      </div>

      <h2>Gure filosofia</h2>
      <p><strong>Helburua:</strong> Kalitate handiko, jasangarria eta irisgarria den teknologia sortzea eta banatzea, gure bezeroei konektatuta egoten eta berritzeko aukera emanez.</p>
      <p><strong>Ikuspegia:</strong> Elektronika arduratsuan lider izatea, berrikuntza teknologikoa eta praktikak jasangarri eta etikoak konbinatuz gure produktuen bizitza zikloan zehar.</p>
      <p><strong>Balioak:</strong> Berrikuntza, jasangarritasuna, gardentasuna, gizarte-erantzunkizuna eta bezeroaren asebetetzearekiko konpromisoa.</p>

      <h2>Gure zerbitzu nagusiak</h2>
      <ul>
        <li>Gailu elektronikoen fabrikazioa (ordenagailuak, tabletak, smartphone-ak).</li>
        <li>Gailuen, sistema eragileen eta osagarrien salmenta.</li>
        <li>Gailuen konponketa, birgaitzea eta birziklatzea.</li>
        <li>Erabilitako gailuen jasotzea osagaiak berrerabiltzeko.</li>
        <li>Enpresei eta partikularrei aholkularitza teknikoa eta laguntza pertsonalizatua.</li>
      </ul>

      <h2>Ingurumenean duen konpromisoa</h2>
      <p><strong>Re-Tech</strong>-en sinesten dugu teknologia arduratsuan. Hori dela eta, fabrikatzen ditugun gailu bakoitzak ahal den neurrian material birziklatuak erabiltzen ditu, eta gure produkzio-prozesuen eragina gutxitzen dugu. Helburua da produktu berritzaileak eskaintzea, planetaren kalterik gabe.</p>
    </div>

    <!-- Columna derecha: mapa + noticias -->
    <aside class="landing-right">
      <div class="info-block">
        <iframe
          src="https://www.google.com/maps?q=Arranomendia+2+20240+Ordizia+Gipuzkoa&hl=es&z=16&output=embed"
          class="mapa"
          allowfullscreen=""
          loading="lazy"
          referrerpolicy="no-referrer-when-downgrade">
        </iframe>

        <h2>Azken Berriak</h2>
        <div class="noticias-compact">
          <div class="noticia-compact">
            <img src="Pictures/data.png" alt="Noticia 1">
            <div class="info">
              <h3>Etorkizuna datuen inguruan biratzen da</h3>
              <p class="resumen">2025eko martxoaren 9a — Datuak bihurtu dira gaur egungo baliabiderik baliotsuena, eta enpresek zein erakundeek adimen artifizialaren eta analisiaren bidez erabakiak gidatzen dituzte.</p>
              <a href="Berria11.php" class="ver-mas">Gehiago ikusi</a>
            </div>
          </div>
          <div class="noticia-compact">
            <img src="Pictures/cuantico.png" alt="Noticia 2">
            <div class="info">
              <h3>Espainiako lehen ordenagailu kuantikoa Bartzelonan aurkeztu dute</h3>
              <p class="resumen">Bartzelona, 2025eko otsailaren 6a — Barcelona Supercomputing Center-ek Espainiako lehen ordenagailu kuantikoa aurkeztu du, teknologia guztiz europarrarekin egina.</p>
              <a href="Berria22.php" class="ver-mas">Gehiago ikusi</a>
            </div>
          </div>
          <div class="noticia-compact">
            <img src="Pictures/open.png" alt="Noticia 3">
            <div class="info">
              <h3>Málagak OpenSouthCode 2025 hartuko du, software librearen ekitaldi nagusia</h3>
              <p class="resumen">Málaga, 2025eko maiatzaren 22a — OpenSouthCode 2025ek ehunka garatzaile eta ikertzaile bilduko ditu software librearen eta teknologia etikoaren alde.</p>
              <a href="Berria33.php" class="ver-mas">Gehiago ikusi</a>
            </div>
          </div>
        </div>
      </div>
    </aside>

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
