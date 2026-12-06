<?php
include("../config.php");
$link = conectar("Capitales");
$mensaje = "";

if (isset($_POST['eliminar'])) {
    $id = intval($_POST['id']);
    mysqli_query($link, "DELETE FROM ciudades WHERE id = $id")
        or die("Error en la baja: " . mysqli_error($link));
    if (mysqli_affected_rows($link) > 0) {
        $mensaje = "<p class='ok'>La ciudad se eliminó.</p>";
    } else {
        $mensaje = "<p class='error'>No existe una ciudad con ese id.</p>";
    }
}

$vResultado = mysqli_query($link, "SELECT id, ciudad, pais FROM ciudades ORDER BY ciudad")
    or die("Error en la consulta: " . mysqli_error($link));
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>Baja de ciudad</title>
<link rel="stylesheet" href="../estilos.css">
</head>
<body>
<h1>Baja de ciudad</h1>
<?php echo $mensaje; ?>
<?php if (mysqli_num_rows($vResultado) == 0) { ?>
  <p>No hay ciudades cargadas.</p>
<?php } else { ?>
<form action="baja.php" method="post" onsubmit="return confirm('¿Seguro que desea eliminar la ciudad?');">
  <label>Ciudad a eliminar:
    <select name="id">
<?php
    while ($fila = mysqli_fetch_array($vResultado)) {
        echo "<option value='" . $fila['id'] . "'>" . htmlspecialchars($fila['ciudad'] . " (" . $fila['pais'] . ")") . "</option>\n";
    }
?>
    </select>
  </label>
  <p><input type="submit" name="eliminar" value="Eliminar"></p>
</form>
<?php
}
mysqli_free_result($vResultado);
mysqli_close($link);
?>
<p><a href="index.html">Volver al menú</a></p>
</body>
</html>
