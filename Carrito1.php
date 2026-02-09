<?php
session_start();
include("conexion.php");

if (!isset($_SESSION['erabiltzailea'])) {
    header("Location: Login.php");
    exit();
}

// Obtener Bz_id del usuario
$erabiltzailea = $_SESSION['erabiltzailea'];
$sql_bz = "SELECT Bz_id FROM bezeroak WHERE erabiltzailea=? LIMIT 1";
$stmt_bz = mysqli_prepare($conn, $sql_bz);
mysqli_stmt_bind_param($stmt_bz, "s", $erabiltzailea);
mysqli_stmt_execute($stmt_bz);
$res_bz = mysqli_stmt_get_result($stmt_bz);
$fila_bz = mysqli_fetch_assoc($res_bz);
$bz_id = $fila_bz['Bz_id'];

// Obtener carrito activo
$sql_carrito = "SELECT C_id FROM carritos WHERE Bz_id=? AND estado='activo' LIMIT 1";
$stmt_carrito = mysqli_prepare($conn, $sql_carrito);
mysqli_stmt_bind_param($stmt_carrito, "i", $bz_id);
mysqli_stmt_execute($stmt_carrito);
$res_carrito = mysqli_stmt_get_result($stmt_carrito);

if (mysqli_num_rows($res_carrito) > 0) {
    $fila_carrito = mysqli_fetch_assoc($res_carrito);
    $c_id = $fila_carrito['C_id'];

    // Obtener productos del carrito
    $sql_productos = "SELECT cp.*, p.irudia 
                      FROM carrito_productos cp
                      JOIN produktuak p ON cp.Pr_id = p.Pr_id
                      WHERE cp.C_id=?";
    $stmt_productos = mysqli_prepare($conn, $sql_productos);
    mysqli_stmt_bind_param($stmt_productos, "i", $c_id);
    mysqli_stmt_execute($stmt_productos);
    $res_productos = mysqli_stmt_get_result($stmt_productos);
} else {
    $res_productos = false;
}

// ACTUALIZAR CANTIDAD
if (isset($_POST['actualizar'])) {
    $pr_id = $_POST['pr_id'];
    $nueva_kant = (int)$_POST['kopurua'];
    if ($nueva_kant < 1) $nueva_kant = 1;

    // Recalcular precio total (solo tienes la columna pr_kostu_totala)
    $sql_precio = "SELECT pr_kostu_totala, kopurua FROM carrito_productos WHERE C_id=? AND Pr_id=? LIMIT 1";
    $stmt_precio = mysqli_prepare($conn, $sql_precio);
    mysqli_stmt_bind_param($stmt_precio, "ii", $c_id, $pr_id);
    mysqli_stmt_execute($stmt_precio);
    $res_precio = mysqli_stmt_get_result($stmt_precio);
    $fila_precio = mysqli_fetch_assoc($res_precio);

    $precio_unitario = $fila_precio['pr_kostu_totala'] / $fila_precio['kopurua'];
    $nuevo_total = $precio_unitario * $nueva_kant;

    $sql_update = "UPDATE carrito_productos SET kopurua=?, pr_kostu_totala=? WHERE C_id=? AND Pr_id=?";
    $stmt_update = mysqli_prepare($conn, $sql_update);
    mysqli_stmt_bind_param($stmt_update, "idii", $nueva_kant, $nuevo_total, $c_id, $pr_id);
    mysqli_stmt_execute($stmt_update);

    header("Location: Carrito.php"); // recargar para ver cambios
    exit();
}

// ELIMINAR PRODUCTO
if (isset($_POST['eliminar'])) {
    $pr_id = $_POST['pr_id'];
    $sql_delete = "DELETE FROM carrito_productos WHERE C_id=? AND Pr_id=?";
    $stmt_delete = mysqli_prepare($conn, $sql_delete);
    mysqli_stmt_bind_param($stmt_delete, "ii", $c_id, $pr_id);
    mysqli_stmt_execute($stmt_delete);

    header("Location: Carrito.php"); // recargar para ver cambios
    exit();
}

// PROCESAR COMPRA
if (isset($_POST['comprar']) && $res_productos && mysqli_num_rows($res_productos) > 0) {
    $total_pedido = 0;
    $sql_total = "SELECT SUM(pr_kostu_totala) AS total FROM carrito_productos WHERE C_id=?";
    $stmt_total = mysqli_prepare($conn, $sql_total);
    mysqli_stmt_bind_param($stmt_total, "i", $c_id);
    mysqli_stmt_execute($stmt_total);
    $res_total = mysqli_stmt_get_result($stmt_total);
    $fila_total = mysqli_fetch_assoc($res_total);
    $total_pedido = $fila_total['total'];

    $sql_insert_pedido = "INSERT INTO pedidos (Bz_id, total_pedido) VALUES (?, ?)";
    $stmt_insert = mysqli_prepare($conn, $sql_insert_pedido);
    mysqli_stmt_bind_param($stmt_insert, "id", $bz_id, $total_pedido);
    mysqli_stmt_execute($stmt_insert);
    $p_id = mysqli_insert_id($conn);

    $sql_productos_carrito = "SELECT * FROM carrito_productos WHERE C_id=?";
    $stmt_pc = mysqli_prepare($conn, $sql_productos_carrito);
    mysqli_stmt_bind_param($stmt_pc, "i", $c_id);
    mysqli_stmt_execute($stmt_pc);
    $res_pc = mysqli_stmt_get_result($stmt_pc);

    while ($fila = mysqli_fetch_assoc($res_pc)) {
        $pr_id = $fila['Pr_id'];
        $izena = $fila['izena'];
        $kopurua = $fila['kopurua'];
        $pr_kostu_totala = $fila['pr_kostu_totala'];

        $sql_insert_pp = "INSERT INTO pedido_productos (P_id, Pr_id, izena, kopurua, pr_kostu_totala)
                          VALUES (?, ?, ?, ?, ?)";
        $stmt_pp = mysqli_prepare($conn, $sql_insert_pp);
        mysqli_stmt_bind_param($stmt_pp, "iisid", $p_id, $pr_id, $izena, $kopurua, $pr_kostu_totala);
        mysqli_stmt_execute($stmt_pp);
    }

    $sql_vaciar = "DELETE FROM carrito_productos WHERE C_id=?";
    $stmt_vaciar = mysqli_prepare($conn, $sql_vaciar);
    mysqli_stmt_bind_param($stmt_vaciar, "i", $c_id);
    mysqli_stmt_execute($stmt_vaciar);

    echo "<p style='color:green; font-weight:bold; text-align:center;'>¡Compra realizada correctamente! Pedido ID: $p_id</p>";
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Carrito | Re-Tech</title>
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

<main class="productos">
<div class="carrito-container">
    <h2>Saskia</h2>

<?php
if ($res_productos && mysqli_num_rows($res_productos) > 0) {
    echo "<table>";
    echo "<tr>
            <th>Foto</th>
            <th>Produktua</th>
            <th>Prezio unitario (€)</th>
            <th>Kantitatea</th>
            <th>Prezio totala (€)</th>
            <th>Ezabatu</th>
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

        // FORMULARIO PARA ACTUALIZAR KANTIDAD
        echo "<td>
                <form method='post' style='display:flex; gap:5px; align-items:center;'>
                    <input type='number' name='kopurua' value='".$fila['kopurua']."' min='1' style='width:60px;'>
                    <input type='hidden' name='pr_id' value='".$fila['Pr_id']."'>
                    <button type='submit' name='actualizar'>Actualizar</button>
                </form>
              </td>";

        echo "<td>".number_format($fila['pr_kostu_totala'], 2)."</td>";

        // FORMULARIO PARA ELIMINAR
        echo "<td>
                <form method='post'>
                    <input type='hidden' name='pr_id' value='".$fila['Pr_id']."'>
                    <button type='submit' name='eliminar'>Ezabatu</button>
                </form>
              </td>";

        echo "</tr>";
    }

    echo "<tr class='total-row'>
            <td colspan='4'><strong>Total orokorra</strong></td>
            <td colspan='2'><strong>".number_format($total_general, 2)." €</strong></td>
          </tr>";
    echo "</table>";

    echo "<div style='text-align:right; margin-top:10px;'>";
    echo "<form method='post'><button type='submit' name='comprar' class='comprar-btn'>Erosi</button></form>";
    echo "</div>";

} else {
    echo "<p>Saskia hutsik dago.</p>";
}
?>

</div>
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
