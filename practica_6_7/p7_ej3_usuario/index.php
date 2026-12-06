<?php
$mensaje = "";

// Al presionar el botón se crea la cookie con el nombre de usuario
if (isset($_POST['guardar'])) {
    $nombre = trim($_POST['usuario']);
    if ($nombre != "") {
        setcookie("usuario", $nombre, time() + 60 * 60 * 24 * 30);
        $_COOKIE['usuario'] = $nombre;   // para mostrarlo ya en esta misma carga
        $mensaje = "<p class='ok'>Se guardó el usuario.</p>";
    } else {
        $mensaje = "<p class='error'>Ingrese un nombre de usuario.</p>";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>Usuario con cookie</title>
<link rel="stylesheet" href="../estilos.css">
</head>
<body>
<h1>Nombre de usuario</h1>
<?php
echo $mensaje;
if (isset($_COOKIE['usuario'])) {
    echo "<p>Último usuario ingresado: <b>" . htmlspecialchars($_COOKIE['usuario']) . "</b></p>";
} else {
    echo "<p>Todavía no se ingresó ningún usuario.</p>";
}
?>
<form action="index.php" method="post">
  <label>Nombre de usuario: <input type="text" name="usuario"></label>
  <p><input type="submit" name="guardar" value="Guardar"></p>
</form>
</body>
</html>
