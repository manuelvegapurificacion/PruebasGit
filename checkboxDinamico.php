<?php
    $array=array(
            1 => array("1", "Sardina"),
            2 => array("2", "Atún"),
            3 => array("3", "Boquerón"),
            4 => array("4", "Arenque"),
            5 => array("5", "Dorada")
    )
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkbox Dinámicos</title>
</head>
<body>
    <?php
        foreach ($array as [$clavePez, $nombrePez])
            echo("<input type="."checkbox"." value=".$nombrePez.">".$nombrePez."</option></br>");  
    ?>
</body>
</html>