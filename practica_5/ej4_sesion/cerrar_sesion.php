<?php
// Termina la sesión: se borran las variables de sesión y se destruye la sesión
session_start();
$total = isset($_SESSION['paginas_visitadas']) ? $_SESSION['paginas_visitadas'] : 0;
$_SESSION = array();
session_destroy();
?>
<!DOCTYPE html>
<html lang="es">
<head><meta charset="utf-8"><title>Sesión cerrada</title></head>
<body style="font-family: Arial, Helvetica, sans-serif;">
<h1>Sesión cerrada</h1>
<p>En esta sesión visitó <?php echo $total; ?> páginas. El contador volvió a cero.</p>
<p><a href="pagina1.php">Volver a la página 1</a></p>
</body>
</html>
