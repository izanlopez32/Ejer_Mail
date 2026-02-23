<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Index Ejer_Mail</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php
    session_start();
    $token = uniqid();
    $identificativo = session_id();
    $_SESSION['token'] = $token;
    $_SESSION['identificativo'] = $identificativo;
    $dir = "D:/EntornoServidor/Ejer_Mail/temas";
    if(is_dir($dir)) {
    $temas = scandir($dir);
    
    echo"<div><h4>Escoge un tema para las postales</h4><form action='Procesar_tema.php' method='post'>
    <select name='tema'>";
    foreach($temas as $nombre) {
    if($nombre != "." && $nombre != "..")
    echo "<option>$nombre</option>";
    }
    echo "</select><br><br>
    <input type='submit' value='Enviar' id='enviar'>
    <input type='hidden' name='token' value='$token'/>

    </form></div>";
    }

    ?>
</body>
</html>