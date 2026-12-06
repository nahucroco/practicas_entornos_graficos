<?php
// Estilos disponibles: valor => nombre que ve el usuario
$estilos = array("claro" => "Claro", "oscuro" => "Oscuro", "verde" => "Verde");

// Si el usuario eligió un estilo, se guarda en una cookie por 30 días
if (isset($_POST['estilo']) && array_key_exists($_POST['estilo'], $estilos)) {
    setcookie("estilo", $_POST['estilo'], time() + 60 * 60 * 24 * 30);
    $estilo = $_POST['estilo'];
} elseif (isset($_COOKIE['estilo']) && array_key_exists($_COOKIE['estilo'], $estilos)) {
    // Si no eligió ahora, se usa el que tenía guardado
    $estilo = $_COOKIE['estilo'];
} else {
    // Primera visita: estilo por defecto
    $estilo = "claro";
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>Página configurable</title>
<link rel="stylesheet" href="estilo_<?php echo $estilo; ?>.css">
</head>
<body>
<h1>Página con estilo configurable</h1>
<p>Estilo actual: <b><?php echo $estilos[$estilo]; ?></b>. La página recuerda el estilo elegido aunque la cierre y vuelva a entrar.</p>

<form action="index.php" method="post">
  <fieldset>
    <legend>Elija el aspecto de la página</legend>
<?php
foreach ($estilos as $valor => $nombre) {
    $marcado = ($valor == $estilo) ? "checked" : "";
    echo "<label><input type='radio' name='estilo' value='$valor' $marcado> $nombre</label><br>\n";
}
?>
    <input type="submit" value="Aplicar">
  </fieldset>
</form>

<h2>Contenido de ejemplo</h2>
<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
<p><a href="https://www.frro.utn.edu.ar/">Un enlace de ejemplo</a></p>
</body>
</html>
