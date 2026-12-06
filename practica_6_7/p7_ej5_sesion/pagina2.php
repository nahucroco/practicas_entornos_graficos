<?php
// Se inicia la sesión y se crean las dos variables de sesión con los datos del formulario
session_start();
$_SESSION['usuario'] = isset($_POST['usuario']) ? trim($_POST['usuario']) : "";
$_SESSION['clave']   = isset($_POST['clave'])   ? $_POST['clave']         : "";
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>Variables de sesión creadas</title>
<link rel="stylesheet" href="../estilos.css">
</head>
<body>
<h1>Datos guardados</h1>
<p>Se crearon las variables de sesión <b>usuario</b> y <b>clave</b>.</p>
<p><a href="pagina3.php">Ir a la tercera página</a></p>
</body>
</html>
