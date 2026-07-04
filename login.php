<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Iniciar Sesión</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.css" rel="stylesheet">

<link rel="stylesheet" href="assets/css/login.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container">

    <div class="row justify-content-center">

        <div class="col-md-5">

            <div class="card mt-5 shadow">

                <div class="card-header text-center">

                    <h2>Iniciar Sesión</h2>

                </div>

                <div class="card-body">

                    <form action="validar.php" method="POST" id="formLogin">

                        <div class="mb-3">

                            <label class="form-label">Correo</label>

                            <input
                                type="email"
                                class="form-control"
                                id="correo"
                                name="correo"
                            >

                        </div>

                        <div class="mb-3">

                            <label class="form-label">Contraseña</label>

                            <input
                                type="password"
                                class="form-control"
                                id="password"
                                name="password"
                            >

                        </div>

                        <button
                            type="submit"
                            class="btn btn-success w-100">

                            Iniciar Sesión

                        </button>

                    </form>

                    <hr>

                    <p class="text-center">

                        ¿No tienes cuenta?

                        <a href="registro.php">

                            Regístrate

                        </a>

                    </p>

                </div>

            </div>

        </div>

    </div>

</div>

<!-- <script src="assets/js/login.js"></script> -->

</body>

</html>