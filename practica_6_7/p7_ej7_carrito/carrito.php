<?php
session_start();
include("../config.php");

if (!isset($_SESSION['carrito'])) {
    $_SESSION['carrito'] = array();
}

// Quitar un producto o vaciar el carrito
if (isset($_GET['quitar'])) {
    unset($_SESSION['carrito'][intval($_GET['quitar'])]);
}
if (isset($_GET['vaciar'])) {
    $_SESSION['carrito'] = array();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>Carrito de compras</title>
<link rel="stylesheet" href="../estilos.css">
</head>
<body>
<h1>Carrito de compras</h1>
<?php
if (count($_SESSION['carrito']) == 0) {
    echo "<p>El carrito está vacío.</p>";
} else {
    // Se buscan en la base los datos de los productos que están en el carrito
    $link = conectar("Compras");
    $ids = implode(",", array_map("intval", array_keys($_SESSION['carrito'])));
    $vResultado = mysqli_query($link, "SELECT * FROM catalogo WHERE id IN ($ids) ORDER BY producto")
        or die("Error en la consulta: " . mysqli_error($link));

    $total = 0;
    echo "<table>\n<tr><th>Producto</th><th>Precio</th><th>Cantidad</th><th>Subtotal</th><th></th></tr>\n";
    while ($fila = mysqli_fetch_array($vResultado)) {
        $cantidad = $_SESSION['carrito'][$fila['id']];
        $subtotal = $fila['precio'] * $cantidad;
        $total += $subtotal;
        echo "<tr>";
        echo "<td>" . htmlspecialchars($fila['producto']) . "</td>";
        echo "<td>$ " . number_format($fila['precio'], 2, ',', '.') . "</td>";
        echo "<td>$cantidad</td>";
        echo "<td>$ " . number_format($subtotal, 2, ',', '.') . "</td>";
        echo "<td><a href='carrito.php?quitar=" . $fila['id'] . "'>Quitar</a></td>";
        echo "</tr>\n";
    }
    echo "<tr><th colspan='3'>Total</th><th>$ " . number_format($total, 2, ',', '.') . "</th><th></th></tr>\n";
    echo "</table>\n";
    echo "<p><a href='carrito.php?vaciar=1'>Vaciar carrito</a></p>";

    mysqli_free_result($vResultado);
    mysqli_close($link);
}
?>
<p><a href="index.php">Seguir comprando</a></p>
</body>
</html>
