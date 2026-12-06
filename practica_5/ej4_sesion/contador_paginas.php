<?php
// Ejercicio 4: cuenta las páginas visitadas por el usuario durante su sesión.
// Se incluye al principio de cada página, antes de escribir cualquier texto.

session_start();

if (!isset($_SESSION['paginas_visitadas'])) {
    $_SESSION['paginas_visitadas'] = 0;
    $_SESSION['detalle'] = array();
}

// Se suma una página visitada
$_SESSION['paginas_visitadas']++;

// Además se lleva la cuenta de cuántas veces se visitó cada página
$pagina = basename($_SERVER['PHP_SELF']);
if (!isset($_SESSION['detalle'][$pagina])) {
    $_SESSION['detalle'][$pagina] = 0;
}
$_SESSION['detalle'][$pagina]++;

function mostrar_contador() {
    echo "<p>Páginas visitadas en esta sesión: <b>" . $_SESSION['paginas_visitadas'] . "</b></p>";
    echo "<ul>";
    foreach ($_SESSION['detalle'] as $pagina => $veces) {
        echo "<li>$pagina: $veces " . ($veces == 1 ? "vez" : "veces") . "</li>";
    }
    echo "</ul>";
}

function mostrar_menu() {
    echo "<p><a href='pagina1.php'>Página 1</a> | <a href='pagina2.php'>Página 2</a> | "
       . "<a href='pagina3.php'>Página 3</a> | <a href='cerrar_sesion.php'>Cerrar sesión</a></p>";
}
?>
