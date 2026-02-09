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

<body>
  <main class="noticias">
    <div class="noticia">
      <img src="Pictures/data.png" alt="Noticia 1">
      <div class="info">
        <h3>Etorkizuna datuen inguruan biratzen da</h3>
        <p>
2025eko martxoaren 9a.  
Gaur egun, datuak dira enpresen eta erakundeen baliabide estrategiko nagusia. Sektore guztiek —industria, osasuna, hezkuntza edo administrazio publikoa— datuen analisia eta adimen artifiziala (AA) erabiltzen dituzte erabakiak modu eraginkorragoan hartzeko.  
AA sistemek aukera ematen dute milioika datu segundo gutxitan aztertzeko, eta horri esker aurreikuspenezko analisiak eta prozesuen optimizazioa gero eta errazagoak dira.  
Hala ere, adituek ohartarazi dute arriskuak ere badaudela: datuen pribatutasuna, gardentasuna eta algoritmoen bidezko diskriminazio posibleak dira etorkizuneko erronka nagusiak.  
Europako Batasunak eta Espainiako Gobernuak araudi berriak prestatzen ari dira datuen erabilera arduratsua eta etikoa bermatzeko.  
Bestalde, enpresa askok jada "data-driven" (datuetan oinarritutako) estrategia ezarri dute, eta horrek lanpostu berriak sortu ditu datu-zientzialari, analista eta ingeniari informatikoen artean.  
Etorkizun digitalean, datuen kudeaketa arduratsua eta adimen artifizialaren kontrol etikoa izango dira gizarte aurreratu baten zutabe nagusiak.
   
          <!-- todo el contenido completo de la noticia -->
        </p>
        <a href="berriak2.php" class="ver-mas">Itzuli</a>
      </div>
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