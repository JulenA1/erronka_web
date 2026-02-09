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
      <img src="Pictures/cuantico.png" alt="Noticia 2">
      <div class="info">
        <h3>Espainiako lehen ordenagailu kuantikoa Bartzelonan aurkeztu dute</h3>
        <p>
Bartzelona, 2025eko otsailaren 6a.  
Barcelona Supercomputing Center (BSC) erakundeak Espainiako lehen ordenagailu kuantikoa aurkeztu du, erabat teknologia europarrarekin egina.  
Proiektua Quantum Spain ekimenaren barruan garatu da, eta 9 milioi euroko inbertsioa jaso du Europako Funts Digitalen bidez.  
Makina berriak "MareNostrum 5" superordenagailu ospetsuarekin egingo du lan, bi sistemak elkar osatuz. Helburua da konputazio-ahalmen kuantikoa erabiltzea arazo konplexuak konpontzeko: adibidez, materialen portaera aztertzeko, trafiko-sareak optimizatzeko edo medikuntza pertsonalizatuan simulazioak egiteko.  
Ordenagailu kuantikoaren funtzionamendua qubit delako unitateetan oinarritzen da, bit tradizionalak ez bezala egoera anitzetan egon daitezkeenak. Horrek aukera ematen du milaka kalkulu paralelo egitea eta abiadura-jauzi handia lortzea.  
Proiektuaren arduradunek nabarmendu dute lorpen honek “Europako burujabetza teknologikoa indartzen duela”, eta Espainiak posizio estrategikoa lortzen duela ikerketa kuantikoaren esparruan.  
Horrez gain, BSCk prestakuntza-programa berezi bat abiarazi du gazte ikertzaileentzat eta ingeniarientzat, teknologia kuantikoaren belaunaldi berria trebatzeko asmoz.
   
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