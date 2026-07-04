<?php

session_start();

$estado = "";

if (isset($_GET["estado"])) {
    $estado = $_GET["estado"];
}

$nombre = $_SESSION["nombre"] ?? "";
$correo = $_SESSION["correo"] ?? "";

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.css" rel="stylesheet">

    <link rel="stylesheet" href="assets/css/registro.css">

</head>

<body>

<div class="container">

    <div class="row justify-content-center align-items-center min-vh-100">

        <div class="col-md-6">

            <div class="card shadow">

                <div class="card-header text-center">

                    <h2>
                        <i class="bi bi-flower1"></i>
                        Crear Cuenta
                    </h2>

                </div>

                <div class="card-body">

                    <form action="guardar.php" method="POST" id="formRegistro">

                        <div class="mb-3">

                            <label class="form-label">Nombre</label>

                            <input
                                type="text"
                                class="form-control"
                                id="nombre"
                                name="nombre"
                                value="<?= htmlspecialchars($nombre) ?>">

                        </div>

                        <div class="mb-3">

                            <label class="form-label">Correo</label>

                            <input
                                type="email"
                                class="form-control"
                                id="correo"
                                name="correo"
                                value="<?= htmlspecialchars($correo) ?>">

                        </div>

                        <div class="mb-3">

                            <label class="form-label">Contraseña</label>

                            <input
                                type="password"
                                class="form-control"
                                id="password"
                                name="password">

                            <div id="requisitosPassword" class="mt-3 d-none">

                                <div class="card card-body bg-light">

                                    <strong>La contraseña debe tener:</strong>

                                    <ul class="mt-2 mb-0">

                                        <li id="longitud" class="text-danger">❌ Mínimo 8 caracteres</li>
                                        <li id="mayuscula" class="text-danger">❌ Una mayúscula</li>
                                        <li id="minuscula" class="text-danger">❌ Una minúscula</li>
                                        <li id="numero" class="text-danger">❌ Un número</li>
                                        <li id="especial" class="text-danger">❌ Un carácter especial</li>

                                    </ul>

                                </div>

                            </div>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">Confirmar contraseña</label>

                            <input
                                type="password"
                                class="form-control"
                                id="confirmar"
                                name="confirmar">

                        </div>

                        <button
                            type="submit"
                            class="btn btn-primary w-100">

                            Registrarse

                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<?php if($estado=="campos"){ ?>

<script>
Swal.fire({
toast:true,
position:'top-end',
icon:'warning',
title:'Complete todos los campos',
showConfirmButton:false,
timer:2500
});
</script>

<?php } ?>

<?php if($estado=="correoinvalido"){ ?>

<script>
Swal.fire({
toast:true,
position:'top-end',
icon:'error',
title:'Correo no válido',
showConfirmButton:false,
timer:2500
});
</script>

<?php } ?>

<?php if($estado=="password"){ ?>

<script>
Swal.fire({
toast:true,
position:'top-end',
icon:'warning',
title:'La contraseña debe tener mínimo 8 caracteres',
showConfirmButton:false,
timer:2500
});
</script>

<?php } ?>

<?php if($estado=="coinciden"){ ?>

<script>
Swal.fire({
toast:true,
position:'top-end',
icon:'error',
title:'Las contraseñas no coinciden',
showConfirmButton:false,
timer:2500
});
</script>

<?php } ?>

<?php if($estado=="registrado"){ ?>

<script>
Swal.fire({
toast:true,
position:'top-end',
icon:'warning',
title:'Ese correo ya está registrado',
showConfirmButton:false,
timer:2500
});
</script>

<?php } ?>

<?php if($estado=="error"){ ?>

<script>
Swal.fire({
toast:true,
position:'top-end',
icon:'error',
title:'Ocurrió un error al registrar',
showConfirmButton:false,
timer:2500
});
</script>

<?php } ?>

<!-- <script src="assets/js/validaciones.js"></script> -->

</body>
</html>