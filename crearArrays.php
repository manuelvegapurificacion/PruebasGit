<?php
    function crearArrayCheckbox{
        $arrayCheckbox=array(
            1 => array("reforestacion", "Reforestación"),
            2 => array("agua", "Conservación del agua"),
            3 => array("educacion", "Educación ambiental"),
            4 => array("agricultura", "Agricultura sostenible")
        )
        return $arrayCheckbox;
    }

    function crearArraySelect{
        $arraySelect=array(
            1 => array("1", "Opción 1"),
            2 => array("2", "Opción 2"),
            3 => array("3", "Opción 3"),
            4 => array("4", "Opción 4")
        )
        return $arraySelect;
    }
?>