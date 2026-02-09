<?php
include("conexion.php");
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT erabiltzailea, rol 
            FROM bezeroak 
            WHERE erabiltzailea = ? 
            AND pasahitza = ?
            LIMIT 1";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ss", $username, $password);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) === 1) {

        $user = mysqli_fetch_assoc($result);

        // Guardar sesión
        $_SESSION['erabiltzailea'] = $user['erabiltzailea'];
        $_SESSION['rol'] = $user['rol'];

        // TODOS VAN AL MISMO INDEX
        header("Location: index1.php");
        exit();

    } else {
        $error = "Erabiltzailea edo pasahitza okerra da.";
    }
}
?>

<!DOCTYPE html>
<html lang="eu">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Re-Tech | Login</title>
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
    <h2>LOGIN EGIN</h2>

    <?php
    if (isset($error)) {
        echo "<p style='color:red; text-align:center;'>$error</p>";
    }
    ?>

    <form method="post">
      <label for="username">Erabiltzailea</label>
      <input type="text" id="username" name="username" placeholder="Zure erabiltzailea" required>

      <label for="password">Pasahitza</label>
      <input type="password" id="password" name="password" placeholder="Zure pasahitza" required>

      <button type="submit">Sartu</button>
    </form>

    <p>¿Ez daukezu konturik? <a href="Erregistratu.php">Erregistratu</a></p>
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
        <li><a href="">Facebook</a></li>
        <li><a href="">Instagram</a></li>
        <li><a href="">Twitter</a></li>
      </ul>
    </div>

  </div>
</footer>

</body>
</html>
