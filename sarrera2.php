<!DOCTYPE html>
<html lang="eu">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Re-Tech | Sarrera</title>
  <link rel="stylesheet" href="diseinua.css">
</head>
<body>

<header>
  <div class="nav-bar">
    <nav>
      <img src="Pictures/logo.png" class="logo" alt="Re-Tech Logo">
      <ul class="center-menu">
        <li><a href="sarrera2.php">Sarrera</a></li>
        <li><a href="index2.php">Denda</a></li>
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
<main class="empresa-bloque">
  <div class="landing-container">

    <!-- Bloque izquierdo: texto + imagen -->
    <div class="landing-left">
      <div class="info-block">
        <div class="texto">
          <h1>Re-Tech</h1> <p><strong>Re-Tech</strong> gara, Bilbon kokatutako enpresa bat, <strong>gailu elektronikoak fabrikatzen, saltzen eta konpontzen</strong> espezializatua. Teknologia aurreratua eta jasangarritasuna uztartzen ditugu, kalitatezko produktuak eta zerbitzuak eskaintzeko partikularrei eta enpresei.</p>
         <h2>Zer egiten dugu?</h2> <p>Ordenagailuak, tabletak eta smartphone-ak fabrikatzen ditugu, baita sistema eragileak, osagarriak eta gailu elektroniko osoak saltzen ere. Era berean, <strong>konponketa eta birgaitze</strong> zerbitzuak eskaintzen ditugu: bezero edo enpresek saltzeko edo konpontzeko ekarritako gailuak jasotzen ditugu, eta haien osagaiak berrerabiliz gailu berriak fabrikatzen ditugu, hondakinen murrizketa eta zirkulu ekonomikoaren sustapena lortuz.</p>
        </div>
        <img src="Pictures/goierri_eskola.png" alt="Goierri Eskola" class="landing-img">
      </div>

      <!-- NUEVO BLOQUE DE PRODUCTOS -->
      <section class="productos-destacados">
        <h2>Produktu berriak</h2>
        <div class="productos">
          <div class="producto">
            <img src="Pictures/windows10iso.png" alt="Windows 10 Pro">
            <div class="info">
              <h3>Windows 10 pro</h3>
              <p>Windows 10 pro sistema eragilea.</p>
              <p><strong>PREZIOA:</strong> 99€</p>
              <a class="ver-mas" href="index1.php">Produktuak ikustera joan</a>
            </div>
          </div>
          <div class="producto">
            <img src="Pictures/monitor.png" alt="Monitor Alurin">
            <div class="info">
              <h3>Monitor Alurin CoreVision</h3>
              <p>Monitorearen ezaugarriak: Modeloa ALU-22-100IPSLite-F</p>
              <p><strong>PREZIOA:</strong> 199€</p>
              <a class="ver-mas" href="index1.php">Produktuak ikustera joan</a>
            </div>
          </div>
          <div class="producto">
            <img src="Pictures/teclado_raton.png" alt="Teclado y Ratón">
            <div class="info">
              <h3>Essential MK20 Combo</h3>
              <p>Teclatu eta saguaren combo.</p>
              <p><strong>PREZIOA:</strong> 49€</p>
              <a class="ver-mas" href="index1.php">Produktuak ikustera joan</a>
            </div>
          </div>
          <!-- Puedes añadir más productos aquí -->
        </div>
      </section>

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
    
    <!-- Sección izquierda -->
    <div class="footer-left">
      <h3>Re-Tech</h3>
      <p>&copy; 2025 Eskubide guztiak erreserbatuta</p>
    </div>

    <!-- Sección central -->
    <div class="footer-center">
      <p>Helbidea: Arranomendia, 2, 20240 Ordizia, Gipuzkoa</p>
      <p>Email: contacto@miweb.com</p>
      <p>Tel: +34 600 123 456</p>
    </div>

    <!-- Sección derecha -->
    <div class="footer-right">
      <h4>Gure sare sozialak</h4>
      <ul>
        <li><a href="">Facebook</a></li>
        <li><a href="">Instagram</a></li>
        <li><a href="">Twitter</a></li>
      </ul>
    </div>

  </div>
</footer>

</body>
</html>
