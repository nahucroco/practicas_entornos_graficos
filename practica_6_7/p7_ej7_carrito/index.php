<?php
session_start();
include("../config.php");

// El carrito se guarda en la sesión como un array: id del producto => cantidad
if (!isset($_SESSION['carrito'])) {
    $_SESSION['carrito'] = array();
}

$mensaje = "";
if (isset($_POST['agregar'])) {
    $id = intval($_POST['id']);
    $cantidad = max(1, intval($_POST['cantidad']));
    if (isset($_SESSION['carrito'][$id])) {
        $_SESSION['carrito'][$id] += $cantidad;
    } else {
        $_SESSION['carrito'][$id] = $cantidad;
    }
    $mensaje = "<p class='ok'>Producto agregado al carrito.</p>";
}

$link = conectar("Compras");
$vResultado = mysqli_query($link, "SELECT * FROM catalogo ORDER BY producto")
    or die("Error en la consulta: " . mysqli_error($link));
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>Catálogo</title>
<link rel="stylesheet" href="../estilos.css">
</head>
<body>
<h1>Catálogo de productos</h1>
<?php echo $mensaje; ?>
<p><a href="carrito.php">Ver carrito (<?php echo array_sum($_SESSION['carrito']); ?> productos)</a></p>
<table>
  <tr><th>Producto</th><th>Precio</th><th>Cantidad</th></tr>
<?php
while ($fila = mysqli_fetch_array($vResultado)) {
?>
  <tr>
    <td><?php echo htmlspecialchars($fila['producto']); ?></td>
    <td>$ <?php echo number_format($fila['precio'], 2, ',', '.'); ?></td>
    <td>
      <form action="index.php" method="post">
        <input type="hidden" name="id" value="<?php echo $fila['id']; ?>">
        <input type="number" name="cantidad" value="1" min="1" style="width: 50px;">
        <input type="submit" name="agregar" value="Agregar">
      </form>
    </td>
  </tr>
<?php
}
mysqli_free_result($vResultado);
mysqli_close($link);
?>
</table>
</body>
</html>
