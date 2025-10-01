<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
        
        $conocimiento = $_GET["conocimiento"];
        $info = $_GET["info"];
        $nombre = $_GET["nombre"];
        $email = $_GET["email"];
        if(isset($conocimiento)){
            echo ($conocimiento."<br>");    
        }
        if(isset($info)){
            echo ($info."<br>");    
        }
        if(!empty($nombre)){
            echo ($nombre."<br>");
        }
        if(!empty($email)){
            echo ($email."<br>");
        } 
        
        foreach ($_GET["ayuda"] as $numInfo)
            echo ($numInfo."<br>");
    ?>
</body>
</html>