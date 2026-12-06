<?php
function comprobar_nombre_usuario($nombre_usuario){
   //compruebo que el tamaño del string sea válido.
   if (strlen($nombre_usuario)<3 || strlen($nombre_usuario)>20){
      echo $nombre_usuario . " no es válido<br>";
      return false;
   }

   //compruebo que los caracteres sean los permitidos
   $permitidos = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789-_";
   for ($i=0; $i<strlen($nombre_usuario); $i++){
      if (strpos($permitidos, substr($nombre_usuario,$i,1))===false){
         echo $nombre_usuario . " no es válido<br>";
         return false;
      }
   }
   echo $nombre_usuario . " es válido<br>";
   return true;
}

// Script de prueba
$nombres = array(
   "juan_perez",              // válido
   "Ana-92",                  // válido
   "ab",                      // muy corto (menos de 3 caracteres)
   "abc",                     // válido (justo 3 caracteres)
   "nombre_de_usuario_largo", // muy largo (más de 20 caracteres)
   "juan perez",              // tiene un espacio
   "maría",                   // tiene una letra con tilde
   "user@mail",               // tiene un carácter no permitido (@)
);

echo "<h3>Prueba de comprobar_nombre_usuario()</h3>";
$validos = 0;
foreach ($nombres as $nombre) {
   if (comprobar_nombre_usuario($nombre)) {
      $validos++;
   }
}
echo "<p>Nombres válidos: $validos de " . count($nombres) . "</p>";
?>
