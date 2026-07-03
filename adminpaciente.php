<?php
include("session_psi_check.php");
require 'conn.php';
if(!isset($_GET['id'])){
    echo"paciente no encontrado";
    exit;
}
$usuariopaciente = $_GET['id'];
$id = $_GET['id'];
$_SESSION['id'] = $id;
$sql = "SELECT nombre, apellidoP, apellidoM, fechaNacimiento FROM paciente WHERE nombreUsuario = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s",$usuariopaciente);
$stmt->execute();
$resultado = $stmt->get_result();

if($fila = $resultado->fetch_assoc()){
    $nombre = htmlspecialchars($fila['nombre']);
    $apellidoP = htmlspecialchars($fila['apellidoP']);
    $apellidoM = htmlspecialchars($fila['apellidoM']);
    $fecha = htmlspecialchars($fila['fechaNacimiento']);
}else{
    echo"No se encontró información";
}

$usuario = $_SESSION['usuario'];
$stmt = $conn->prepare("SELECT * FROM archivos WHERE ruta LIKE ?");
$likeRuta = "uploads/".$id."/".$usuario."/%";
$stmt->bind_param("s", $likeRuta);
$stmt->execute();
$result=$stmt->get_result();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administración de paciente</title>
    <link rel="stylesheet" href="admin.css">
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
    <div class="cuerpo">
        <h1>Perfil del paciente</h1>
        <p><strong>Nombre:</strong><?php echo $nombre; ?></p>
        <p><strong>Apellido paterno:</strong><?php echo $apellidoP; ?></p>
        <p><strong>Apellido materno:</strong><?php echo $apellidoM; ?></p>
        <p><strong>Fecha de nacimiento:</strong><?php echo $fecha; ?></p>
    </div>
    <div class="archivos">
        <h2>Subir imagen o video</h2>
        <form action="upload.php" method="POST" enctype="multipart/form-data">
            <input type="file" name="archivo" required>
            <button type="submit">Subir</button>
        </form>
        <h2>Tus archivos</h2>
        <?php if($result->num_rows > 0):?>
            <?php while($row = $result->fetch_assoc()): ?>
        <div style="margin:10px; border:1px solid #ccc; padding:10px;">
            <p><strong><?php echo htmlspecialchars($row['nombre']);?></strong></p>
            <?php if(strpos($row['tipo'], 'image') !== false): ?>
                <img src="<?php echo htmlspecialchars($row['ruta']); ?>" width="200">
            <?php elseif(strpos($row['tipo'],'video') !== false): ?>
                <video width="300" controls>
                    <source src="<?php echo htmlspecialchars($row['ruta']); ?>" type="<?php echo htmlspecialchars($row['tipo']); ?>">
                </video>
            <?php else: ?>
                <p>Tipo de archivo no compatible para vista previa.</p>
            <?php endif; ?><br>
            <a href="<?php echo htmlspecialchars($row['ruta']); ?>" download>Descargar</a>
        </div>
        <?php endwhile; ?>
        <?php else: ?>
            <p>No tienes archivos subidos aún.</p>
            <?php endif; ?>
</body>
</html>