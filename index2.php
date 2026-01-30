<?php
session_start();

if (!isset($_SESSION['erabiltzailea'])) {
    header("Location: Login.php");
    exit();
}

include("conexion.php");

// Obtener Bz_id del usuario logueado
$erabiltzailea = $_SESSION['erabiltzailea'];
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
    $pr_id = intval($_POST['pr_id']);
    $izena = mysqli_real_escape_string($conn, $_POST['izena']);
    $prezioa = floatval($_POST['prezioa']);
    $kopurua = 1;

    // Comprobar si el producto ya está en el carrito
    $sql_check = "SELECT * FROM carrito_productos WHERE C_id='$c_id' AND Pr_id='$pr_id' LIMIT 1";
    $res_check = mysqli_query($conn, $sql_check);

    if (mysqli_num_rows($res_check) > 0) {
        $fila_cp = mysqli_fetch_assoc($res_check);
        $nueva_cantidad = $fila_cp['kopurua'] + 1;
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
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Denda</title>
    <link rel="stylesheet" href="diseinua.css">
</head>
<body>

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
$sql = "SELECT Pr_id, izena, deskripzioa, prezioa, irudia FROM produktuak WHERE egoera='Konponduta'";
$resultado = mysqli_query($conn, $sql);

if ($resultado && mysqli_num_rows($resultado) > 0) {
    while ($fila = mysqli_fetch_assoc($resultado)) {
        $rutaImagen = !empty($fila['irudia']) ? $fila['irudia'] : "Pictures/default.png";
        ?>
        <div class="producto">
            <img src="<?php echo htmlspecialchars($rutaImagen); ?>" alt="<?php echo htmlspecialchars($fila['izena']); ?>">
            <div class="info">
                <h3><?php echo htmlspecialchars($fila['izena']); ?></h3>
                <p><?php echo nl2br(htmlspecialchars($fila['deskripzioa'])); ?></p>
                <p><strong>PREZIOA:</strong> <?php echo htmlspecialchars($fila['prezioa']); ?> €</p>

                <form method="post">
                    <input type="hidden" name="pr_id" value="<?php echo $fila['Pr_id']; ?>">
                    <input type="hidden" name="izena" value="<?php echo htmlspecialchars($fila['izena']); ?>">
                    <input type="hidden" name="prezioa" value="<?php echo $fila['prezioa']; ?>">
                    <button type="submit" name="add_to_cart" class="ver-mas">Erosi</button>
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
