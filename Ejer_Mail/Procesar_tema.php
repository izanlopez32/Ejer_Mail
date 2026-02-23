<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Procesar_tema.php</title>
    <link rel="stylesheet" href="style.css">

</head>

<body>
    <?php
    try {
        session_start();
        if (!isset($_SESSION['identificativo'])) {
            die();
        }
        if (!isset($_SESSION['token']) || !isset($_POST['token'])) {
            die();
        }
        if ($_SESSION['token'] != $_POST['token']) {
            die();
        }
        unset($_SESSION['token']);
        $tema = "temas/{$_POST["tema"]}/";
        $_SESSION["tema"] = $tema;
        $dsn = "mysql:host=127.0.0.1:3307;dbname=pruebacorreo;charset=utf8mb4";
        $conexion = new PDO($dsn, "ethan", "ethan");
        $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $resul = $conexion->prepare("SELECT email FROM clientes");
        $resul->execute();

        echo "
    <div><form action='Finalizacion_Procesar_tema.php' method='post'>
    <h4>Escoge destinatarios*</h4><select multiple name='destinatarios[]'>";

        while ($fila = $resul->fetch(PDO::FETCH_NUM))
            echo "<option>" . $fila[0] . "</option>";

        echo "</select>
    <h4>Pon un asunto*</h4>
    <input type='text' name='asunto'><br><br><h4>Pon un mensaje*</h4>
    <input type='text' name='cuerpo'><br><br><input type='submit' value='Enviar' id='enviar'></div>
    
    <div class='contenedor_imagenes'>
    <h4>Escoge una sola imagen</h4><div class='imagenes'>";

        if (is_dir($tema)) {
            $directorio = scandir($tema);

            foreach ($directorio as $foto)
                if ($foto != "." && $foto != "..")
                    echo "<img src='" . ($tema . $foto) . "'><input type='radio' name='imagenelegida' value='$foto'>";

        }
        echo "</form></div></div>";

    } catch (PDOException $e) {
        echo "Error de conexión: " . $e->getMessage();
    }
    ?>
</body>

</html>