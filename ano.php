<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Año</title>
</head>
<body>
    <?php
        $ano=$_GET["ano"];
        echo("<h1>Número de días de los meses del año</h1>");
        $calendario[][]=meses();
        $contador=1;
        for($contador; $contador<=12; $contador++){
            if($contador==1 || $contador==3 || $contador==5 || $contador==7 || $contador==8 || $contador==10 || $contador==12){
                $calendario[$contador][1]="31 días";
            }
            if($contador==4 || $contador==6 || $contador==9 || $contador==11){
                $calendario[$contador][1]="30 días";
            }
            if($contador==2){
                if($ano%100==0){
                    if($ano%400==0){
                        $calendario[$contador][1]="29 días";    
                    }else{
                        $calendario[$contador][1]="28 días";
                    }
                }
                if($ano%4==0){
                    $calendario[$contador][1]="28 días";
                }
            }
            echo("<table>");
            foreach($calendario as $indice => $mes){
                foreach($mes as $indice => $dias){
                    echo("<tr>");
                        echo("<td>").$mes.("</td>");
                        echo("<td>").$dias.("</td>");
                    echo("</tr>");
                }
				
            }
            echo("</table>");
            echo("</br><a href="."inputAno.html".">Volver</a>");
        }
        function meses(){
            $calendario[1][0]="Enero";
            $calendario[2][0]="Febrero";
            $calendario[3][0]="Marzo";
            $calendario[4][0]="Abril";
            $calendario[5][0]="Mayo";
            $calendario[6][0]="Junio";
            $calendario[7][0]="Julio";
            $calendario[8][0]="Agosto";
            $calendario[9][0]="Septiembre";
            $calendario[10][0]="Octubre";
            $calendario[11][0]="Noviembre";
            $calendario[12][0]="Diciembre";
            return $calendario;
        }
        print_r($calendario);
    ?>    
</body>
</html>