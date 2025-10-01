<?php
    require 'crearArrays.php';
    $arrayCheckbox=crearArrayCheckbox;
    $arraySelect=crearArraySelect;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario-arrays-funciones</title>
</head>
<body>
    <form>
        <p>
            ¿Ya conocías el problema de la desertificación antes?</br>
            <input type="radio" name="conocimiento" value="sí"/>Sí</br>
            <input type="radio" name="conocimiento" value="algo"/>Algo</br>
            <input type="radio" name="conocimiento" value="No"/>No
        </p>
        <p>
            ¿En qué área crees que podrías ayudar a parar la desertificación?</br>
            <?php
                foreach($arrayCheckbox as [$clave, $texto]){
                    echo("<input type="."checkbox"." value=".$clave.">".$texto."</option></br>")
                }
            ?>
            
        </p>
        <p>
            <select>
                
            </select>
        </p>
        <p>
            ¿Estarías dispuesto a recibir mas información y noticias sobre la desertificación?</br>
            <input type="checkbox" name="info"/>Sí, acepto suscribirme al boletín de correos</br>
            <input type="text" name="nombre" placeholder="Nombre"/></br>
            <input type="email" name="email" placeholder="Correo electrónico"/>
        </p>
        <p>
            <input type="reset" value="Borrar"/>
            <input type="submit" value="Enviar"/>
        </p>
    </form>    
</body>
</html>