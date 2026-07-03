<?php
session_start();
include("session_check.php");
require 'conn.php';
$usuario = $_SESSION['usuario'];
$psi = $_SESSION['id'];
echo $usuario."<br>";
echo $psi;

$sql = "INSERT INTO pacientepsi VALUES ('$usuario','$psi')";
$ejecutar = mysqli_query($conn, $sql);
if($ejecutar){
    header('Location: principal-paciente.php');
    exit();
}else{
    echo"<h3>Error al registrar solicitud<h3>";
}