<?php

require_once "config/conexion.php";

session_start();

$mensaje = "";
$mensajeEmail = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nombre = trim($_POST["nombre"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    if ($nombre === "" || $email === "" || $password === "") {

        $mensaje = "Por favor, completá todos los campos.";
    } else {

        /*
         * VERIFICAR SI EL CORREO YA EXISTE
         */

        $sqlExiste = "SELECT id
                      FROM usuarios
                      WHERE email = ?
                      LIMIT 1";

        $stmtExiste = $conexion->prepare($sqlExiste);

        if (!$stmtExiste) {

            $mensaje = "Error al verificar el correo.";
        } else {

            $stmtExiste->bind_param("s", $email);
            $stmtExiste->execute();

            $resultadoExiste = $stmtExiste->get_result();

            if ($resultadoExiste->num_rows > 0) {

                $mensajeEmail =
                    "Este correo ya está vinculado a otra cuenta.";

                $stmtExiste->close();
            } else {

                $stmtExiste->close();

                $password_hash = password_hash(
                    $password,
                    PASSWORD_DEFAULT
                );

                $sql = "INSERT INTO usuarios (nombre, email, password)
                        VALUES (?, ?, ?)";

                $stmt = $conexion->prepare($sql);

                if ($stmt) {

                    $stmt->bind_param(
                        "sss",
                        $nombre,
                        $email,
                        $password_hash
                    );

                    if ($stmt->execute()) {

                        $usuario_id = $conexion->insert_id;

                        $_SESSION["usuario_id"] = $usuario_id;
                        $_SESSION["usuario_nombre"] = $nombre;
                        $_SESSION["usuario_email"] = $email;

                        header("Location: dashboard.php");
                        exit;
                    } else {

                        $mensaje = "No se pudo crear la cuenta.";
                    }

                    $stmt->close();
                } else {

                    $mensaje = "Error al preparar el registro.";
                }
            }
        }
    }
}

?>

<?php include "includes/header.php"; ?>

<div class="auth-container">

    <div class="auth-card">

        <h2>Crear cuenta</h2>

        <p>Comenzá a organizar tu hogar con Shelv.</p>

        <?php if ($mensaje !== ""): ?>

            <div class="alert alert-info">
                <?php echo htmlspecialchars($mensaje); ?>
            </div>

        <?php endif; ?>

        <form method="POST">

            <div class="mb-3">

                <label for="nombre" class="form-label">
                    Nombre
                </label>

                <input
                    type="text"
                    id="nombre"
                    name="nombre"
                    class="form-control"
                    required>

            </div>


            <div class="mb-3">

                <label for="email" class="form-label">
                    Correo electrónico
                </label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    class="form-control"
                    required>

                <?php if ($mensajeEmail !== ""): ?>

                    <div class="text-danger small mt-1">
                        <?= htmlspecialchars($mensajeEmail) ?>
                    </div>

                <?php endif; ?>

            </div>


            <div class="mb-3">

                <label for="password" class="form-label">
                    Contraseña
                </label>

                <div class="input-group">

                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="form-control"
                        required>

                    <button
                        type="button"
                        class="btn btn-outline-secondary"
                        id="mostrarPassword"
                        aria-label="Mostrar contraseña">

                        <i class="bi bi-eye"></i>

                    </button>

                </div>

            </div>


            <button type="submit" class="btn btn-success w-100">
                Crear cuenta
            </button>

        </form>


        <p class="mt-3">
            ¿Ya tenés una cuenta?
            <a href="login.php">Iniciar sesión</a>
        </p>

    </div>

</div>

<?php include "includes/footer.php"; ?>

<script>
    document.addEventListener("DOMContentLoaded", function() {

        const password = document.getElementById("password");
        const boton = document.getElementById("mostrarPassword");
        const icono = boton.querySelector("i");

        boton.addEventListener("click", function() {

            if (password.type === "password") {

                password.type = "text";
                icono.classList.remove("bi-eye");
                icono.classList.add("bi-eye-slash");
                boton.setAttribute("aria-label", "Ocultar contraseña");

            } else {

                password.type = "password";
                icono.classList.remove("bi-eye-slash");
                icono.classList.add("bi-eye");
                boton.setAttribute("aria-label", "Mostrar contraseña");

            }

        });

    });
</script>