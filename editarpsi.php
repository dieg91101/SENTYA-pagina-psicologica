<?php
include("session_psi_check.php");
require 'conn.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar perfil</title>
    <link rel="stylesheet" href="edit.css">
</head>
<body>
    <div class="encabezado">
        <div class="titulo">
            <h1>SENTYA</h1>
        </div>
        <div class="menu">
            <a href="principal-psicologo.php">Volver</a>
        </div>
    </div>
    <h1>Edicion de perfil</h1>
    <form action="editarpsi.php" method="post" enctype="multipart/form-data">
        <label>Especialidad</label>
        <input type="text" name="especialidad" id="" class="input"><br>
        <label>Descripción</label>
        <input type="text" name="descripcion" id="" class="input"><br>
        <label>Foto de perfil</label>
        <input type="file" name="imagen" id="imagen"><br>
        <input type="submit">
    </form>
    <?php
    if($conn->connect_error){
        die("Conexion fallida: ". $conn->connect_error);
    }

    if($_SERVER['REQUEST_METHOD'] === 'POST'){
        if(isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK){
            $nombre_archivo_temporal = $_FILES['imagen']['tmp_name'];
            $imagen_blob = file_get_contents($nombre_archivo_temporal);

            $especialidad = $_POST['especialidad'];
            $descripcion = $_POST['descripcion'];
            $usuario = $_SESSION['usuario'];

            $consulta = "SELECT * FROM infopsi WHERE nombreUsuario = ?";
            $stmt = $conn->prepare($consulta);
            $stmt->bind_param("s", $usuario);
            $stmt->execute();
            $resultado = $stmt->get_result();

            if(mysqli_num_rows($resultado) > 0){
                $sql =$conn->prepare( "UPDATE infopsi SET especialidad = ?, descripcion = ?, fotoperfil = ? WHERE nombreUsuario = ?");
                $sql->bind_param("ssbs", $especialidad, $descripcion, $imagen_blob, $usuario);
                $sql->send_long_data(2,$imagen_blob);

            }else{
                $sql = $conn->prepare("INSERT INTO infopsi (nombreUsuario, especialidad, descripcion, fotoperfil) VALUES (?,?,?,?)");
                $sql->bind_param("sssb", $usuario, $especialidad, $descripcion, $imagen_blob);
                $sql->send_long_data(3,$imagen_blob);
            }

            if($sql->execute()){
                echo"<p>Datos guardados correctamente</p>";
            }else{
                echo"<p>Error al guardar: ". $sql->error."</p>";
            }
            $sql->close();
            $stmt->close();
        }else{
            echo"<p>No se seleccionó ninguna imagen.</p>";
        }
    }
    ?>
</body>
</html>