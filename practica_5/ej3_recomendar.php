<?php
// Ejercicio 3: un visitante recomienda el sitio a un amigo

// Dirección del sitio que se recomienda
$sitio = "http://" . $_SERVER['HTTP_HOST'] . dirname($_SERVER['PHP_SELF']) . "/";
$errores = array();
$enviado = false;

$nombre       = isset($_POST['nombre'])       ? trim($_POST['nombre'])       : "";
$email        = isset($_POST['email'])        ? trim($_POST['email'])        : "";
$nombre_amigo = isset($_POST['nombre_amigo']) ? trim($_POST['nombre_amigo']) : "";
$email_amigo  = isset($_POST['email_amigo'])  ? trim($_POST['email_amigo'])  : "";
$comentario   = isset($_POST['comentario'])   ? trim($_POST['comentario'])   : "";

if (isset($_POST['recomendar'])) {
    if ($nombre == "") {
        $errores[] = "Ingrese su nombre.";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errores[] = "Ingrese su e-mail correctamente.";
    }
    if ($nombre_amigo == "") {
        $errores[] = "Ingrese el nombre de su amigo.";
    }
    if (!filter_var($email_amigo, FILTER_VALIDATE_EMAIL)) {
        $errores[] = "Ingrese el e-mail de su amigo correctamente.";
    }
    if (preg_match("/[\r\n]/", $nombre . $email . $nombre_amigo . $email_amigo)) {
        $errores[] = "Los datos ingresados no son válidos.";
    }

    if (count($errores) == 0) {
        $asunto = "$nombre te recomienda un sitio web";

        $cuerpo = "
        <html><body>
          <p>Hola " . htmlspecialchars($nombre_amigo) . ":</p>
          <p>" . htmlspecialchars($nombre) . " visitó nuestro sitio y pensó que te podría interesar.</p>";
        if ($comentario != "") {
            $cuerpo .= "<p>Te dejó este mensaje:<br><i>" . nl2br(htmlspecialchars($comentario)) . "</i></p>";
        }
        $cuerpo .= "
          <p>Podés visitarlo en: <a href='$sitio'>$sitio</a></p>
          <p>¡Saludos!</p>
        </body></html>";

        $encabezados  = "MIME-Version: 1.0\r\n";
        $encabezados .= "Content-type: text/html; charset=UTF-8\r\n";
        $encabezados .= "From: Sitio web <no-responder@ejemplo.com>\r\n";
        $encabezados .= "Reply-To: $nombre <$email>\r\n";

        if (mail($email_amigo, $asunto, $cuerpo, $encabezados)) {
            $enviado = true;
        } else {
            $errores[] = "No se pudo enviar la recomendación. Intente más tarde.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>Recomendar el sitio</title>
<style>
  body { font-family: Arial, Helvetica, sans-serif; margin: 30px; }
  label { display: block; margin-top: 10px; }
  input[type=text], textarea { width: 320px; }
  .error { color: #cc0000; }
  .ok { color: #006600; }
</style>
</head>
<body>
<h1>Recomendá este sitio a un amigo</h1>

<?php if ($enviado) { ?>
  <p class="ok">¡Gracias, <?php echo htmlspecialchars($nombre); ?>! Le enviamos la recomendación a <?php echo htmlspecialchars($nombre_amigo); ?>.</p>
  <p><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>">Recomendar a otro amigo</a></p>
<?php } else { ?>
  <?php if (count($errores) > 0) { ?>
    <ul class="error">
      <?php foreach ($errores as $error) { echo "<li>$error</li>"; } ?>
    </ul>
  <?php } ?>

  <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post">
    <label>Tu nombre:<br>
      <input type="text" name="nombre" value="<?php echo htmlspecialchars($nombre); ?>"></label>
    <label>Tu e-mail:<br>
      <input type="text" name="email" value="<?php echo htmlspecialchars($email); ?>"></label>
    <label>Nombre de tu amigo:<br>
      <input type="text" name="nombre_amigo" value="<?php echo htmlspecialchars($nombre_amigo); ?>"></label>
    <label>E-mail de tu amigo:<br>
      <input type="text" name="email_amigo" value="<?php echo htmlspecialchars($email_amigo); ?>"></label>
    <label>Comentario (opcional):<br>
      <textarea name="comentario" rows="4"><?php echo htmlspecialchars($comentario); ?></textarea></label>
    <p><input type="submit" name="recomendar" value="Recomendar"></p>
  </form>
<?php } ?>
</body>
</html>
