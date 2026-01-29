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
        <li><a href="sarrera.php">Sarrera</a></li>
        <li><a href="index.php">Denda</a></li>
        <li><a href="gure_enpresa.php">Gure enpresa</a></li>
        <li><a href="berriak.php">Berriak</a></li>
        <li><a href="formularioa.php">Kontaktua</a></li>
      </ul>

      <ul class="right-menu">
        <li><a href="Login.php">Login</a></li>
      </ul>
    </nav>
  </div>
</header>
<body>
  <main class="formulario-container">
    <div class="formulario">
      <h2>Kontaktun jartzeko.</h2>
      <p>Formulario hau osatu zure datuekin.</p>

      <form action="#" method="post">
        <label for="nombre">Izena:</label>
        <input type="text" id="nombre" name="nombre" placeholder="Zure izena idatzi">

        <label for="email">Posta elektronikoa:</label>
        <input type="email" id="email" name="email" placeholder="adibidea@posta.com">

        <label for="arrazoia">Aukeratu mezuaren arrazoia:</label>
        <select id="arrazoia" name="arrazoia" required>
          <option value="">-- Aukeratu aukera bat --</option>
          <option value="erosketa">Erosketa edo produktuari buruzko informazioa</option>
          <option value="konponketa">Gailu baten konponketa</option>
          <option value="salmenta">Gailu bat saltzea</option>
        </select>
		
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
