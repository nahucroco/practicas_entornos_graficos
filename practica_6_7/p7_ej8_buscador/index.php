<?php
include("../config.php");
$buscar = isset($_GET['buscar']) ? trim($_GET['buscar']) : "";
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>Buscador de canciones</title>
<link rel="stylesheet" href="../estilos.css">
</head>
<body>
<h1>Buscador de canciones</h1>
<form action="index.php" method="get">
  <input type="text" name="buscar" value="<?php echo htmlspecialchars($buscar); ?>" placeholder="Canción o artista">
  <input type="submit" value="Buscar">
</form>
<?php
if ($buscar != "") {
    $link = conectar("prueba");
    // Se escapan los caracteres especiales, incluidos los comodines % y _ de LIKE
    $texto = addcslashes(mysqli_real_escape_string($link, $buscar), "%_");
    $vResultado = mysqli_query($link, "SELECT canciones FROM buscador WHERE canciones LIKE '%$texto%' ORDER BY canciones")
        or die("Error en la consulta: " . mysqli_error($link));

    $cantidad = mysqli_num_rows($vResultado);
    if ($cantidad == 0) {
        echo "<p>No se encontraron canciones para <b>" . htmlspecialchars($buscar) . "</b>.</p>";
    } else {
        echo "<p>Se encontraron $cantidad canciones para <b>" . htmlspecialchars($buscar) . "</b>:</p>\n<ul>\n";
        while ($fila = mysqli_fetch_array($vResultado)) {
            echo "<li>" . htmlspecialchars($fila['canciones']) . "</li>\n";
        }
        echo "</ul>\n";
    }
    mysqli_free_result($vResultado);
    mysqli_close($link);
}
?>
</body>
</html>
