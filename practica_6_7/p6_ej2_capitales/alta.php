<?php
include("../config.php");
$mensaje = "";

if (isset($_POST['guardar'])) {
    $link = conectar("Capitales");

    $ciudad     = mysqli_real_escape_string($link, trim($_POST['ciudad']));
    $pais       = mysqli_real_escape_string($link, trim($_POST['pais']));
    $habitantes = intval($_POST['habitantes']);
    $superficie = floatval($_POST['superficie']);
    $tieneMetro = isset($_POST['tieneMetro']) ? 1 : 0;

    if ($ciudad == "" || $pais == "") {
        $mensaje = "<p class='error'>La ciudad y el país son obligatorios.</p>";
    } else {
        $sql = "INSERT INTO ciudades (ciudad, pais, habitantes, superficie, tieneMetro)
                VALUES ('$ciudad', '$pais', $habitantes, $superficie, $tieneMetro)";
        mysqli_query($link, $sql) or die("Error en el alta: " . mysqli_error($link));
        $mensaje = "<p class='ok'>La ciudad se agregó con el id " . mysqli_insert_id($link) . ".</p>";
    }
    mysqli_close($link);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>Alta de ciudad</title>
<link rel="stylesheet" href="../estilos.css">
</head>
<body>
<h1>Alta de ciudad</h1>
<?php echo $mensaje; ?>
<form action="alta.php" method="post">
  <label>Ciudad: <input type="text" name="ciudad" maxlength="60"></label>
  <label>País: <input type="text" name="pais" maxlength="60"></label>
  <label>Habitantes: <input type="number" name="habitantes" min="0" value="0"></label>
  <label>Superficie: <input type="number" name="superficie" min="0" step="0.01" value="0"></label>
  <label><input type="checkbox" name="tieneMetro" value="1"> Tiene metro</label>
  <p><input type="submit" name="guardar" value="Guardar"></p>
</form>
<p><a href="index.html">Volver al menú</a></p>
</body>
</html>
