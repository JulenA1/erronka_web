<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Berriak</title>
	<link rel="stylesheet" href="diseinua.css">

</head>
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
</header>
<body>
  <main class="empresa-bloque">
<h1>Guri buruz</h1>
<p><strong>Re-Tech</strong> gara, <strong>Ordizian (Gipuzkoa)</strong>, Arranomendia kaleko 2. zenbakian kokatutako enpresa bat. <strong>Gailu elektronikoak fabrikatzen, saltzen eta konpontzen</strong> espezializatuta gaude.  
Gure pasioa soluzio teknologiko berritzaileak sortzea da, berrikuntza eta jasangarritasuna uztartuz. Helburua da partikularrei zein enpresei kalitate handiko produktuak eskaintzea, ingurumenaren errespetua eta berrerabilpena sustatuz.  
Ordizia, Gipuzkoako bihotzean kokatua, inguru estrategiko batean dago: Donostiatik gertu eta Euskadiko berrikuntza-sarearekin lotuta, gure bezeroei zerbitzu azkar eta hurbila eskaintzeko aukera ematen diguna.</p>
<iframe
  src="https://www.google.com/maps?q=Arranomendia+2+20240+Ordizia+Gipuzkoa&hl=es&z=16&output=embed"
  width="100%"
  height="350"
  style="border:0;"
  allowfullscreen=""
  loading="lazy"
  referrerpolicy="no-referrer-when-downgrade">
</iframe>
    <h2>Zer egiten dugu?</h2>
    <p>Ordenagailuak, tabletak eta smartphone-ak fabrikatzen ditugu, baita sistema eragileak, osagarriak eta gailu elektroniko osoak saltzen ere. Era berean, <strong>konponketa eta birgaitze</strong> zerbitzuak eskaintzen ditugu: bezero edo enpresek saltzeko edo konpontzeko ekarritako gailuak jasotzen ditugu, eta haien osagaiak berrerabiliz gailu berriak fabrikatzen ditugu, hondakinen murrizketa eta zirkulu ekonomikoaren sustapena lortuz.</p>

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
