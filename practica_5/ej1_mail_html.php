<?php
// Ejercicio 1: envío de un correo electrónico con formato HTML a través del servidor

$destinatario = "destinatario@ejemplo.com";
$asunto = "Prueba de correo con formato HTML";

// Cuerpo del mensaje escrito en HTML
$cuerpo = "
<html>
<head>
  <title>Prueba de correo</title>
</head>
<body>
  <h1 style='color: #006666;'>Entornos Gráficos</h1>
  <p>Este es un correo de prueba enviado con la función <b>mail()</b> de PHP.</p>
  <p>Como tiene formato HTML, se pueden usar:</p>
  <ul>
    <li><b>negritas</b> e <i>itálicas</i></li>
    <li>listas y tablas</li>
    <li><a href='https://www.frro.utn.edu.ar/'>enlaces</a></li>
  </ul>
</body>
</html>
";

// Encabezados adicionales: indican que el contenido es HTML y quién lo envía
$encabezados  = "MIME-Version: 1.0\r\n";
$encabezados .= "Content-type: text/html; charset=UTF-8\r\n";
$encabezados .= "From: Entornos Graficos <no-responder@ejemplo.com>\r\n";

if (mail($destinatario, $asunto, $cuerpo, $encabezados)) {
    echo "El correo se envió correctamente a $destinatario.";
} else {
    echo "No se pudo enviar el correo. Revise la configuración de correo del servidor.";
}
?>
