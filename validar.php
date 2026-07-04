<?php

session_start();

include("includes/conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $correo = trim($_POST["correo"]);
    $password = $_POST["password"];


    if (empty($correo) || empty($password)) {
        die("Todos los campos son obligatorios.");
    }

    if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        die("Correo no válido.");
    }


    $consulta = $conexion->prepare("SELECT id, nombre, password FROM usuarios WHERE correo = ?");
    $consulta->bind_param("s", $correo);
    $consulta->execute();

    $resultado = $consulta->get_result();

    if ($resultado->num_rows == 1) {

        $usuario = $resultado->fetch_assoc();


        if (password_verify($password, $usuario["password"])) {

            $_SESSION["id"] = $usuario["id"];
            $_SESSION["nombre"] = $usuario["nombre"];

            header("Location: inicio.php");
            exit();

        } else {

            echo "<script>
                    alert('Contraseña incorrecta');
                    window.location='login.php';
                  </script>";

        }

    } else {

        echo "<script>
                alert('El correo no está registrado');
                window.location='login.php';
              </script>";

    }

    $consulta->close();
    $conexion->close();
}