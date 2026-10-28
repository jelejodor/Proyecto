<?php

session_start();

if (!isset($_SESSION["usuario_id"])) {
    header("Location: login.php");
    exit;
}

require_once "config/conexion.php";

$usuario_id = $_SESSION["usuario_id"];


/*
 * OBTENER PREFERENCIAS DE APARIENCIA
 */

$sqlPreferencias = "SELECT
                        tema,
                        paleta,
                        notificar_stock_bajo,
                        notificar_vencimiento
                    FROM usuarios
                    WHERE id = ?";

$stmtPreferencias = $conexion->prepare($sqlPreferencias);

if (!$stmtPreferencias) {
    die("Error al consultar las preferencias: " . $conexion->error);
}

$stmtPreferencias->bind_param(
    "i",
    $usuario_id
);

$stmtPreferencias->execute();

$resultadoPreferencias = $stmtPreferencias->get_result();

$preferencias = $resultadoPreferencias->fetch_assoc();

$tema_actual = $preferencias["tema"] ?? "claro";
$paleta_actual = $preferencias["paleta"] ?? "verde";

$notificar_stock_bajo =
    (bool) ($preferencias["notificar_stock_bajo"] ?? true);

$notificar_vencimiento =
    (bool) ($preferencias["notificar_vencimiento"] ?? true);

$stmtPreferencias->close();

/*
 * OBTENER SENSORES DEL USUARIO
 */

$sqlSensores = "SELECT 
                    s.id,
                    s.nombre,
                    s.identificador,
                    s.ultima_medicion,
                    s.fecha_ultima_medicion,
                    p.nombre AS producto_nombre,
                    p.tara AS producto_tara
                FROM sensores s
                LEFT JOIN productos p
                    ON p.sensor_id = s.id
                    AND p.usuario_id = s.usuario_id
                WHERE s.usuario_id = ?
                ORDER BY s.id DESC";

$stmtSensores = $conexion->prepare($sqlSensores);

if (!$stmtSensores) {
    die("Error al consultar los sensores: " . $conexion->error);
}

$stmtSensores->bind_param(
    "i",
    $usuario_id
);

$stmtSensores->execute();

$resultadoSensores = $stmtSensores->get_result();

$stmtSensores->close();


include "includes/header.php";
include "includes/sidebar.php";
?>



<main class="main-content">

    <div class="pantry-topbar">

        <div>

            <span class="pantry-eyebrow">
                Shelv · Configuración
            </span>

            <h1>Configuración</h1>

            <p class="text-secondary mb-0">
                Personalizá Shelv según tus preferencias.
            </p>

        </div>

    </div>

    <div class="configuracion-layout">

        <!-- MENÚ DE CONFIGURACIÓN -->
        <aside class="configuracion-menu">

            <button class="config-menu-item active" data-seccion="cuenta">
                <span>👤</span>
                <span>Cuenta</span>
            </button>

            <button class="config-menu-item" data-seccion="apariencia">
                <span>🎨</span>
                <span>Apariencia</span>
            </button>

            <button class="config-menu-item" data-seccion="notificaciones">
                <span>🔔</span>
                <span>Notificaciones</span>
            </button>

            <button class="config-menu-item" data-seccion="sensores">
                <span>⚖️</span>
                <span>Sensores</span>
            </button>

            <button class="config-menu-item" data-seccion="ayuda">
                <span>❓</span>
                <span>Ayuda y consultas</span>
            </button>

        </aside>


        <!-- CONTENIDO -->
        <section class="configuracion-contenido">


            <!-- CUENTA -->
            <div class="config-seccion activa" id="cuenta">

                <div class="config-titulo">
                    <h2>Cuenta</h2>
                    <p>Administrá la información de tu cuenta.</p>
                </div>

                <div class="config-form">

                    <!-- NOMBRE -->
                    <div class="config-opcion">

                        <div>
                            <h3>Nombre</h3>
                            <p>
                                <?= htmlspecialchars($_SESSION["usuario_nombre"] ?? "No disponible") ?>
                            </p>
                        </div>

                        <button
                            type="button"
                            class="config-button-secondary"
                            data-bs-toggle="modal"
                            data-bs-target="#modalCambiarNombre">
                            Cambiar nombre
                        </button>

                    </div>


                    <!-- CORREO ELECTRÓNICO -->
                    <div class="config-opcion">

                        <div>
                            <h3>Correo electrónico</h3>
                            <p>
                                <?= htmlspecialchars($_SESSION["usuario_email"] ?? "No disponible") ?>
                            </p>
                        </div>

                        <button
                            type="button"
                            class="config-button-secondary"
                            data-bs-toggle="modal"
                            data-bs-target="#modalCambiarCorreo">
                            Cambiar correo electrónico
                        </button>

                    </div>


                    <!-- CONTRASEÑA -->
                    <div class="config-opcion">

                        <div>
                            <h3>Contraseña</h3>
                            <p>
                                Cambiá tu contraseña de acceso a Shelv.
                            </p>
                        </div>

                        <button
                            type="button"
                            class="config-button-secondary"
                            data-bs-toggle="modal"
                            data-bs-target="#modalCambiarContrasena">
                            Cambiar contraseña
                        </button>

                    </div>

                </div>

            </div>


            <!-- APARIENCIA -->
            <div class="config-seccion" id="apariencia">

                <div class="config-titulo">
                    <h2>Apariencia</h2>
                    <p>Personalizá cómo se ve Shelv.</p>
                </div>

                <div class="config-bloque">

                    <h3>Paleta de colores</h3>

                    <p>
                        Elegí la paleta que querés utilizar en Shelv.
                    </p>

                    <div class="config-paletas">

                        <button
                            type="button"
                            class="config-paleta <?= $paleta_actual === 'verde' ? 'activa' : '' ?>"
                            data-paleta="verde">

                            <span class="paleta-color verde"></span>
                            <span>Verde Shelv</span>

                        </button>


                        <button
                            type="button"
                            class="config-paleta <?= $paleta_actual === 'lavanda' ? 'activa' : '' ?>"
                            data-paleta="lavanda">

                            <span class="paleta-color lavanda"></span>
                            <span>Lavanda</span>

                        </button>


                        <button
                            type="button"
                            class="config-paleta <?= $paleta_actual === 'celeste' ? 'activa' : '' ?>"
                            data-paleta="celeste">

                            <span class="paleta-color celeste"></span>
                            <span>Celeste</span>

                        </button>


                        <button
                            type="button"
                            class="config-paleta <?= $paleta_actual === 'durazno' ? 'activa' : '' ?>"
                            data-paleta="durazno">

                            <span class="paleta-color durazno"></span>
                            <span>Durazno</span>

                        </button>


                        <button
                            type="button"
                            class="config-paleta <?= $paleta_actual === 'amarillo' ? 'activa' : '' ?>"
                            data-paleta="amarillo">

                            <span class="paleta-color amarillo"></span>
                            <span>Amarillo pastel</span>

                        </button>


                        <button
                            type="button"
                            class="config-paleta <?= $paleta_actual === 'rosa' ? 'activa' : '' ?>"
                            data-paleta="rosa">

                            <span class="paleta-color rosa"></span>
                            <span>Rosa pastel</span>

                        </button>

                    </div>

                </div>

                <div class="config-bloque">

                    <h3>Tema</h3>

                    <p>
                        Elegí el modo de visualización.
                    </p>

                    <div class="config-temas">

                        <button
                            type="button"
                            class="config-tema <?= $tema_actual === 'claro' ? 'activo' : '' ?>"
                            data-tema="claro">

                            ☀️ Claro

                        </button>

                        <button
                            type="button"
                            class="config-tema <?= $tema_actual === 'oscuro' ? 'activo' : '' ?>"
                            data-tema="oscuro">

                            🌙 Oscuro

                        </button>

                    </div>

                </div>

            </div>
            <!-- NOTIFICACIONES -->

            <div class="config-seccion" id="notificaciones">

                <div class="config-titulo">

                    <h2>Notificaciones</h2>

                    <p>
                        Elegí qué alertas querés recibir.
                    </p>

                </div>

                <form
                    action="guardar_notificaciones.php"
                    method="POST">

                    <div class="config-opcion">

                        <div>

                            <h3>Stock bajo</h3>

                            <p>
                                Recibir avisos cuando un producto tenga poco stock.
                            </p>

                        </div>

                        <label class="config-switch">

                            <input
                                type="checkbox"
                                name="notificar_stock_bajo"
                                value="1"
                                <?= $notificar_stock_bajo ? "checked" : "" ?>>

                            <span></span>

                        </label>

                    </div>


                    <div class="config-opcion">

                        <div>

                            <h3>Productos por vencer</h3>

                            <p>
                                Recibir avisos cuando un producto esté próximo a vencer.
                            </p>

                        </div>

                        <label class="config-switch">

                            <input
                                type="checkbox"
                                name="notificar_vencimiento"
                                value="1"
                                <?= $notificar_vencimiento ? "checked" : "" ?>>

                            <span></span>

                        </label>

                    </div>


                    <button
                        type="submit"
                        class="config-button-secondary mt-3">

                        Guardar preferencias

                    </button>

                </form>

            </div>
            <!-- SENSORES -->
            <div class="config-seccion" id="sensores">

                <div class="config-titulo">
                    <h2>Sensores</h2>
                    <p>Administrá los sensores conectados a Shelv.</p>
                </div>

                <?php if ($resultadoSensores->num_rows > 0): ?>

                    <?php while ($sensor = $resultadoSensores->fetch_assoc()): ?>

                        <div class="config-sensor">

                            <div class="config-sensor-icon">
                                ⚖️
                            </div>

                            <div class="config-sensor-info">

                                <h3>
                                    <?= htmlspecialchars($sensor["nombre"]) ?>
                                </h3>

                                <p>
                                    Identificador:
                                    <strong>
                                        <?= htmlspecialchars($sensor["identificador"]) ?>
                                    </strong>
                                </p>

                                <?php if ($sensor["ultima_medicion"] !== null): ?>

                                    <p>
                                        Última medición:
                                        <strong>
                                            <?= number_format((float)$sensor["ultima_medicion"], 0, ",", ".") ?> g
                                        </strong>
                                    </p>

                                <?php else: ?>

                                    <p>
                                        Última medición:
                                        <strong>Sin mediciones</strong>
                                    </p>

                                <?php endif; ?>

                                <?php if ($sensor["producto_nombre"] !== null): ?>

                                    <p>
                                        Producto vinculado:
                                        <strong>
                                            <?= htmlspecialchars($sensor["producto_nombre"]) ?>
                                        </strong>
                                    </p>

                                    <p>
                                        Tara del recipiente:
                                        <strong>
                                            <?= number_format((float)($sensor["producto_tara"] ?? 0), 0, ",", ".") ?> g
                                        </strong>
                                    </p>

                                <?php else: ?>

                                    <p>
                                        Producto vinculado:
                                        <strong>Sin producto vinculado</strong>
                                    </p>

                                <?php endif; ?>



                            </div>

                            <a
                                href="configurar_sensor.php?id=<?= $sensor['id'] ?>"
                                class="config-button-secondary">
                                Configurar
                            </a>

                        </div>

                    <?php endwhile; ?>

                <?php else: ?>

                    <div class="config-sensor">

                        <div class="config-sensor-icon">
                            ⚖️
                        </div>

                        <div class="config-sensor-info">

                            <h3>No hay sensores registrados</h3>

                            <p>
                                Cuando agregues un sensor a tu cuenta,
                                aparecerá acá.
                            </p>

                        </div>

                    </div>

                <?php endif; ?>

            </div>


            <!-- AYUDA -->
            <div class="config-seccion" id="ayuda">

                <div class="config-titulo">

                    <h2>Ayuda y consultas</h2>

                    <p>
                        Información rápida para ayudarte a usar Shelv.
                    </p>

                </div>

                <details class="config-ayuda">

                    <summary>
                        <span>¿Cómo agrego un producto?</span>
                    </summary>

                    <div class="config-ayuda-contenido">

                        <p><strong>Paso 1:</strong> Entrá a <strong>Productos</strong>.</p>

                        <p><strong>Paso 2:</strong> Seleccioná <strong>Agregar producto</strong>.</p>

                        <p><strong>Paso 3:</strong> Escribí el nombre del producto y elegí una categoría:
                            <strong>Alimentos</strong>, <strong>Limpieza</strong> o <strong>Higiene</strong>.
                        </p>

                        <p><strong>Paso 4:</strong> Si es un producto manual, indicá la cantidad en unidades.</p>

                        <p><strong>Paso 5:</strong> Agregá la fecha de vencimiento si corresponde.</p>

                        <p><strong>Paso 6:</strong> Si el producto utiliza un sensor de peso, activá la opción
                            correspondiente y seleccioná el sensor disponible.
                        </p>

                        <p>
                            Los sensores están destinados a productos sólidos y trabajan con el peso expresado en gramos o kilogramos.
                        </p>

                        <p><strong>Paso 7:</strong> Guardá el producto. Aparecerá automáticamente en tu lista.</p>

                    </div>

                </details>


                <details class="config-ayuda">

                    <summary>
                        <span>¿Cómo funcionan las alertas?</span>
                    </summary>

                    <div class="config-ayuda-contenido">

                        <p>
                            Shelv controla el <strong>stock</strong> y las <strong>fechas de vencimiento</strong>
                            de tus productos.
                        </p>

                        <p>
                            En productos manuales, se considera stock bajo cuando quedan
                            <strong>1 unidad o menos</strong>.
                        </p>

                        <p>
                            En productos con sensor, el stock es bajo cuando el peso actual
                            alcanza o queda por debajo del <strong>peso mínimo configurado</strong>.
                        </p>

                        <p>
                            Para el vencimiento: los productos vencidos incluyen la fecha de hoy,
                            los que vencen dentro de <strong>7 días</strong> aparecen como próximos a vencer
                            y los demás permanecen normales.
                        </p>

                        <p>
                            Desde <strong>Configuración → Notificaciones</strong> podés activar o desactivar
                            los avisos de <strong>Stock bajo</strong> y <strong>Productos por vencer</strong>.
                        </p>

                        <p>
                            Al desactivar una categoría, esas alertas dejan de aparecer en la sección
                            <strong>Alertas</strong>.
                        </p>

                    </div>

                </details>


                <details class="config-ayuda">

                    <summary>
                        <span>¿Cómo uso un sensor?</span>
                    </summary>

                    <div class="config-ayuda-contenido">

                        <p>
                            Los sensores permiten controlar automáticamente el peso disponible
                            de productos sólidos.
                        </p>

                        <p><strong>Paso 1:</strong> Registrá el sensor en tu cuenta utilizando su
                            <strong>identificador único</strong>.
                        </p>

                        <p><strong>Paso 2:</strong> Asignale un nombre para identificarlo fácilmente,
                            por ejemplo, <strong>Balanza de cocina</strong>.
                        </p>

                        <p><strong>Paso 3:</strong> Asociá el sensor a un producto sólido.</p>

                        <p><strong>Paso 4:</strong> Configurá el <strong>peso mínimo</strong> que querés utilizar
                            para detectar stock bajo.
                        </p>

                        <p><strong>Paso 5:</strong> El sensor mide el peso mediante una celda de carga
                            y un módulo HX711. El ESP32 procesa la medición y la envía mediante Wi-Fi.
                        </p>

                        <p><strong>Paso 6:</strong> Shelv identifica el sensor mediante su identificador único
                            y actualiza la información del producto.
                        </p>

                        <p><strong>Paso 7:</strong> Cuando el peso alcanza el mínimo configurado,
                            Shelv puede mostrar una alerta de <strong>Stock bajo</strong>.
                        </p>

                        <p>
                            En una futura versión pública, el usuario recibiría un sensor con su identificador,
                            lo registraría en su cuenta y realizaría la configuración desde Shelv.
                            El dispositivo enviaría automáticamente las mediciones al servidor mediante internet,
                            sin necesidad de programar el ESP32 ni realizar configuraciones manuales.
                        </p>

                    </div>

                </details>


                <details class="config-ayuda">

                    <summary>
                        <span>¿Qué puedo hacer desde Historial?</span>
                    </summary>

                    <div class="config-ayuda-contenido">

                        <p>
                            En <strong>Historial</strong> podés consultar los productos que se agotaron
                            de tu inventario.
                        </p>

                        <p>
                            Cuando un producto manual llega a <strong>0 unidades</strong>, deja de aparecer
                            en la lista activa y se registra automáticamente en el historial.
                        </p>

                        <p>
                            Cada registro muestra la <strong>categoría</strong>, el <strong>nombre del producto</strong>
                            y la <strong>fecha de agotamiento</strong>.
                        </p>

                        <p>
                            Si querés volver a utilizar un producto agotado, podés seleccionar
                            <strong>Restaurar</strong> para recuperarlo en tu inventario.
                        </p>

                    </div>

                </details>

            </div>


        </section>

    </div>

</main>


<script>
    document.addEventListener("DOMContentLoaded", function() {

        const botones = document.querySelectorAll(".config-menu-item");
        const secciones = document.querySelectorAll(".config-seccion");

        botones.forEach(function(boton) {

            boton.addEventListener("click", function() {

                const seccion = boton.dataset.seccion;

                botones.forEach(function(item) {
                    item.classList.remove("active");
                });

                secciones.forEach(function(item) {
                    item.classList.remove("activa");
                });

                boton.classList.add("active");

                const contenido = document.getElementById(seccion);

                if (contenido) {
                    contenido.classList.add("activa");
                }

            });

        });
        /*
         * CAMBIAR PALETA
         */

        const botonesPaleta = document.querySelectorAll(".config-paleta");

        botonesPaleta.forEach(function(boton) {

            boton.addEventListener("click", function() {


                const paleta = boton.dataset.paleta;

                const formulario = document.createElement("form");

                formulario.method = "POST";
                formulario.action = "guardar_apariencia.php";

                const input = document.createElement("input");

                input.type = "hidden";
                input.name = "paleta";
                input.value = paleta;

                formulario.appendChild(input);

                document.body.appendChild(formulario);

                formulario.submit();

            });

        });

        const botonesTema = document.querySelectorAll(".config-tema");

        botonesTema.forEach(function(boton) {

            boton.addEventListener("click", function() {


                const tema = boton.dataset.tema;

                const formulario = document.createElement("form");

                formulario.method = "POST";
                formulario.action = "guardar_apariencia.php";

                const input = document.createElement("input");

                input.type = "hidden";
                input.name = "tema";
                input.value = tema;

                formulario.appendChild(input);

                document.body.appendChild(formulario);

                formulario.submit();

            });

        });

    });
</script>

<!-- MODAL: CAMBIAR NOMBRE -->
<div class="modal fade" id="modalCambiarNombre" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Cambiar nombre</h5>

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal">
                </button>
            </div>

            <form method="POST" action="cambiar_nombre.php">

                <div class="modal-body">

                    <label class="form-label">
                        Nuevo nombre
                    </label>

                    <input
                        type="text"
                        name="nombre"
                        class="form-control"
                        value="<?= htmlspecialchars($_SESSION["usuario_nombre"] ?? "") ?>"
                        required>

                </div>

                <div class="modal-footer">

                    <button
                        type="button"
                        class="btn btn-secondary"
                        data-bs-dismiss="modal">
                        Cancelar
                    </button>

                    <button
                        type="submit"
                        class="btn btn-success">
                        Guardar
                    </button>

                </div>

            </form>

        </div>
    </div>
</div>


<!-- MODAL: CAMBIAR CORREO -->
<div class="modal fade" id="modalCambiarCorreo" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Cambiar correo electrónico</h5>

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal">
                </button>
            </div>

            <form method="POST" action="cambiar_correo.php">

                <div class="modal-body">

                    <label class="form-label">
                        Nuevo correo electrónico
                    </label>

                    <input
                        type="email"
                        name="email"
                        class="form-control"
                        value="<?= htmlspecialchars($_SESSION["usuario_email"] ?? "") ?>"
                        required>

                </div>

                <div class="modal-footer">

                    <button
                        type="button"
                        class="btn btn-secondary"
                        data-bs-dismiss="modal">
                        Cancelar
                    </button>

                    <button
                        type="submit"
                        class="btn btn-success">
                        Guardar
                    </button>

                </div>

            </form>

        </div>
    </div>
</div>


<!-- MODAL: CAMBIAR CONTRASEÑA -->

<div class="modal fade" id="modalCambiarContrasena" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Cambiar contraseña</h5>

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal">
                </button>
            </div>

            <form method="POST" action="cambiar_contrasena.php">

                <div class="modal-body">

                    <div class="mb-3">

                        <label class="form-label">
                            Contraseña actual
                        </label>

                        <input
                            type="password"
                            name="contrasena_actual"
                            class="form-control"
                            required>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">
                            Nueva contraseña
                        </label>

                        <input
                            type="password"
                            name="nueva_contrasena"
                            class="form-control"
                            required>

                    </div>

                    <div>

                        <label class="form-label">
                            Confirmar nueva contraseña
                        </label>

                        <input
                            type="password"
                            name="confirmar_contrasena"
                            class="form-control"
                            required>

                    </div>

                </div>

                <div class="modal-footer">

                    <button
                        type="button"
                        class="btn btn-secondary"
                        data-bs-dismiss="modal">
                        Cancelar
                    </button>

                    <button
                        type="submit"
                        class="btn btn-success">
                        Cambiar contraseña
                    </button>

                </div>

            </form>

        </div>
    </div>
</div>

<?php include "includes/footer.php"; ?>