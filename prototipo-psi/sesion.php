<?php
session_start();
require 'conn.php';

if($_GET){
    $nombreusuario = $_GET['nombreusuario'];
    $correo = $_GET['correo'];
    $tipo = htmlspecialchars($_GET['tipo'], ENT_QUOTES, 'UTF-8');
    $contraseña = $_GET['contraseña'];
    echo $nombreusuario."<br>";
    echo $correo."<br>";
    echo $tipo."<br>";
    echo $contraseña."<br>";
    if($tipo == "psicologo"){
        $stmt = $conn->prepare("SELECT * FROM psicologo WHERE nombreUsuario = ? AND correo = ? AND contraseña = ?");
        $stmt->bind_param("sss", $nombreusuario, $correo, $contraseña);
        $stmt->execute();
        $resultado = $stmt->get_result();
        if($resultado->num_rows === 1){
            $_SESSION['usuario'] = $nombreusuario;
            $_SESSION['tipo'] = $tipo;
            header('Location: principal-psicologo.php');
            exit();
        }else{
            echo"error de inicio de sesión<br>";
            echo"<a href='iniciosesion.html'>Volver</a>";
        }
    }elseif($tipo == "paciente"){
        $stmt = $conn->prepare("SELECT * FROM paciente WHERE nombreUsuario = ? AND correo = ? AND contraseña = ?");
        $stmt->bind_param("sss", $nombreusuario, $correo, $contraseña);
        $stmt->execute();
        $resultado = $stmt->get_result();
        if($resultado->num_rows === 1){
            $_SESSION['usuario'] = $nombreusuario;
            $_SESSION['tipo'] = $tipo;
            header('Location: principal-paciente.php');
            exit();
        }else{
            echo"Error de inicio de sesión<br>";
            echo"<a href='iniciosesion.html'>Volver</a>";
        }
    }else{
        echo "error";
    }
}