<?php
// Titulares del periódico, uno por tipo de noticia
$titulares = array(
    "politica"  => array("Noticia política", "El Congreso debate hoy el nuevo presupuesto nacional"),
    "economica" => array("Noticia económica", "La inflación de noviembre fue la más baja del año"),
    "deportiva" => array("Noticia deportiva", "Rosario Central ganó el clásico y es puntero del torneo"),
);

// Si existe la cookie se muestra solo ese titular; si no, se muestran los tres
if (isset($_COOKIE['titular']) && array_key_exists($_COOKIE['titular'], $titulares)) {
    $mostrar = array($_COOKIE['titular']);
} else {
    $mostrar = array_keys($titulares);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>El Diario</title>
<link rel="stylesheet" href="../estilos.css">
</head>
<body>
<h1>El Diario</h1>

<?php
foreach ($mostrar as $tipo) {
    echo "<h3>" . $titulares[$tipo][0] . "</h3>\n";
    echo "<p>" . $titulares[$tipo][1] . "</p>\n";
}
?>

<hr>
<form action="guardar.php" method="post">
  <p>¿Qué titular desea ver al entrar al diario?</p>
  <label><input type="radio" name="titular" value="politica" checked> Noticia política</label>
  <label><input type="radio" name="titular" value="economica"> Noticia económica</label>
  <label><input type="radio" name="titular" value="deportiva"> Noticia deportiva</label>
  <p><input type="submit" value="Guardar preferencia"></p>
</form>
<p><a href="borrar.php">Borrar la preferencia (ver todos los titulares)</a></p>
</body>
</html>
