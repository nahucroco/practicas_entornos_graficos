<?php
// Para borrar una cookie se la vuelve a crear con una fecha de expiración en el pasado
setcookie("titular", "", time() - 3600);
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>Preferencia borrada</title>
<link rel="stylesheet" href="../estilos.css">
</head>
<body>
<h1>Preferencia borrada</h1>
<p>Se borró la cookie. Al volver al diario se van a mostrar los tres titulares.</p>
<p><a href="index.php">Volver al diario</a></p>
</body>
</html>
