<?php
$host = "localhost";
$db = "sentya";
$user = "root";
$pass = ""; 

$conn = new mysqli($host, $user, $pass, $db);

if($conn->connect_error){
    die("Conección fallida: ".$conn->connect_erro);
}
?>