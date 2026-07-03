<?php
session_start();
include("session_check.php");
require 'conn.php';
if(!isset($_GET['id'])){
    echo "<p>Psicologo no valido";
    exit;
}
$usuariopsi = $_GET['id'];
$_SESSION['id'] = $usuariopsi;
$sql = "SELECT especialidad, descripcion, fotoperfil FROM infopsi WHERE nombreUsuario = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $usuariopsi);
$stmt->execute();
$resultado = $stmt->get_result();

if($fila = $resultado->fetch_assoc()){
    $especialidad = htmlspecialchars($fila['especialidad']);
    $descripcion = htmlspecialchars($fila['descripcion']);
    
    $imagen_blob = $fila['fotoperfil'];
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $tipo = finfo_buffer($finfo, $imagen_blob);
    finfo_close($finfo);

    $imagen_base64 = base64_encode($imagen_blob);
}else{
    echo"<p>No se encontró información</p>";
    $especialidad = "No definida";
    $descripcion = "No definida";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Información del doctor</title>
    <link rel="stylesheet" href="infopsi.css">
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
    <div class="cuerpo">
        <h1>Perfil de <?php echo htmlspecialchars($usuariopsi);?></h1>
        <p><strong>Especialidad:</strong><?php echo $especialidad?></p>
        <p><strong>Descripcion:</strong><?php echo $descripcion;?></p>

        <?php if(!empty($imagen_base64)): ?>
            <img src="data:<?php echo htmlspecialchars($tipo); ?>;base64,<?php echo $imagen_base64; ?>" alt="Foto de perfil" width="200">
        <?php else: ?>
            <p>No se ha subido una foto de perfil.</p>
        <?php endif; ?>

        <br>
        
    </div>
    <div class="opciones">
        <a href="solicitud.php" class="a">Solicitar</a>
        <a href="principal-paciente.php" class="a">Volver</a>
    </div>
</body>
</html>