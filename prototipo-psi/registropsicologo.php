<?php
$servidor = "localhost";
$usuario = "root";
$db = "sentya";
$clave = "";
$enlace = mysqli_connect($servidor, $usuario, $clave, $db);

if(!$enlace){
    die("Erroro de conexión: ". mysqli_connect_error());
}

if($_GET){
    $nombreusuario = $_GET['nombreusuario'];
    $tipo = "psicologo";
    $nombre = $_GET['nombre'];
    $apellidop = $_GET['apellidop'];
    $apellidom = $_GET['apellidom'];
    $fechanacimiento = $_GET['fechanacimiento'];
    $cedula = $_GET['cedula'];
    $correo = $_GET['correo'];
    $contraseña = $_GET['contraseña'];

    $consulta = "SELECT * FROM psicologo WHERE nombreUsuario = '$nombreusuario'";
    $resultado = mysqli_query($enlace, $consulta);

    if(mysqli_num_rows($resultado) > 0){
        echo"<h3>Usuario existente. Porfavor elije un nuevo usuario</h3>";
        echo"<a href='registropsicologo.html'>Volver</a>";
    }else{
        $consulta = "SELECT * FROM psicologo WHERE cedulaProfesional = '$cedula'";
        $resultado = mysqli_query($enlace, $consulta);

        if(mysqli_num_rows($resultado) > 0){
            echo"<h3>Cedula ya existente</h3>";
            echo"<a href='registropsicologo.html'>Volver</a>";
        }else{
            $insert = "INSERT INTO psicologo VALUES ('$nombreusuario','$tipo','$nombre','$apellidop','$apellidom','$fechanacimiento','$cedula','$correo',   '$contraseña')";
            $ejecutar = mysqli_query($enlace,$insert);
            if($ejecutar){
                header('Location: principal.html'); 
                exit();
            }else{
                echo "<h3 style='color:red; text-align:center;'>Error al registrar el usuario: " . mysqli_error($enlace) . "</h3>";
            }
        }
    }
}
?>