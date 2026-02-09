<?php
session_start();
include("conexion.php");

// Verificar sesión
if (!isset($_SESSION['erabiltzailea'])) {
    header("Location: Login.php");
    exit();
}

$erabiltzailea = $_SESSION['erabiltzailea'];
$rol = $_SESSION['rol'] ?? 'bezeroa';

// Obtener Bz_id del usuario logueado
$sql_bz = "SELECT Bz_id FROM bezeroak WHERE erabiltzailea='$erabiltzailea' LIMIT 1";
$res_bz = mysqli_query($conn, $sql_bz);
$fila_bz = mysqli_fetch_assoc($res_bz);
$bz_id = $fila_bz['Bz_id'];

// Buscar carrito activo
$sql_carrito = "SELECT C_id FROM carritos WHERE Bz_id='$bz_id' AND estado='activo' LIMIT 1";
$res_carrito = mysqli_query($conn, $sql_carrito);

if (mysqli_num_rows($res_carrito) > 0) {
    $fila_carrito = mysqli_fetch_assoc($res_carrito);
    $c_id = $fila_carrito['C_id'];
} else {
    // Crear carrito nuevo
    $sql_nuevo = "INSERT INTO carritos (Bz_id) VALUES ('$bz_id')";
    mysqli_query($conn, $sql_nuevo);
    $c_id = mysqli_insert_id($conn);
}

// Procesar "Agregar al carrito"
if (isset($_POST['add_to_cart'])) {
    $pr_id   = intval($_POST['pr_id']);
    $izena   = mysqli_real_escape_string($conn, $_POST['izena']);
    $prezioa = floatval($_POST['prezioa']);
    $kopurua = intval($_POST['kopurua']);

    if ($kopurua < 1) $kopurua = 1;

    // Comprobar si el producto ya está en el carrito
    $sql_check = "SELECT * FROM carrito_productos WHERE C_id='$c_id' AND Pr_id='$pr_id' LIMIT 1";
    $res_check = mysqli_query($conn, $sql_check);

    if (mysqli_num_rows($res_check) > 0) {
        $fila_cp = mysqli_fetch_assoc($res_check);
        $nueva_cantidad = $fila_cp['kopurua'] + $kopurua;
        $nuevo_total = $prezioa * $nueva_cantidad;
        $sql_update = "UPDATE carrito_productos 
                       SET kopurua='$nueva_cantidad', pr_kostu_totala='$nuevo_total' 
                       WHERE CP_id=" . $fila_cp['CP_id'];
        mysqli_query($conn, $sql_update);
    } else {
        $pr_kostu_totala = $prezioa * $kopurua;
        $sql_insert = "INSERT INTO carrito_productos (C_id, Pr_id, izena, kopurua, pr_kostu_totala) 
                       VALUES ('$c_id', '$pr_id', '$izena', '$kopurua', '$pr_kostu_totala')";
        mysqli_query($conn, $sql_insert);
    }
}
?>

<!DOCTYPE html>
<html lang="eu">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Denda | Re-Tech</title>
    <link rel="stylesheet" href="diseinua.css">
</head>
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
        <?php if ($rol === 'hornitzaile'): ?>
        <li><a href="hornitu.php">Hornitu</a></li>
        <?php endif; ?>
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
    userIcon.addEventListener("click", function(e) {
        e.stopPropagation();
        dropdown.style.display = dropdown.style.display === "block" ? "none" : "block";
    });
    document.addEventListener("click", function() {
        dropdown.style.display = "none";
    });
});
</script>

<main class="productos">

<?php
$sql = "SELECT Pr_id, izena, deskripzioa, prezioa, irudia FROM produktuak WHERE egoera='konponduta'";
$resultado = mysqli_query($conn, $sql);

if ($resultado && mysqli_num_rows($resultado) > 0) {
    while ($fila = mysqli_fetch_assoc($resultado)) {
        $rutaImagen = !empty($fila['irudia']) ? $fila['irudia'] : "Pictures/default.png";
?>
    <div class="producto">
        <img src="<?= htmlspecialchars($rutaImagen) ?>" alt="<?= htmlspecialchars($fila['izena']) ?>">

        <div class="info">
            <h3><?= htmlspecialchars($fila['izena']) ?></h3>
            <p><?= nl2br(htmlspecialchars($fila['deskripzioa'])) ?></p>
            <p><strong>PREZIOA:</strong> <?= $fila['prezioa'] ?> €</p>

            <form method="post" class="form-carrito">
                <input type="hidden" name="pr_id" value="<?= $fila['Pr_id'] ?>">
                <input type="hidden" name="izena" value="<?= htmlspecialchars($fila['izena']) ?>">
                <input type="hidden" name="prezioa" value="<?= $fila['prezioa'] ?>">

                <label>Kantitatea:</label>
                <input type="number" name="kopurua" min="1" value="1">

                <button type="submit" name="add_to_cart" class="ver-mas">
                    Erosi
                </button>
            </form>
        </div>
    </div>
<?php
    }
} else {
    echo "<p>No hay productos disponibles.</p>";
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
      <p>Helbidea: Arranomendia, 2, 20240 Ordizia</p>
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
