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

 <div class="formulario-container">
    <div class="formulario login-form">
      <h2>ERREGISTRATU</h2>
      <form action="#" method="post">
	  <label for="name">izena eta abizena</label>
        <input type="text" id="name" name="name" placeholder="izena eta abizena" required>
		
		<label for="email">Email</label>
        <input type="text" id="email" name="email" placeholder="adibidea@gmail.com" required>
		
        <label for="username">Erabiltzailea</label>
        <input type="text" id="username" name="username" placeholder="zure erabiltzailea" required>

        <label for="password">Pasahitza</label>
        <input type="password" id="password" name="password" placeholder="zure pasahitza" required>

        <button type="submit">Erregistratu</button>
      </form>
	  <p>¿Kontu bat daukezu? <a href="Login.php">Login egin</a></p>
    </div>
  </div>
</body>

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
