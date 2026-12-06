<?php
include("../config.php");
$link = conectar("Capitales");
$mensaje = "";

// Paso 3: se guardan los cambios
if (isset($_POST['guardar'])) {
    $id         = intval($_POST['id']);
    $ciudad     = mysqli_real_escape_string($link, trim($_POST['ciudad']));
    $pais       = mysqli_real_escape_string($link, trim($_POST['pais']));
    $habitantes = intval($_POST['habitantes']);
    $superficie = floatval($_POST['superficie']);
    $tieneMetro = isset($_POST['tieneMetro']) ? 1 : 0;

    if ($ciudad == "" || $pais == "") {
        $mensaje = "<p class='error'>La ciudad y el país son obligatorios.</p>";
    } else {
        $sql = "UPDATE ciudades SET ciudad = '$ciudad', pais = '$pais', habitantes = $habitantes,
                superficie = $superficie, tieneMetro = $tieneMetro WHERE id = $id";
        mysqli_query($link, $sql) or die("Error en la modificación: " . mysqli_error($link));
        $mensaje = "<p class='ok'>Los datos de la ciudad se modificaron.</p>";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>Modificación de ciudad</title>
<link rel="stylesheet" href="../estilos.css">
</head>
<body>
<h1>Modificación de ciudad</h1>
<?php echo $mensaje; ?>
<?php
if (isset($_GET['id'])) {
    // Paso 2: se muestran los datos de la ciudad elegida para editarlos
    $id = intval($_GET['id']);
    $vResultado = mysqli_query($link, "SELECT * FROM ciudades WHERE id = $id")
        or die("Error en la consulta: " . mysqli_error($link));
    $fila = mysqli_fetch_array($vResultado);
    mysqli_free_result($vResultado);

    if (!$fila) {
        echo "<p class='error'>No existe una ciudad con ese id.</p>";
    } else {
?>
<form action="modificacion.php" method="post">
  <input type="hidden" name="id" value="<?php echo $fila['id']; ?>">
  <label>Ciudad: <input type="text" name="ciudad" maxlength="60" value="<?php echo htmlspecialchars($fila['ciudad']); ?>"></label>
  <label>País: <input type="text" name="pais" maxlength="60" value="<?php echo htmlspecialchars($fila['pais']); ?>"></label>
  <label>Habitantes: <input type="number" name="habitantes" min="0" value="<?php echo $fila['habitantes']; ?>"></label>
  <label>Superficie: <input type="number" name="superficie" min="0" step="0.01" value="<?php echo $fila['superficie']; ?>"></label>
  <label><input type="checkbox" name="tieneMetro" value="1" <?php if ($fila['tieneMetro'] == 1) echo "checked"; ?>> Tiene metro</label>
  <p><input type="submit" name="guardar" value="Guardar cambios"></p>
</form>
<?php
    }
} else {
    // Paso 1: se elige la ciudad a modificar
    $vResultado = mysqli_query($link, "SELECT id, ciudad, pais FROM ciudades ORDER BY ciudad")
        or die("Error en la consulta: " . mysqli_error($link));
?>
<form action="modificacion.php" method="get">
  <label>Ciudad a modificar:
    <select name="id">
<?php
    while ($fila = mysqli_fetch_array($vResultado)) {
        echo "<option value='" . $fila['id'] . "'>" . htmlspecialchars($fila['ciudad'] . " (" . $fila['pais'] . ")") . "</option>\n";
    }
    mysqli_free_result($vResultado);
?>
    </select>
  </label>
  <p><input type="submit" value="Editar"></p>
</form>
<?php
}
mysqli_close($link);
?>
<p><a href="modificacion.php">Elegir otra ciudad</a> | <a href="index.html">Volver al menú</a></p>
</body>
</html>
