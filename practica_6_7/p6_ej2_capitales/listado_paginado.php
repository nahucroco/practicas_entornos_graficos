<?php
include("../config.php");
$link = conectar("Capitales");

$por_pagina = 3;

// Cantidad total de registros y de páginas
$vResultado = mysqli_query($link, "SELECT COUNT(*) FROM ciudades")
    or die("Error en la consulta: " . mysqli_error($link));
$fila = mysqli_fetch_array($vResultado);
$total = $fila[0];
mysqli_free_result($vResultado);
$total_paginas = max(1, ceil($total / $por_pagina));

// Página actual (la 1 si no se indica o si es inválida)
$pagina = isset($_GET['pagina']) ? intval($_GET['pagina']) : 1;
if ($pagina < 1 || $pagina > $total_paginas) {
    $pagina = 1;
}
$desde = ($pagina - 1) * $por_pagina;

$vResultado = mysqli_query($link, "SELECT * FROM ciudades ORDER BY id LIMIT $desde, $por_pagina")
    or die("Error en la consulta: " . mysqli_error($link));
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>Listado paginado de ciudades</title>
<link rel="stylesheet" href="../estilos.css">
</head>
<body>
<h1>Listado de ciudades (página <?php echo $pagina; ?> de <?php echo $total_paginas; ?>)</h1>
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
mysqli_free_result($vResultado);
mysqli_close($link);
?>
</table>

<p>
<?php
// Enlaces de navegación entre páginas
if ($pagina > 1) {
    echo "<a href='listado_paginado.php?pagina=" . ($pagina - 1) . "'>&laquo; Anterior</a> ";
}
for ($i = 1; $i <= $total_paginas; $i++) {
    if ($i == $pagina) {
        echo "<b>$i</b> ";
    } else {
        echo "<a href='listado_paginado.php?pagina=$i'>$i</a> ";
    }
}
if ($pagina < $total_paginas) {
    echo "<a href='listado_paginado.php?pagina=" . ($pagina + 1) . "'>Siguiente &raquo;</a>";
}
?>
</p>
<p><a href="index.html">Volver al menú</a></p>
</body>
</html>
