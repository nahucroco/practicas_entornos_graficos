<?php
// Se continúa la sesión para recuperar los valores guardados en la página anterior
session_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>Datos de la sesión</title>
<link rel="stylesheet" href="../estilos.css">
</head>
<body>
<h1>Datos recuperados de la sesión</h1>
<?php if (isset($_SESSION['usuario'])) { ?>
  <p>Usuario: <b><?php echo htmlspecialchars($_SESSION['usuario']); ?></b></p>
  <p>Clave: <b><?php echo htmlspecialchars($_SESSION['clave']); ?></b></p>
<?php } else { ?>
  <p class="error">No hay datos en la sesión. <a href="pagina1.php">Ingrese primero sus datos</a>.</p>
<?php } ?>
</body>
</html>
