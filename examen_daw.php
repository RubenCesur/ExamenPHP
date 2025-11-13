<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Examen Servidor- Ruben Torres</title>
</head>
<body>
<?php   
    //Variables
    $nombre_alumno = 'Ruben Torres';
    $modulo = 'Desarrollo Web Entorno Servidor';
    $nota_media = 7.5;
    $es_matriculado = true; 
    
    //Salida de datos 
    echo "<h1>$nombre_alumno</h1>";
    echo "<h2>$modulo</h2>";
    echo "Mi nota media actual es: ${nota_media}";

    //Estructura if que imprime segun las notas medias

   if ($nota_media >= 9) {
    echo  "Sobresaliente";
   } else if ($nota_media >= 7) {
    echo "Notable";
   } else if ($nota_media >= 5) {
    echo "Aprobado";
   } else {
    echo "Suspenso";
   }
    
    //Estructura While donde crea tabla
  
     echo "<table>";
    $i = 1;
    while ($i <= 5) {
        
        echo "<tr><td>Fila numero:</td><td>$i</td></tr>";
        $i++;
    }
    echo "</table>";

?>
</body>
</html>