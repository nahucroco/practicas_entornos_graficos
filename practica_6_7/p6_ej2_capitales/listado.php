<?php
include("../config.php");
$link = conectar("Capitales");
$vResultado = mysqli_query($link, "SELECT * FROM ciudades ORDER BY id")
    or die("Error en la consulta: " . mysqli_error($link));
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>Listado de ciudades</title>
<link rel="stylesheet" href="../estilos.css">
</head>
<body>
<h1>Listado de ciudades</h1>
<table>
  <tr>
    <th>Id</th><th>Ciudad</th><th>País</th><th>Habitantes</th><th>Superficie</th><th>Tiene metro</th>
  </tr>
<?php
while ($fila = mysqli_fetch_array($vResultado)) {
?>
  <tr>
    <td><?php echo $fila['id']; ?></td>
    <td><?php echo htmlspecialchars($fila['ciudad']); ?></td>
    <td><?php echo htmlspecialchars($fila['pais']); ?></td>
    <td><?php echo $fila['habitantes']; ?></td>
    <td><?php echo $fila['superficie']; ?></td>
    <td><?php echo $fila['tieneMetro'] == 1 ? "Sí" : "No"; ?></td>
  </tr>
<?php
}
?>
</table>
<p>Total: <?php echo mysqli_num_rows($vResultado); ?> ciudades.</p>
<?php
mysqli_free_result($vResultado);
mysqli_close($link);
?>
<p><a href="index.html">Volver al menú</a></p>
</body>
</html>
