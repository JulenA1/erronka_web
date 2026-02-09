<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formularioa</title>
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
  <main class="formulario-container">
    <div class="formulario">
      <h2>Kontaktun jartzeko.</h2>
      <p>Formulario hau osatu zure datuekin.</p>

      <form action="#" method="post">
        <label for="arrazoia">Aukeratu mezuaren arrazoia:</label>
        <select id="arrazoia" name="arrazoia" required>
          <option value="">-- Aukeratu aukera bat --</option>
          <option value="erosketa">Erosketa edo produktuari buruzko informazioa</option>
          <option value="konponketa">Gailu baten konponketa</option>
          <option value="salmenta">Gailu bat saltzea</option>
        </select>
	
    <label for="produktua">Produktuaren izena:</label>
    <input type="text" id="produktua" name="produktua" placeholder="Adierazi zein produktu den">
    
		<label for "kopurua">ekipo kopurua:</label>
		<input type="kopurua" id="kopurua" name ="kopurua" placeholder="konpontzeko edo saltzeko baldin bada.">
		
        <label for="mensaje">Deskribapena:</label>
        <textarea id="mensaje" name="mensaje" rows="4" placeholder="Adierazi zure egoera"></textarea>

        <button type="submit">Bidali</button>
      </form>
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
