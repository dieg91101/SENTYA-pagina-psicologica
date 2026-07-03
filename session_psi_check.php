<?php
session_start();
if(!isset($_SESSION['usuario']) || $_SESSION['tipo'] !== 'psicologo'){
    header('Location: inisiosesion.html');
    exit();
}