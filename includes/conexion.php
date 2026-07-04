<?php

$conexion = new mysqli(
    "localhost",
    "root",
    "",
    "login"
);

if ($conexion->connect_error){
    die("Error de conexion: " . $conexion->connect_erro);
}

$conexion->set_charset("utf8");
?>