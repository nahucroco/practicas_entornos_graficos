<?php
// Datos de conexión al servidor MySQL (por defecto, los de XAMPP)
$servidor = "localhost";
$usuario  = "root";
$clave    = "";

// Desde PHP 8.1 mysqli lanza excepciones ante un error; se desactiva para
// poder manejar los errores con "or die()", como en el apunte.
mysqli_report(MYSQLI_REPORT_OFF);

// Abre la conexión y selecciona la base de datos indicada
function conectar($base) {
    global $servidor, $usuario, $clave;
    $link = mysqli_connect($servidor, $usuario, $clave)
        or die("No se pudo conectar al servidor: " . mysqli_connect_error());
    mysqli_select_db($link, $base)
        or die("No se pudo seleccionar la base de datos $base: " . mysqli_error($link));
    mysqli_set_charset($link, "utf8mb4");
    return $link;
}
?>
