<?php
include("session_psi_check.php");
require 'conn.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inicio Psicólogo</title>
    <link rel="stylesheet" href="principal1.css">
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
    <div class="presentacion">
        <h2>Bienvenido de nuevo <?php echo $_SESSION['usuario']; ?></h2>
        <div class="opciones">
            <a href="editarpsi.php">Editar perfil</a>
        </div>
    </div>
    <div class="pacientes">
        
        <?php
        $usuario = $_SESSION['usuario'];
        $sql = "SELECT nombreUsuario FROM pacientepsi WHERE usuarioPsi = '$usuario'";
        $resultado = $conn->query($sql);
        while($cuest = $resultado->fetch_assoc()){
            echo "<div class='contenedor'>
                    <div class='cabeza'>

                    </div>
                    <div class='paciente'>
                        <p><b><font size='5'>{$cuest['nombreUsuario']}</font></b><br></p>
                    </div>
                    <div class='pie'>
                        <div class='boton' onclick=\"window.location.href='adminpaciente.php?id={$cuest['nombreUsuario']}'\">
                            <p>Revisar</p>
                        </div>
                    </div>
                  </div>";
        }
        ?>

    </div>
</body>
</html>