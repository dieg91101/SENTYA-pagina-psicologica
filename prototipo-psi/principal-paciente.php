<?php
session_start();
include("session_check.php");
require 'conn.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Principal</title>
    <link rel="stylesheet" href="principal.css">
</head>
<body>
    <div class="encabezado">
        <div class="titulo">
            <h1>SENTYA</h1>
        </div>
        <div class="menu">
            <form action="logout.php" method="post">
                <button type="submit" class="a">Cerrar sesión</button>
            </form>
        </div>
    </div>
    <div class="contenedor">
    <?php
    $usuario = $_SESSION['usuario'];
    $stmt = $conn->prepare("SELECT nombre FROM paciente WHERE nombreUsuario = ?");
    $stmt->bind_param("s", $usuario);
    $stmt->execute();
    $resultado = $stmt->get_result();
    if($resultado && $resultado->num_rows > 0){
        $fila = $resultado->fetch_assoc();
        $nombre = $fila['nombre'];
    }
    ?> 
    <div>
    <h2>Bienvenid@ <?php echo $nombre ?></h2>
    </div>
    <?php
    $consulta = "SELECT * FROM pacientepsi WHERE nombreUsuario = '$usuario'";
    $resultado = $conn->query($consulta);
    if(mysqli_num_rows($resultado) > 0){
        $cuest = $resultado->fetch_assoc();
        echo"<p><strong>Usted está siendo atendid@ por: </strong>".$cuest['usuarioPsi']."</p>";
        


    }else{
        echo"<div class='container'>
                <div class='imagen'>
                    <img src='monopensando.jpg' class='img'>
                </div>
                <div class='text'>
                    <h2> Ops<br>No se encontró ningún especialista en tu lista</h2>
                </div>
             </div>
             ";
    }
    ?>
    </div>
    <div class="opciones">
        <?php
        $sql = "SELECT nombreUsuario, nombre, apellidoP, apellidoM FROM psicologo";
        $resultado = $conn->query($sql);
        while($cuest=$resultado->fetch_assoc()){
            echo"
            <div class='psi'>
                <div class='encabezadop'>

                </div>
                <div class='info'>
                    <p>{$cuest['nombre']} {$cuest['apellidoP']} {$cuest['apellidoM']}</p>
                </div>
                <div class='options' onclick=\"window.location.href='infopsi.php?id={$cuest['nombreUsuario']}'\">
                    <p>Solicitar</p>
                </div>
            </div>";
        }
        ?>
    </div>
</body>
</html>