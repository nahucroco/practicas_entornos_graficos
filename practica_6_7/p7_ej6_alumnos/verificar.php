<?php
session_start();
include("../config.php");

$link = conectar("base2");
$mail = isset($_POST['mail']) ? mysqli_real_escape_string($link, trim($_POST['mail'])) : "";

$vResultado = mysqli_query($link, "SELECT nombre FROM alumnos WHERE mail = '$mail'")
    or die("Error en la consulta: " . mysqli_error($link));

if ($fila = mysqli_fetch_array($vResultado)) {
    // El mail existe: se guarda el nombre del alumno en una variable de sesión
    $_SESSION['nombre'] = $fila['nombre'];
    $encontrado = true;
} else {
    // Si no existe, se borra un nombre que hubiera quedado de un ingreso anterior
    unset($_SESSION['nombre']);
    $encontrado = false;
}
mysqli_free_result($vResultado);
mysqli_close($link);
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>Verificación</title>
<link rel="stylesheet" href="../estilos.css">
</head>
<body>
<h1>Verificación del alumno</h1>
<?php if ($encontrado) { ?>
  <p class="ok">El mail está registrado.</p>
<?php } else { ?>
  <p class="error">No existe un alumno con ese mail.</p>
<?php } ?>
<p><a href="bienvenida.php">Ir a la página de alumnos</a> | <a href="index.php">Volver</a></p>
</body>
</html>
