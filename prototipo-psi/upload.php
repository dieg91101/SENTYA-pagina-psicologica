<?php
session_start();
require 'conn.php';
$id = $_SESSION['id'];
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    if(!isset($_SESSION['usuario'])){
        die("Error: no hay una sesión activa.");
    }

    $usuario = $_SESSION['usuario'];
    $nombreArchivo = basename($_FILES["archivo"]["name"]);
    $tipoArchivo = $_FILES["archivo"]["type"];

    $carpetaUsuario = "uploads/".$id."/".$usuario."/";
    $rutaFinal = $carpetaUsuario.$nombreArchivo;

    if(!is_dir("uploads/".$id)){
        mkdir("uploads/".$id, 0777, true);
    }
    if(!is_dir($carpetaUsuario)){
        mkdir($carpetaUsuario,0777,true);
    }

    if(move_uploaded_file($_FILES["archivo"]["tmp_name"],$rutaFinal)){
        $stmt = $conn->prepare("INSERT INTO archivos (nombre, ruta, tipo) VALUES (?,?,?)");
        $stmt->bind_param("sss", $nombreArchivo, $rutaFinal, $tipoArchivo);
        if($stmt->execute()){
            echo "Archivo subido correctamente a: $rutaFinal<br>";
            echo "<a href='principal-psicologo.php'>Volver</a>";
        }else{
            echo "Error al guardar en la base de datos: ".$conn->error;
        }
    }else{
        echo "Error al subir el archivo";
    }
}
?>