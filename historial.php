<?php
session_start();
include("conexion.php");

// Verificar que el usuario está logueado
if (!isset($_SESSION['erabiltzailea'])) {
    header("Location: Login.php");
    exit();
}

// Obtener rol del usuario
$rol = $_SESSION['rol'];

// Obtener el ID del cliente desde la sesión
$erabiltzailea = $_SESSION['erabiltzailea'];

$sql_bz = "SELECT Bz_id FROM bezeroak WHERE erabiltzailea='$erabiltzailea' LIMIT 1";
$result_bz = mysqli_query($conn, $sql_bz);
if (!$result_bz || mysqli_num_rows($result_bz) == 0) {
    die("No se encontró el cliente.");
}
$fila_bz = mysqli_fetch_assoc($result_bz);
$Bz_id = $fila_bz['Bz_id'];

// Sacar los pedidos de este cliente con sus productos y ruta de factura
$sql_pedidos = "
SELECT pe.P_id AS pedido_id, pe.fecha, pe.estado_entrega, pe.total_pedido, pe.faktura,
       pp.Pr_id, pp.izena AS producto_nombre, pp.kopurua, pp.pr_kostu_totala, p.irudia
FROM pedidos pe
JOIN pedido_productos pp ON pe.P_id = pp.P_id
JOIN produktuak p ON pp.Pr_id = p.Pr_id
WHERE pe.Bz_id = $Bz_id
ORDER BY pe.fecha ASC, pe.P_id ASC
";

$resultado = mysqli_query($conn, $sql_pedidos);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Historial de Pedidos</title>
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

<div class="historial-container">
    <h2>Erosketa historiala</h2>

    <?php
    if ($resultado && mysqli_num_rows($resultado) > 0) {
        $pedido_actual = 0;
        $total_pedido = 0;
        $productos_pedido = [];
        $pdf_mostrado = false;

        while ($fila = mysqli_fetch_assoc($resultado)) {
            // Nuevo pedido
            if ($pedido_actual != $fila['pedido_id']) {

                // Cerrar pedido anterior
                if ($pedido_actual != 0) {
                    // Mostrar total del pedido anterior como fila final
                    echo "<tr class='pedido-total'>
                            <td colspan='3'>Total pedido:</td>
                            <td>$total_pedido €</td>
                            <td></td>
                          </tr>";
                    echo "</table></div>";
                }

                $pedido_actual = $fila['pedido_id'];
                $total_pedido = 0;
                $productos_pedido = [];

                // Reiniciar flag del PDF para este pedido
                $pdf_mostrado = false;

                echo "<div class='pedido'>";
                echo "<h3>Pedido ID: " . $fila['pedido_id'] . 
                     " | Data: " . $fila['fecha'] . 
                     " | Egoera: " . $fila['estado_entrega'] . "</h3>";

                echo "<table class='historial-table'>
                        <tr>
                            <th>Produktua</th>
                            <th>Irudia</th>
                            <th>Kopurua</th>
                            <th>Guztirako prezioa</th>
                            <th>TICKET</th>
                        </tr>";

                $ruta_pdf = $fila['faktura']; // ruta del PDF
            }

            // Mostrar cada producto
            echo "<tr>
                    <td>" . htmlspecialchars($fila['producto_nombre']) . "</td>
                    <td><img src='" . htmlspecialchars($fila['irudia']) . "'></td>
                    <td>" . $fila['kopurua'] . "</td>
                    <td>" . $fila['pr_kostu_totala'] . " €</td>";

            // PDF solo si estado_entrega = 'enviado' y no se ha mostrado aún
            if ($fila['estado_entrega'] === 'enviado' && !empty($ruta_pdf) && !$pdf_mostrado) {
                echo "<td rowspan='" . mysqli_num_rows(mysqli_query($conn,
                    "SELECT * FROM pedido_productos WHERE P_id = ".$pedido_actual)) . "'>
                        <a href='" . htmlspecialchars($ruta_pdf) . "' target='_blank'>
                            <button>Descargar PDF</button>
                        </a>
                      </td>";
                $pdf_mostrado = true;
            } elseif (!$pdf_mostrado) {
                echo "<td></td>";
            }

            echo "</tr>";

            $total_pedido += $fila['pr_kostu_totala'];
        }

        // Último pedido
        echo "<tr class='pedido-total'>
                <td colspan='3'>Total pedido:</td>
                <td>$total_pedido €</td>
                <td></td>
              </tr>";
        echo "</table></div>";

    } else {
        echo "<p>Ez daukezu erosketarik.</p>";
    }
    ?>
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
