<?php
// Guarda en una cookie el tipo de titular elegido y vuelve al diario
$tipos = array("politica", "economica", "deportiva");
if (isset($_POST['titular']) && in_array($_POST['titular'], $tipos)) {
    setcookie("titular", $_POST['titular'], time() + 60 * 60 * 24 * 30);
}
header("Location: index.php");
exit;
?>
