<?php
session_start();
include("conexion.php");

if (isset($_POST['register'])) {

    // Recoger y limpiar datos del formulario
    $izena = mysqli_real_escape_string($conn, $_POST['name']);
    $abizenak = mysqli_real_escape_string($conn, $_POST['surname']);
    $nan = mysqli_real_escape_string($conn, $_POST['nan']);
    $helbidea = mysqli_real_escape_string($conn, $_POST['address']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $erabiltzailea = mysqli_real_escape_string($conn, $_POST['username']);
    $pasahitza = mysqli_real_escape_string($conn, $_POST['password']); // Guardar sin encriptar
    $rol = mysqli_real_escape_string($conn, $_POST['rol']); // Recoger rol

    // Comprobar si el usuario o email ya existe
    $check = "SELECT * FROM bezeroak WHERE erabiltzailea='$erabiltzailea' OR email='$email' LIMIT 1";
    $result = mysqli_query($conn, $check);
    
    if (mysqli_num_rows($result) > 0) {
        $error = "Erabiltzaile edo email hori dagoeneko existitzen da.";
    } else {
        // Insertar datos en la tabla bezeroak
        $sql = "INSERT INTO bezeroak 
                (izena, abizenak, Nan, helbidea, email, erabiltzailea, pasahitza, rol) 
                VALUES 
                ('$izena', '$abizenak', '$nan', '$helbidea', '$email', '$erabiltzailea', '$pasahitza', '$rol')";

        if (mysqli_query($conn, $sql)) {
            // Obtener ID del usuario recién creado
            $bz_id = mysqli_insert_id($conn);

            // Guardar datos en la sesión
            $_SESSION['Bz_id'] = $bz_id;
            $_SESSION['erabiltzailea'] = $erabiltzailea;
            $_SESSION['izena'] = $izena;
            $_SESSION['rol'] = $rol;

            // Redirigir según rol
            if ($rol === 'hornitzaile') {
                header("Location: index2.php");
            } else {
                header("Location: index1.php");
            }
            exit();
        } else {
            $error = "Errorea: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="eu">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Re-Tech | Erregistratu</title>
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

    <?php
    if (isset($error)) {
        echo "<p style='color:red;'>$error</p>";
    }
    ?>

    <form action="#" method="post">
      <label for="name">Izena</label>
      <input type="text" id="name" name="name" placeholder="Izena" required>

      <label for="surname">Abizenak</label>
      <input type="text" id="surname" name="surname" placeholder="Abizenak" required>

      <label for="nan">Nan</label>
      <input type="text" id="nan" name="nan" placeholder="Nan" required>

      <label for="address">Helbidea</label>
      <input type="text" id="address" name="address" placeholder="Helbidea" required>

      <label for="email">Email</label>
      <input type="email" id="email" name="email" placeholder="adibidea@gmail.com" required>

      <label for="rol">Aukeratu bezero edo hornitzaile izan:</label>
      <select id="rol" name="rol" required>
        <option value="">-- Aukeratu aukera bat --</option>
        <option value="bezeroa">Bezeroa</option>
        <option value="hornitzaile">Hornitzaile</option>
      </select>

      <label for="username">Erabiltzailea</label>
      <input type="text" id="username" name="username" placeholder="Zure erabiltzailea" required>

      <label for="password">Pasahitza</label>
      <input type="password" id="password" name="password" placeholder="Zure pasahitza" required>

      <button type="submit" name="register">Erregistratu</button>
    </form>
    <p>¿Kontu bat daukezu? <a href="Login.php">Login egin</a></p>
  </div>
</div>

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
