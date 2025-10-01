<html>
    <head>
        <title>Tabla</title>
        <link rel="stylesheet" href="table8.css">
    </head>
    <body>
            <?php
                $numero=$_GET["num"];
                echo("<p>Tabla del ".$numero."</p>"); 
                $contador = 0;
                if(isset($numero)){
                    for ($contador; $contador<=10; $contador++){
                        $tabla[$contador]=multiplicacion($numero, $contador);
                    }
                    echo("<table>");
                    foreach($tabla as $indice => $resultado){
						echo("<tr>");
							echo("<td>").$numero.("</td>");
							echo("<td>x</td>");
							echo("<td>").$indice.("</td>");
							echo("<td>=</td>");
							echo("<td>").$resultado.("</td>");
						echo("</tr>");
                    }
                    echo("</table>");
                }
                echo("</br><a href="."input8.html".">Volver</a>");
				
				function multiplicacion($numero, $contador){
					$resultado=$numero*$contador;
					return $resultado;
				}
            ?>
    </body>
</html>