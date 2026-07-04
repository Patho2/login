<?php

session_start();

include("includes/conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nombre = trim($_POST["nombre"]);
    $correo = trim($_POST["correo"]);
    $password = $_POST["password"];
    $confirmar = $_POST["confirmar"];

    $_SESSION["nombre"] = $nombre;
    $_SESSION["correo"] = $correo;

    if (empty($nombre) || empty($correo) || empty($password) || empty($confirmar)) {
        header("Location: registro.php?estado=campos");
        exit();
    }

    if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        header("Location: registro.php?estado=correoinvalido");
        exit();
    }

    if (strlen($password) < 8) {
        header("Location: registro.php?estado=password");
        exit();
    }

    if ($password != $confirmar) {
        header("Location: registro.php?estado=coinciden");
        exit();
    }

    $consulta = $conexion->prepare("SELECT id FROM usuarios WHERE correo = ?");
    $consulta->bind_param("s", $correo);
    $consulta->execute();
    $consulta->store_result();

    if ($consulta->num_rows > 0) {
        header("Location: registro.php?estado=registrado");
        exit();
    }

    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

    $insertar = $conexion->prepare("INSERT INTO usuarios(nombre, correo, password) VALUES (?, ?, ?)");
    $insertar->bind_param("sss", $nombre, $correo, $passwordHash);

    if ($insertar->execute()) {

        unset($_SESSION["nombre"]);
        unset($_SESSION["correo"]);

        header("Location: login.php?estado=registro");
        exit();

    } else {

        header("Location: registro.php?estado=error");
        exit();

    }

    $insertar->close();
    $consulta->close();
    $conexion->close();
}
?>