<aside class="sidebar">

    <div class="sidebar-brand">
        <div style="display: flex; align-items: center; gap: 10px;">
            <?php
            $logos = [
                "verde" => "Logo.png",
                "lavanda" => "Logo-lavanda.png",
                "celeste" => "Logo-celeste.png",
                "durazno" => "Logo-durazno.png",
                "amarillo" => "Logo-amarillo.png",
                "rosa" => "Logo-rosa.png"
            ];

            $logo_actual = $logos[$paleta_actual] ?? "Logo.png";
            ?>

            <img
                src="img/<?= htmlspecialchars($logo_actual) ?>"
                alt="Shelv"
                style="width: 55px; height: auto;">
            <h1 style="margin: 0;">Shelv</h1>
        </div>

        <p>Tu hogar, organizado.</p>
    </div>

    <nav class="sidebar-nav">

        <a href="dashboard.php">
            <span>🏠</span>
            <span>Inicio</span>
        </a>

        <a href="productos.php">
            <span>📦</span>
            <span>Productos</span>
        </a>

        <a href="alertas.php">
            <span>🔔</span>
            <span>Alertas</span>
        </a>

        <a href="historial.php">
            <span>🕘</span>
            <span>Historial</span>
        </a>

        <a href="notas.php">
            <span>📝</span>
            <span>Notas</span>
        </a>

        <a href="sensores.php">
            <span>⚖️</span>
            <span>Sensores</span>
        </a>

        <a href="configuracion.php">
            <span>⚙️</span>
            <span>Configuración</span>
        </a>

    </nav>

    <div class="sidebar-footer">
        <a
            href="#"
            data-bs-toggle="modal"
            data-bs-target="#modalCerrarSesion">

            <span>🚪</span>
            <span>Cerrar sesión</span>

        </a>
    </div>

</aside>
<!-- =========================================================
     MODAL CERRAR SESIÓN
========================================================= -->

<div
    class="modal fade"
    id="modalCerrarSesion"
    tabindex="-1"
    aria-labelledby="modalCerrarSesionLabel"
    aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content border-0">

            <div class="modal-header">

                <div>

                    <span class="pantry-eyebrow">
                        Cerrar sesión
                    </span>

                    <h2
                        class="modal-title h4"
                        id="modalCerrarSesionLabel">

                        ¿Quieres cerrar sesión?

                    </h2>

                </div>

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal"
                    aria-label="Cerrar">
                </button>

            </div>

            <div class="modal-body">

                <p class="text-muted mb-0">
                    Tu sesión se cerrará y tendrás que
                    iniciar sesión nuevamente para acceder
                    a Shelv.
                </p>

            </div>

            <div class="modal-footer">

                <button
                    type="button"
                    class="btn-pantry-outline"
                    data-bs-dismiss="modal">

                    Cancelar

                </button>

                <a
                    href="logout.php"
                    class="btn btn-danger">

                    Cerrar sesión

                </a>

            </div>

        </div>

    </div>

</div>