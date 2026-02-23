<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Finalizacion_Procesar_tema.php</title>
</head>
<body>
<?php
session_start();
require_once "funciones.php";
if(!isset($_POST["destinatarios"]) || empty($_POST["cuerpo"]) || empty($_POST["asunto"]))
    header("Location: index.php");

if(!isset($_POST["imagenelegida"])){
enviarEmail($_POST["destinatarios"],$_POST["asunto"],$_POST["cuerpo"],"");
}else{
$rutaImagen = $_SESSION["tema"].$_POST["imagenelegida"];
enviarEmail($_POST["destinatarios"],$_POST["asunto"],$_POST["cuerpo"],$rutaImagen);
}
?>
</body>
</html>