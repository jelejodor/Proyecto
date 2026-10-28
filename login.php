<?php

session_start();

require_once "config/conexion.php";

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    if ($email === "" || $password === "") {

        $mensaje = "Por favor, completá todos los campos.";
    } else {

        $sql = "SELECT id, nombre, email, password
                FROM usuarios
                WHERE email = ?
                LIMIT 1";

        $stmt = $conexion->prepare($sql);

        if ($stmt) {

            $stmt->bind_param("s", $email);
            $stmt->execute();

            $resultado = $stmt->get_result();

            if ($resultado->num_rows === 1) {

                $usuario = $resultado->fetch_assoc();

                if (password_verify($password, $usuario["password"])) {

                    $_SESSION["usuario_id"] = $usuario["id"];
                    $_SESSION["usuario_nombre"] = $usuario["nombre"];
                    $_SESSION["usuario_email"] = $usuario["email"];

                    header("Location: dashboard.php");
                    exit;
                } else {

                    $mensaje = "Correo o contraseña incorrectos.";
                }
            } else {

                $mensaje = "Correo o contraseña incorrectos.";
            }

            $stmt->close();
        } else {

            $mensaje = "Error al preparar la consulta.";
        }
    }
}

?>

<?php include "includes/header.php"; ?>

<div class="auth-container">

    <div class="auth-card">

        <h2>Iniciar sesión</h2>

        <p>Bienvenido nuevamente a Shelv.</p>

        <?php if ($mensaje !== ""): ?>

            <div class="alert alert-danger">
                <?php echo htmlspecialchars($mensaje); ?>
            </div>

        <?php endif; ?>

        <form method="POST">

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
                Iniciar sesión
            </button>

        </form>

        <p class="mt-3">
            ¿Todavía no tenés una cuenta?
            <a href="registro.php">Crear cuenta</a>
        </p>

    </div>

</div>

<?php include "includes/footer.php"; ?>

<script>
document.addEventListener("DOMContentLoaded", function () {

    const password = document.getElementById("password");
    const boton = document.getElementById("mostrarPassword");
    const icono = boton.querySelector("i");

    boton.addEventListener("click", function () {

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