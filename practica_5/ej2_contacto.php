<?php
// Ejercicio 2: página de contacto para enviar consultas al webmaster

$webmaster = "webmaster@ejemplo.com";
$errores = array();
$enviado = false;

// Datos ingresados (vacíos la primera vez que se carga la página)
$nombre  = isset($_POST['nombre'])  ? trim($_POST['nombre'])  : "";
$email   = isset($_POST['email'])   ? trim($_POST['email'])   : "";
$asunto  = isset($_POST['asunto'])  ? trim($_POST['asunto'])  : "";
$mensaje = isset($_POST['mensaje']) ? trim($_POST['mensaje']) : "";

if (isset($_POST['enviar'])) {
    // Validación de los datos
    if ($nombre == "") {
        $errores[] = "Ingrese su nombre.";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errores[] = "Ingrese un e-mail válido.";
    }
    if ($asunto == "") {
        $errores[] = "Ingrese el asunto.";
    }
    if ($mensaje == "") {
        $errores[] = "Escriba su consulta.";
    }
    // Se impide que agreguen saltos de línea en los datos que van en los encabezados
    if (preg_match("/[\r\n]/", $nombre . $email . $asunto)) {
        $errores[] = "Los datos ingresados no son válidos.";
    }

    if (count($errores) == 0) {
        $cuerpo = "
        <html><body>
          <h2>Nueva consulta desde el sitio</h2>
          <p><b>Nombre:</b> " . htmlspecialchars($nombre) . "</p>
          <p><b>E-mail:</b> " . htmlspecialchars($email) . "</p>
          <p><b>Asunto:</b> " . htmlspecialchars($asunto) . "</p>
          <p><b>Consulta:</b><br>" . nl2br(htmlspecialchars($mensaje)) . "</p>
        </body></html>";

        $encabezados  = "MIME-Version: 1.0\r\n";
        $encabezados .= "Content-type: text/html; charset=UTF-8\r\n";
        $encabezados .= "From: Sitio web <no-responder@ejemplo.com>\r\n";
        $encabezados .= "Reply-To: $nombre <$email>\r\n";

        if (mail($webmaster, "Consulta: " . $asunto, $cuerpo, $encabezados)) {
            $enviado = true;
        } else {
            $errores[] = "No se pudo enviar la consulta. Intente más tarde.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>Contacto</title>
<style>
  body { font-family: Arial, Helvetica, sans-serif; margin: 30px; }
  label { display: block; margin-top: 10px; }
  input[type=text], textarea { width: 320px; }
  .error { color: #cc0000; }
  .ok { color: #006600; }
</style>
</head>
<body>
<h1>Contacto</h1>

<?php if ($enviado) { ?>
  <p class="ok">Gracias, <?php echo htmlspecialchars($nombre); ?>. Su consulta fue enviada al webmaster y le responderemos a la brevedad.</p>
  <p><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>">Enviar otra consulta</a></p>
<?php } else { ?>
  <p>Complete el formulario para enviar su consulta al webmaster.</p>

  <?php if (count($errores) > 0) { ?>
    <ul class="error">
      <?php foreach ($errores as $error) { echo "<li>$error</li>"; } ?>
    </ul>
  <?php } ?>

  <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post">
    <label>Nombre:<br>
      <input type="text" name="nombre" value="<?php echo htmlspecialchars($nombre); ?>"></label>
    <label>E-mail:<br>
      <input type="text" name="email" value="<?php echo htmlspecialchars($email); ?>"></label>
    <label>Asunto:<br>
      <input type="text" name="asunto" value="<?php echo htmlspecialchars($asunto); ?>"></label>
    <label>Consulta:<br>
      <textarea name="mensaje" rows="6"><?php echo htmlspecialchars($mensaje); ?></textarea></label>
    <p><input type="submit" name="enviar" value="Enviar"> <input type="reset" value="Borrar"></p>
  </form>
<?php } ?>
</body>
</html>
