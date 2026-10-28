<?php

require_once "config/conexion.php";

include "includes/header.php";

?>

<main class="shelv-public">

    <!-- =====================================================
         NAVBAR
    ====================================================== -->

    <nav class="shelv-navbar">

        <div class="shelv-navbar-inner">

            <a href="index.php" class="shelv-brand">
                <img src="img/Logo.png" alt="Shelv" style="width: 75px; height: auto;">
                <span>Shelv</span>
            </a>

            <div class="shelv-navbar-actions">

                <a href="login.php" class="shelv-login-link">
                    Iniciar sesión
                </a>

                <a href="registro.php" class="shelv-register-button">
                    Crear cuenta
                </a>

            </div>

        </div>

    </nav>


    <!-- =====================================================
         PRESENTACIÓN
    ====================================================== -->

    <section class="shelv-hero">

        <div class="shelv-hero-content">

            <span class="shelv-hero-label">
                ORGANIZACIÓN DEL HOGAR
            </span>

            <h1>
                Shelv
            </h1>

            <p class="shelv-hero-description">
                Una aplicación para organizar y controlar
                los productos del hogar desde un solo lugar.
            </p>

            <p class="shelv-hero-detail">
                Registrá tus productos, consultá la cantidad disponible,
                controlá sus fechas de vencimiento y recibí alertas
                cuando algo necesita atención.
            </p>

        </div>


        <div class="shelv-hero-panel">

            <div class="shelv-panel-header">

                <div>
                    <span>MI HOGAR</span>
                    <h3>Inventario</h3>
                </div>

                <div class="shelv-panel-icon">
                    <span class="shelv-emoji">🏠</span>
                </div>

            </div>


            <div class="shelv-panel-item">

                <div class="shelv-panel-item-icon shelv-green-icon">
                    <span class="shelv-emoji">📦</span>
                </div>

                <div>
                    <strong>Productos</strong>
                    <span>Alimentos, limpieza e higiene</span>
                </div>

            </div>


            <div class="shelv-panel-item">

                <div class="shelv-panel-item-icon shelv-yellow-icon">
                    <span class="shelv-emoji">🔔</span>
                </div>

                <div>
                    <strong>Alertas</strong>
                    <span>Vencimientos y stock</span>
                </div>

            </div>


            <div class="shelv-panel-item">

                <div class="shelv-panel-item-icon shelv-blue-icon">
                    <span class="shelv-emoji">⚖️</span>
                </div>

                <div>
                    <strong>Sensores</strong>
                    <span>Medición de productos</span>
                </div>

            </div>

        </div>

    </section>


    <!-- =====================================================
         SOBRE SHELV
    ====================================================== -->

    <section class="shelv-about" id="sobre-shelv">

        <div class="shelv-section-heading">

            <span>¿QUÉ ES SHELV?</span>

            <h2>
                Organización de los productos
                <strong>desde un solo lugar.</strong>
            </h2>

            <p>
                Shelv es una aplicación web desarrollada para facilitar
                la organización de los productos que tenemos en casa.
                Su objetivo es reunir en un mismo espacio información
                que normalmente podemos tener repartida entre notas,
                memoria y distintos registros.
            </p>

            <p>
                Los productos pueden clasificarse en alimentos,
                limpieza e higiene, y cada uno puede contar con
                información como cantidad, fecha de adquisición,
                fecha de vencimiento y notas adicionales.
            </p>

        </div>

    </section>


    <!-- =====================================================
         FUNCIONES
    ====================================================== -->

    <section class="shelv-features">

        <div class="shelv-section-heading shelv-section-heading-center">

            <span>FUNCIONES</span>

            <h2>
                ¿Qué podés hacer con Shelv?
            </h2>

        </div>


        <div class="shelv-feature-grid">

            <article class="shelv-feature-card">

                <div class="shelv-feature-icon shelv-feature-green">
                    <span class="shelv-emoji">📦</span>
                </div>

                <h3>Productos</h3>

                <p>
                    Registrá los productos de tu hogar y
                    mantené actualizada su cantidad disponible.
                </p>

            </article>


            <article class="shelv-feature-card">

                <div class="shelv-feature-icon shelv-feature-yellow">
                    <span class="shelv-emoji">🔔</span>
                </div>

                <h3>Alertas</h3>

                <p>
                    Consultá rápidamente qué productos están
                    próximos a vencer, ya vencieron o tienen poco stock.
                </p>

            </article>


            <article class="shelv-feature-card">

                <div class="shelv-feature-icon shelv-feature-orange">
                    <span class="shelv-emoji">🕘</span>
                </div>

                <h3>Historial</h3>

                <p>
                    Conservá un registro de los productos que
                    se agotaron y recuperalos cuando sea necesario.
                </p>

            </article>


            <article class="shelv-feature-card">

                <div class="shelv-feature-icon shelv-feature-purple">
                    <span class="shelv-emoji">📝</span>
                </div>

                <h3>Notas</h3>

                <p>
                    Guardá recordatorios e información que quieras
                    tener disponible dentro de la aplicación.
                </p>

            </article>


            <article class="shelv-feature-card">

                <div class="shelv-feature-icon shelv-feature-blue">
                    <span class="shelv-emoji">⚖️</span>
                </div>

                <h3>Sensores</h3>

                <p>
                    Conectá un sensor de peso mediante ESP32 para
                    obtener mediciones de determinados productos.
                </p>

            </article>

        </div>

    </section>


    <!-- =====================================================
         TECNOLOGÍA
    ====================================================== -->

    <section class="shelv-technology">

        <div class="shelv-technology-content">

            <span>TECNOLOGÍA</span>

            <h2>
                Una aplicación web
                <strong>conectada a sensores.</strong>
            </h2>

            <p>
                Shelv combina una aplicación web con una base de
                datos MySQL y un sistema de sensores basado en ESP32.
                La aplicación permite administrar la información
                desde el navegador, mientras que el sensor de peso
                puede proporcionar datos sobre la cantidad disponible
                de un producto.
            </p>

            <p>
                De esta manera, el proyecto integra desarrollo web,
                bases de datos y electrónica en una misma aplicación.
            </p>

            <div class="shelv-tech-points">

                <div>

                    <span>Aplicación web</span>
                </div>

                <div>

                    <span>MySQL</span>
                </div>

                <div>

                    <span>ESP32</span>
                </div>

            </div>

        </div>

    </section>

    <!-- EQUIPO -->
<section class="shelv-team">

    <div class="shelv-section-heading shelv-section-heading-center">
        <span>EQUIPO DE DESARROLLO</span>

        <h2>
            Las integrantes
            <strong>de Shelv.</strong>
        </h2>

        <p>
            Shelv fue desarrollado como un proyecto colaborativo
            por nuestro equipo.
        </p>
    </div>

    <div class="shelv-team-grid">

        <article class="shelv-team-card">
            <div class="shelv-team-photo">
                <img src="img/integrantes/Vannina.jpg"
     alt="Vannina Rivas"
     style="width:150px; height:150px; object-fit:cover;">
            </div>
            <h3>Vannina Rivas</h3>
        </article>

        <article class="shelv-team-card">
            <div class="shelv-team-photo">
                <img src="img/integrantes/Lirio.jpg"
     alt="Lirio Ruiz"
     style="width:150px; height:150px; object-fit:cover;">
            </div>
            <h3>Lirio Ruiz</h3>
        </article>

        <article class="shelv-team-card">
            <div class="shelv-team-photo">
                <img src="img/integrantes/Jessica.jpg"
     alt="Jessica Salomón"
     style="width:150px; height:150px; object-fit:cover;">
            </div>
            <h3>Jessica Salomón</h3>
        </article>

       <article class="shelv-team-card">
            <div class="shelv-team-photo">
                <img src="img/integrantes/Jelena.jpg"
     alt="Jelena Jodorcovsky"
     style="width:150px; height:150px; object-fit:cover;">
            </div>
            <h3>Jelena Jodorcovsky</h3>
        </article>

    </div>

</section>


    <!-- =====================================================
         CIERRE
    ====================================================== -->

    <section class="shelv-cta">

        <span>EMPEZÁ A USAR SHELV</span>

        <h2>
            Organizá tus productos
            <strong>de una forma más sencilla.</strong>
        </h2>

        <p>
            Creá tu cuenta para comenzar a registrar y organizar
            los productos de tu hogar.
        </p>

        <a href="registro.php" class="shelv-primary-button">
            Crear cuenta
            <span class="shelv-emoji">→</span>
        </a>

    </section>


    <!-- FOOTER -->
    <footer class="shelv-public-footer">
        <p>
            Organización de los productos del hogar.
            <span class="shelv-trademark">™</span>
        </p>
    </footer>

    </mai


        <?php

        include "includes/footer.php";

        ?>