<?php
session_start();

if (!isset($_SESSION['erabiltzailea'])) {
    header("Location: Login.php");
    exit();
}
?>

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
            <li><a href="logout.php">Saioa itxi</a></li>
        </ul>
    </li>

    <li>
        <img src="Pictures/carrito.png" class="logo" alt="Carrito">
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

                <a class="ver-mas">Erosi</a>

                <div class="product-rating">
                    <h4>Produktua baloratu:</h4>

                    <div class="stars">
                        <input type="radio" name="rating_<?php echo md5($fila['izena']); ?>" value="5"><label>&#9733;</label>
                        <input type="radio" name="rating_<?php echo md5($fila['izena']); ?>" value="4"><label>&#9733;</label>
                        <input type="radio" name="rating_<?php echo md5($fila['izena']); ?>" value="3"><label>&#9733;</label>
                        <input type="radio" name="rating_<?php echo md5($fila['izena']); ?>" value="2"><label>&#9733;</label>
                        <input type="radio" name="rating_<?php echo md5($fila['izena']); ?>" value="1"><label>&#9733;</label>
                    </div>

                    <textarea placeholder="Idatzi zure iritzia..." rows="3"></textarea>
                    <button type="button">Bidali</button>
                </div>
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
