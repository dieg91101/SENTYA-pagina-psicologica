<?php
$servidor = "localhost";
$usuario = "root";
$db = "sentya";
$clave = "";
$enlace = mysqli_connect($servidor,$usuario,$clave,$db);

if(!$enlace){
    die("Error de conexión: ". mysqli_connect_error());
}

if($_GET){
    $nombreusuario=$_GET['nombreusuario'];
    $tipo = "paciente";
    $nombre=$_GET['nombre'];
    $apellidop=$_GET['apellidop'];
    $apellidom=$_GET['apellidom'];
    $fechanacimiento=$_GET['fechanacimiento'];
    $correo=$_GET['correo'];
    $contraseña=$_GET['contraseña'];

    $consulta = "SELECT * FROM paciente WHERE nombreUsuario = '$nombreusuario'";
    $resultado = mysqli_query($enlace, $consulta);

    if(mysqli_num_rows($resultado) > 0 ){
        echo"<h3>Usuario existente. Porfavor elije un nuevo usuario</h3>";
        echo"<a href='registropaciente.html'>Volver</a>";
    }else{
        $insert = "INSERT INTO paciente VALUES ('$nombreusuario','$tipo','$nombre','$apellidop','$apellidom','$fechanacimiento','$correo','$contraseña')";
        $ejecutar = mysqli_query($enlace,$insert);
        if($ejecutar){
            header('Location: principal.html');
            exit();
        }else{
            echo "<h3 style='color:red; text-align:center;'>Error al registrar el usuario: " . mysqli_error($enlace) . "</h3>";
        }
    }
    
    
}