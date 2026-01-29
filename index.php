<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Denda</title>
    <link rel="stylesheet" href="diseinua.css">
</head>

<?php
include("conexion.php");
?>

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

<main class="productos">

<?php
$sql = "SELECT izena, deskripzioa, prezioa, irudia 
        FROM produktuak 
        WHERE egoera = 'Konponduta'";

$resultado = mysqli_query($conn, $sql);

if ($resultado && mysqli_num_rows($resultado) > 0) {

    while ($fila = mysqli_fetch_assoc($resultado)) {

        // Si no hay imagen, usamos una por defecto
        $rutaImagen = !empty($fila['irudia']) 
            ? $fila['irudia'] 
            : "Pictures/default.png";
        ?>

        <div class="producto">
            <img src="<?php echo htmlspecialchars($rutaImagen); ?>" 
                 alt="<?php echo htmlspecialchars($fila['izena']); ?>">

            <div class="info">
                <h3><?php echo htmlspecialchars($fila['izena']); ?></h3>

                <p><?php echo nl2br(htmlspecialchars($fila['deskripzioa'])); ?></p>

                <p>
                    <strong>PREZIOA:</strong>
                    <?php echo htmlspecialchars($fila['prezioa']); ?> €
                </p>
            </div>
        </div>

        <?php
    }

} else {
    echo "<p>Ez dago produkturik eskuragarri.</p>";
}
?>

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
