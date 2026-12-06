<?php
// La cookie "contador" guarda en el cliente cuántas veces se accedió a esta página
if (isset($_COOKIE['contador'])) {
    $visitas = intval($_COOKIE['contador']) + 1;
} else {
    $visitas = 1;
}
// Se guarda el nuevo valor por un año. setcookie() tiene que llamarse antes de escribir texto.
setcookie("contador", $visitas, time() + 60 * 60 * 24 * 365);
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>Contador con cookies</title>
<link rel="stylesheet" href="../estilos.css">
</head>
<body>
<?php if ($visitas == 1) { ?>
  <h1>¡Bienvenido!</h1>
  <p>Es la primera vez que visita esta página.</p>
<?php } else { ?>
  <h1>Hola de nuevo</h1>
  <p>Usted visitó esta página <b><?php echo $visitas; ?></b> veces.</p>
<?php } ?>
<p><a href="contador.php">Recargar</a></p>
</body>
</html>
