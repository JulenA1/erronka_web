<?php
session_start();
include("conexion.php");

if (!isset($_SESSION['erabiltzailea'])) {
    header("Location: Login.php");
    exit();
}

// Obtener Bz_id del usuario
$erabiltzailea = $_SESSION['erabiltzailea'];
$sql_bz = "SELECT Bz_id FROM bezeroak WHERE erabiltzailea='$erabiltzailea' LIMIT 1";
$res_bz = mysqli_query($conn, $sql_bz);
$fila_bz = mysqli_fetch_assoc($res_bz);
$bz_id = $fila_bz['Bz_id'];

// Obtener carrito activo
$sql_carrito = "SELECT C_id FROM carritos WHERE Bz_id='$bz_id' AND estado='activo' LIMIT 1";
$res_carrito = mysqli_query($conn, $sql_carrito);

if (mysqli_num_rows($res_carrito) > 0) {
    $fila_carrito = mysqli_fetch_assoc($res_carrito);
    $c_id = $fila_carrito['C_id'];

    // Obtener productos del carrito
    $sql_productos = "SELECT cp.*, p.irudia 
                      FROM carrito_productos cp
                      JOIN produktuak p ON cp.Pr_id = p.Pr_id
                      WHERE cp.C_id='$c_id'";
    $res_productos = mysqli_query($conn, $sql_productos);
} else {
    $res_productos = false;
}

// PROCESAR COMPRA
if (isset($_POST['comprar']) && $res_productos && mysqli_num_rows($res_productos) > 0) {
    // Calcular total del carrito
    $total_pedido = 0;
    $sql_total = "SELECT SUM(pr_kostu_totala) AS total FROM carrito_productos WHERE C_id='$c_id'";
    $res_total = mysqli_query($conn, $sql_total);
    $fila_total = mysqli_fetch_assoc($res_total);
    $total_pedido = $fila_total['total'];

    // Insertar pedido
    $sql_insert_pedido = "INSERT INTO pedidos (Bz_id, total_pedido) VALUES ('$bz_id', '$total_pedido')";
    mysqli_query($conn, $sql_insert_pedido);
    $p_id = mysqli_insert_id($conn);

    // Copiar productos al pedido
    $sql_productos_carrito = "SELECT * FROM carrito_productos WHERE C_id='$c_id'";
    $res_productos_carrito = mysqli_query($conn, $sql_productos_carrito);

    while ($fila = mysqli_fetch_assoc($res_productos_carrito)) {
        $pr_id = $fila['Pr_id'];
        $izena = mysqli_real_escape_string($conn, $fila['izena']);
        $kopurua = $fila['kopurua'];
        $pr_kostu_totala = $fila['pr_kostu_totala'];

        $sql_insert_pp = "INSERT INTO pedido_productos (P_id, Pr_id, izena, kopurua, pr_kostu_totala)
                          VALUES ('$p_id', '$pr_id', '$izena', '$kopurua', '$pr_kostu_totala')";
        mysqli_query($conn, $sql_insert_pp);
    }

    // Vaciar carrito
    $sql_vaciar = "DELETE FROM carrito_productos WHERE C_id='$c_id'";
    mysqli_query($conn, $sql_vaciar);

    echo "<p style='color:green; font-weight:bold; text-align:center;'>¡Compra realizada correctamente! Pedido ID: $p_id</p>";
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
<div class="carrito-container">
    <h2>Tu Carrito</h2>

<?php
if ($res_productos && mysqli_num_rows($res_productos) > 0) {
    echo "<form method='post'>";
    echo "<table>";
    echo "<tr>
            <th>Foto</th>
            <th>Producto</th>
            <th>Precio unitario (€)</th>
            <th>Cantidad</th>
            <th>Precio total (€)</th>
          </tr>";

    $total_general = 0;

    while ($fila = mysqli_fetch_assoc($res_productos)) {
        $foto = !empty($fila['irudia']) ? $fila['irudia'] : "Pictures/default.png";
        $total_general += $fila['pr_kostu_totala'];
        $precio_unitario = $fila['pr_kostu_totala'] / $fila['kopurua'];

        echo "<tr>";
        echo "<td><img src='".htmlspecialchars($foto)."' alt='".htmlspecialchars($fila['izena'])."'></td>";
        echo "<td>".htmlspecialchars($fila['izena'])."</td>";
        echo "<td>".number_format($precio_unitario, 2)."</td>";
        echo "<td>".$fila['kopurua']."</td>";
        echo "<td>".number_format($fila['pr_kostu_totala'], 2)."</td>";
        echo "</tr>";
    }

    echo "<tr class='total-row'>
            <td colspan='4'><strong>Total general</strong></td>
            <td><strong>".number_format($total_general, 2)." €</strong></td>
          </tr>";
    echo "</table>";

    echo "<div style='text-align:right; margin-top:10px;'>";
    echo "<button type='submit' name='comprar' class='comprar-btn'>Comprar</button>";
    echo "</div>";
    echo "</form>";
} else {
    echo "<p>El carrito está vacío.</p>";
}
?>
</div> <!-- cierre carrito-container -->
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
