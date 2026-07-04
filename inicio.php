<?php

session_start();

if (!isset($_SESSION["id"])) {

    header("Location: login.php");
    exit();

}

?>

<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">


<title>Inicio</title>
<link rel="stylesheet" href="assets/css/inicio.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card">

        <div class="card-header">

            Bienvenido

        </div>

        <div class="card-body">

            <h3>

                Hola, <?php echo $_SESSION["nombre"]; ?>

            </h3>

            <a href="logout.php" class="btn btn-danger mt-3">

                Cerrar sesión

            </a>

        </div>

    </div>

</div>

</body>

</html>