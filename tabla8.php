<?php
    define ("numero", 8);
    $contador = 0;
    for ($contador; $contador<=10; $contador++){
        $tabla[$contador]=numero*$contador;
    }
    print_r($tabla);
    echo "</br>";
    foreach($tabla as $indice => $resultado){
        echo("</br>".numero." x ".$indice." = ".$resultado);
    }
?>