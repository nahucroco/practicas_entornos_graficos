<?php
session_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>Página de alumnos</title>
<link rel="stylesheet" href="../estilos.css">
</head>
<body>
<?php if (isset($_SESSION['nombre'])) { ?>
  <h1>Bienvenido/a, <?php echo htmlspecialchars($_SESSION['nombre']); ?></h1>
  <p>Esta página es solo para alumnos registrados.</p>
<?php } else { ?>
  <h1>Acceso denegado</h1>
  <p class="error">No puede visitar esta página. <a href="index.php">Ingrese con su mail</a>.</p>
<?php } ?>
</body>
</html>
