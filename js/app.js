/* ==========================================================================
   PANTRY — LÓGICA PRINCIPAL DEL FRONTEND
   ==========================================================================

   Este archivo controla:

   - Dashboard
   - Productos
   - Stock
   - Alertas
   - Historial
   - Restauración
   - Notas
   - Sensores
   - Formularios
   - Menú responsive

   Las páginas migradas a PHP/MySQL utilizan los datos renderizados
   directamente por PHP.

   Las funciones históricas que todavía utilizan Pantry/localStorage
   se mantienen para las páginas que todavía las necesitan.
   ========================================================================== */


/* ==========================================================================
   INICIALIZACIÓN
   ========================================================================== */

document.addEventListener("DOMContentLoaded", () => {

    wireMobileSidebar();

    renderDashboard();
    renderProductos();
    renderHistorial();
    renderSensores();

    wireAddProductForm();
    wireFiltrosProductos();

});


/* ==========================================================================
   CONSTANTES
   ========================================================================== */

const CATEGORIA_ICONO = {
    alimentos: "bi-basket2-fill",
    limpieza: "bi-droplet-half",
    higiene: "bi-heart-pulse-fill"
};

const CATEGORIA_LABEL = {
    alimentos: "Alimentos",
    limpieza: "Limpieza",
    higiene: "Higiene"
};


/* ==========================================================================
   UTILIDADES
   ========================================================================== */

/**
 * Escapa texto para evitar insertar HTML proveniente del usuario.
 */
function escapeHtml(value) {

    return String(value ?? "")
        .replaceAll("&", "&amp;")
        .replaceAll("<", "&lt;")
        .replaceAll(">", "&gt;")
        .replaceAll('"', "&quot;")
        .replaceAll("'", "&#039;");

}


/**
 * Formatea una fecha YYYY-MM-DD a DD/MM/YYYY.
 */
function fmtFecha(iso) {

    if (!iso) {
        return "—";
    }

    const partes = String(iso).split("-");

    if (partes.length !== 3) {
        return "—";
    }

    return `${partes[2]}/${partes[1]}/${partes[0]}`;

}


/**
 * Obtiene cantidad de días hasta una fecha.
 */
function diasHasta(iso) {

    if (!iso) {
        return null;
    }

    const hoy = new Date();

    hoy.setHours(
        0,
        0,
        0,
        0
    );

    const objetivo = new Date(
        `${iso}T00:00:00`
    );

    return Math.round(
        (objetivo - hoy) / 86400000
    );

}


/**
 * Normaliza texto para búsquedas.
 *
 * Ejemplos:
 *
 * "azucar" → "azucar"
 * "Azúcar" → "azucar"
 * "ARROZ"  → "arroz"
 */
function normalizarTexto(texto) {

    return String(texto ?? "")
        .toLowerCase()
        .normalize("NFD")
        .replace(/[\u0300-\u036f]/g, "")
        .trim();

}


/**
 * Devuelve las alertas correspondientes a un producto.
 */
function badgesDe(producto) {

    const badges = [];

    const dias = diasHasta(
        producto.fechaVencimiento
    );


    /* -----------------------------------------
       VENCIMIENTO
       ----------------------------------------- */

    if (dias !== null) {

        /*
         * Hoy también se considera vencido.
         */

        if (dias <= 0) {

            badges.push({
                label: "Vencido",
                tone: "red",
                icon: "bi-exclamation-octagon-fill"
            });

        } else if (dias <= 7) {

            badges.push({
                label: "Próximo a vencer",
                tone: "amber",
                icon: "bi-hourglass-split"
            });

        }

    }


    /* -----------------------------------------
       STOCK
       ----------------------------------------- */

    /*
     * Producto con sensor:
     * stock bajo cuando el peso actual es menor
     * o igual al peso mínimo.
     */

    if (producto.esSensor) {

        if (
            producto.pesoActual !== null &&
            producto.pesoActual !== undefined &&
            producto.pesoActual <= producto.pesoMinimo
        ) {

            badges.push({
                label: "Stock bajo",
                tone: "amber",
                icon: "bi-exclamation-triangle-fill"
            });

        }

    }

    /*
     * Producto manual:
     * stock bajo cuando quedan 1 unidad o menos.
     */

    else if (
        producto.cantidad !== null &&
        producto.cantidad !== undefined &&
        producto.cantidad <= 1
    ) {

        badges.push({
            label: "Stock bajo",
            tone: "amber",
            icon: "bi-exclamation-triangle-fill"
        });

    }


    return badges;

}


/**
 * Convierte un badge en HTML.
 */
function badgeHtml(badge) {

    return `
        <span class="badge-tag bg-tone-${badge.tone}">
            <i class="bi ${badge.icon}"></i>
            ${escapeHtml(badge.label)}
        </span>
    `;

}


/* ==========================================================================
   TOASTS
   ========================================================================== */

function toast(
    mensaje,
    tono = "green"
) {

    let holder =
        document.getElementById(
            "pantryToastHolder"
        );


    if (!holder) {

        holder =
            document.createElement("div");

        holder.id =
            "pantryToastHolder";

        holder.style.position =
            "fixed";

        holder.style.bottom =
            "20px";

        holder.style.right =
            "20px";

        holder.style.zIndex =
            "1080";

        holder.style.display =
            "flex";

        holder.style.flexDirection =
            "column";

        holder.style.gap =
            "8px";

        document.body.appendChild(
            holder
        );

    }


    const bg =
        tono === "red"
            ? "var(--red-soft)"
            : tono === "amber"
                ? "var(--amber-soft)"
                : "var(--green-soft)";


    const fg =
        tono === "red"
            ? "var(--red)"
            : tono === "amber"
                ? "var(--amber)"
                : "var(--green-deep)";


    const element =
        document.createElement("div");


    element.style.background = bg;
    element.style.color = fg;

    element.style.padding =
        "12px 16px";

    element.style.borderRadius =
        "12px";

    element.style.fontSize =
        "0.88rem";

    element.style.fontWeight =
        "600";

    element.style.boxShadow =
        "0 4px 14px rgba(0,0,0,0.1)";

    element.style.maxWidth =
        "320px";

    element.textContent =
        mensaje;


    holder.appendChild(
        element
    );


    setTimeout(() => {

        element.style.transition =
            "opacity .25s ease";

        element.style.opacity =
            "0";


        setTimeout(
            () => element.remove(),
            250
        );

    }, 3200);

}


/* ==========================================================================
   SIDEBAR RESPONSIVE
   ========================================================================== */

function wireMobileSidebar() {

    const button =
        document.getElementById(
            "btnOpenSidebar"
        );

    const sidebar =
        document.getElementById(
            "pantrySidebar"
        );

    const backdrop =
        document.getElementById(
            "sidebarBackdrop"
        );


    if (
        !button ||
        !sidebar ||
        !backdrop
    ) {
        return;
    }


    function closeSidebar() {

        sidebar.classList.remove(
            "show"
        );

        backdrop.classList.remove(
            "show"
        );

    }


    button.addEventListener(
        "click",
        () => {

            sidebar.classList.add(
                "show"
            );

            backdrop.classList.add(
                "show"
            );

        }
    );


    backdrop.addEventListener(
        "click",
        closeSidebar
    );

}


/* ==========================================================================
   DASHBOARD
   ========================================================================== */

function renderDashboard() {

    const container =
        document.getElementById(
            "dashboardStats"
        );


    if (!container) {
        return;
    }


    /*
     * Algunas páginas actuales utilizan PHP/MySQL.
     * Si Pantry no está disponible, no debemos romper
     * el resto de app.js.
     */

    if (
        typeof Pantry === "undefined"
    ) {
        return;
    }


    const productos =
        Pantry.getProductos();

    const historial =
        Pantry.getHistorial();

    const sensores =
        Pantry.getSensores();


    /* -----------------------------------------
       ESTADÍSTICAS
       ----------------------------------------- */

    const proximosAVencer =
        productos.filter(producto => {

            const dias =
                diasHasta(
                    producto.fechaVencimiento
                );

            return (
                dias !== null &&
                dias > 0 &&
                dias <= 7
            );

        }).length;


    const vencidos =
        productos.filter(producto => {

            const dias =
                diasHasta(
                    producto.fechaVencimiento
                );

            return (
                dias !== null &&
                dias <= 0
            );

        }).length;


    const stockBajo =
        productos.filter(producto => {

            return badgesDe(producto)
                .some(
                    badge =>
                        badge.label === "Stock bajo"
                );

        }).length;


    const sensoresConectados =
        sensores.filter(
            sensor =>
                sensor.estado === "conectado"
        ).length;


    const stats = [

        {
            icon: "bi-box-seam-fill",
            tone: "green",
            value: productos.length,
            label: "Productos actuales"
        },

        {
            icon: "bi-hourglass-split",
            tone: "amber",
            value: proximosAVencer,
            label: "Próximos a vencer"
        },

        {
            icon: "bi-exclamation-octagon-fill",
            tone: "red",
            value: vencidos,
            label: "Vencidos"
        },

        {
            icon: "bi-graph-down",
            tone: "amber",
            value: stockBajo,
            label: "Stock bajo"
        },

        {
            icon: "bi-clock-history",
            tone: "gray",
            value: historial.length,
            label: "Agotados recientemente"
        },

        {
            icon: "bi-broadcast",
            tone: "green",
            value:
                `${sensoresConectados}/${sensores.length}`,
            label: "Sensores conectados"
        }

    ];


    container.innerHTML =
        stats.map(stat => `

            <div class="col-6 col-lg-4">

                <div class="stat-card">

                    <div class="stat-icon bg-tone-${stat.tone}">

                        <i class="bi ${stat.icon}"></i>

                    </div>

                    <div>

                        <div class="stat-value">
                            ${stat.value}
                        </div>

                        <div class="stat-label">
                            ${stat.label}
                        </div>

                    </div>

                </div>

            </div>

        `).join("");


    /* -----------------------------------------
       PREVIEW DE ALERTAS
       ----------------------------------------- */

    const preview =
        document.getElementById(
            "dashboardAlertasPreview"
        );


    if (!preview) {
        return;
    }


    const alertas =
        productos.flatMap(producto =>

            badgesDe(producto).map(
                badge => ({
                    producto,
                    badge
                })
            )

        );


    if (!alertas.length) {

        preview.innerHTML = `

            <div class="pantry-empty py-3">

                <i class="bi bi-check-circle"></i>

                <div>
                    No hay alertas por ahora.
                </div>

            </div>

        `;

        return;
    }


    preview.innerHTML =
        alertas
            .slice(0, 4)
            .map(
                ({ producto, badge }) =>
                    alertItemHtml(
                        producto,
                        badge
                    )
            )
            .join("");

}


/* ==========================================================================
   PRODUCTOS
   ========================================================================== */

/*
 * Esta función pertenece al sistema anterior basado en localStorage.
 *
 * La página productos.php actual utiliza PHP/MySQL y tarjetas
 * .producto-item directamente.
 */

function renderProductos() {

    const grid =
        document.getElementById(
            "productosGrid"
        );


    if (!grid) {
        return;
    }


    if (
        typeof Pantry === "undefined"
    ) {
        return;
    }


    const categoria =
        window.PAGE_CATEGORIA ||
        null;


    const input =
        document.getElementById(
            "buscarProducto"
        );


    const textoBusqueda =
        normalizarTexto(
            input?.value || ""
        );


    let productos =
        Pantry.getProductos();


    if (categoria) {

        productos =
            productos.filter(
                producto =>
                    producto.categoria ===
                    categoria
            );

    }


    if (textoBusqueda) {

        productos =
            productos.filter(
                producto =>
                    normalizarTexto(
                        producto.nombre
                    ).startsWith(
                        textoBusqueda
                    )
            );

    }


    if (!productos.length) {

        grid.innerHTML = `

            <div class="col-12">

                <div class="pantry-empty">

                    <i class="bi bi-basket"></i>

                    No hay productos aquí todavía.

                </div>

            </div>

        `;

        return;
    }


    grid.innerHTML =
        productos
            .map(productoCardHtml)
            .join("");

}


/* ==========================================================================
   TARJETA DE PRODUCTO
   ========================================================================== */

function productoCardHtml(producto) {

    const badges =
        badgesDe(producto)
            .map(badgeHtml)
            .join("");


    const icono =
        CATEGORIA_ICONO[
            producto.categoria
        ] || "bi-box-seam";


    let controlHtml;


    /* -----------------------------------------
       PRODUCTO CON SENSOR
       ----------------------------------------- */

    if (producto.esSensor) {

        let sensor = null;

        if (
            typeof Pantry !== "undefined"
        ) {

            const sensores =
                Pantry.getSensores();

            sensor =
                sensores.find(
                    item =>
                        item.id ===
                        producto.sensorId
                );

        }


        const conectado =
            sensor?.estado === "conectado";


        controlHtml = `

            <div
                class="d-flex align-items-center justify-content-between mt-3"
            >

                <span
                    class="num fw-semibold"
                    style="font-size:1.05rem;"
                >
                    ${producto.pesoActual ?? "—"} g
                </span>

                <span
                    class="sensor-pill ${conectado ? "online" : "offline"}"
                >

                    <span class="dot"></span>

                    ${
                        conectado
                            ? "Sensor conectado"
                            : "Sensor desconectado"
                    }

                </span>

            </div>

            <div class="product-meta mt-1">

                Mínimo:

                <span class="num">
                    ${producto.pesoMinimo ?? "—"} g
                </span>

            </div>

        `;

    }


    /* -----------------------------------------
       PRODUCTO MANUAL
       ----------------------------------------- */

    else {

        controlHtml = `

            <div class="qty-control mt-3">

                <button
                    type="button"
                    onclick="decrementarProducto(${producto.id})"
                    aria-label="Restar una unidad"
                >

                    <i class="bi bi-dash"></i>

                </button>

                <span class="qty-value">
                    ${producto.cantidad ?? 0}
                </span>

                <button
                    type="button"
                    onclick="incrementarProducto(${producto.id})"
                    aria-label="Sumar una unidad"
                >

                    <i class="bi bi-plus"></i>

                </button>

            </div>

        `;

    }


    return `

        <div class="col-md-6 col-xl-4">

            <div class="product-card h-100">

                <div
                    class="d-flex justify-content-between align-items-start mb-2"
                >

                    <div class="product-icon">

                        <i class="bi ${icono}"></i>

                    </div>

                    ${
                        badges
                            ? `

                                <div
                                    class="d-flex flex-wrap gap-1 justify-content-end"
                                >
                                    ${badges}
                                </div>

                              `
                            : ""
                    }

                </div>


                <div class="product-name">

                    ${escapeHtml(
                        producto.nombre
                    )}

                </div>


                <div class="product-meta">

                    ${
                        CATEGORIA_LABEL[
                            producto.categoria
                        ] || "Sin categoría"
                    }

                </div>


                <div class="product-meta">

                    Vence:

                    ${fmtFecha(
                        producto.fechaVencimiento
                    )}

                </div>


                ${controlHtml}

            </div>

        </div>

    `;

}


/* ==========================================================================
   INCREMENTAR PRODUCTO
   ========================================================================== */

function incrementarProducto(id) {

    if (
        typeof Pantry === "undefined"
    ) {
        return;
    }


    const productos =
        Pantry.getProductos();


    const producto =
        productos.find(
            item => item.id === id
        );


    if (!producto) {
        return;
    }


    if (producto.esSensor) {
        return;
    }


    producto.cantidad += 1;


    Pantry.saveProductos(
        productos
    );


    renderProductos();
    renderDashboard();
    renderAlertas();

}


/* ==========================================================================
   DECREMENTAR PRODUCTO
   ========================================================================== */

function decrementarProducto(id) {

    if (
        typeof Pantry === "undefined"
    ) {
        return;
    }


    const productos =
        Pantry.getProductos();


    const indice =
        productos.findIndex(
            item => item.id === id
        );


    if (indice === -1) {
        return;
    }


    const producto =
        productos[indice];


    if (producto.esSensor) {
        return;
    }


    producto.cantidad -= 1;


    /* -----------------------------------------
       PRODUCTO AGOTADO
       ----------------------------------------- */

    if (producto.cantidad <= 0) {

        productos.splice(
            indice,
            1
        );


        Pantry.saveProductos(
            productos
        );


        const historial =
            Pantry.getHistorial();


        historial.unshift({

            id: Pantry.nextId(
                historial
            ),

            nombre: producto.nombre,

            fecha:
                Pantry.fechaLocal()

        });


        Pantry.saveHistorial(
            historial
        );


        toast(
            `${producto.nombre} se agotó y fue movido al historial.`,
            "amber"
        );

    }


    /* -----------------------------------------
       PRODUCTO TODAVÍA DISPONIBLE
       ----------------------------------------- */

    else {

        Pantry.saveProductos(
            productos
        );

    }


    renderProductos();
    renderDashboard();
    renderHistorial();
    renderAlertas();

}


/* ==========================================================================
   FILTROS DE PRODUCTOS
   ========================================================================== */

/*
 * IMPORTANTE:
 *
 * Esta función está pensada para productos.php actual,
 * que utiliza PHP/MySQL.
 *
 * NO utiliza Pantry.
 *
 * Busca directamente las tarjetas:
 *
 * .producto-item
 *
 * y sus atributos:
 *
 * data-nombre
 * data-categoria
 * data-stock
 * data-vencimiento
 */

function wireFiltrosProductos() {

    const buscar =
        document.getElementById(
            "buscarProducto"
        );

    const categoria =
        document.getElementById(
            "filtroCategoria"
        );

    const estado =
        document.getElementById(
            "filtroEstado"
        );


    /*
     * Si estamos en una página que no tiene
     * estos filtros, simplemente no hacemos nada.
     */

    if (
        !buscar &&
        !categoria &&
        !estado
    ) {
        return;
    }


    function aplicarFiltros() {

        /*
         * IMPORTANTE:
         *
         * Los productos se vuelven a buscar cada vez
         * que se aplica un filtro.
         *
         * Así no dependemos de una lista antigua
         * de tarjetas.
         */

        const productos =
            document.querySelectorAll(
                ".producto-item"
            );


        const texto =
            normalizarTexto(
                buscar?.value || ""
            );


        const categoriaSeleccionada =
            categoria?.value || "";


        const estadoSeleccionado =
            estado?.value || "";


        productos.forEach(
            producto => {

                const nombre =
                    normalizarTexto(
                        producto.dataset.nombre || ""
                    );


                const categoriaProducto =
                    producto.dataset.categoria || "";


                const stock =
                    producto.dataset.stock || "";


                const vencimiento =
                    producto.dataset.vencimiento || "";


                /*
                 * La búsqueda empieza desde el comienzo
                 * del nombre.
                 *
                 * Ejemplo:
                 *
                 * "ar" → Arroz
                 * "ar" → no encuentra Azúcar
                 */

                const coincideNombre =
                    texto === "" ||
                    nombre.startsWith(texto);


                const coincideCategoria =
                    categoriaSeleccionada === "" ||
                    categoriaProducto ===
                        categoriaSeleccionada;


                let coincideEstado = true;


                if (
                    estadoSeleccionado ===
                    "stock_normal"
                ) {

                    coincideEstado =
                        stock === "normal";

                }

                else if (
                    estadoSeleccionado ===
                    "stock_bajo"
                ) {

                    coincideEstado =
                        stock === "bajo";

                }

                else if (
                    estadoSeleccionado ===
                    "vencimiento_normal"
                ) {

                    coincideEstado =
                        vencimiento === "normal";

                }

                else if (
                    estadoSeleccionado ===
                    "proximo"
                ) {

                    coincideEstado =
                        vencimiento === "proximo";

                }

                else if (
                    estadoSeleccionado ===
                    "vencido"
                ) {

                    coincideEstado =
                        vencimiento === "vencido";

                }

                else if (
                    estadoSeleccionado ===
                    "sin_fecha"
                ) {

                    coincideEstado =
                        vencimiento === "sin_fecha";

                }


                const mostrar =
                    coincideNombre &&
                    coincideCategoria &&
                    coincideEstado;


                producto.classList.toggle(
                    "d-none",
                    !mostrar
                );

            }
        );

    }


    if (buscar) {

        buscar.addEventListener(
            "input",
            aplicarFiltros
        );

    }


    if (categoria) {

        categoria.addEventListener(
            "change",
            aplicarFiltros
        );

    }


    if (estado) {

        estado.addEventListener(
            "change",
            aplicarFiltros
        );

    }


    /*
     * Aplicamos una vez al cargar.
     */

    aplicarFiltros();

}


/* ==========================================================================
   AGREGAR PRODUCTO
   ========================================================================== */

function wireAddProductForm() {

    const form =
        document.getElementById(
            "formAgregarProducto"
        );


    if (!form) {
        return;
    }


    const checkSensor =
        document.getElementById(
            "productoUsaSensor"
        );


    const mensajeSensorSolido =
        document.getElementById(
            "mensajeSensorSolido"
        );


    const bloqueSensor =
        document.getElementById(
            "bloqueSensor"
        );


    const bloqueCantidad =
        document.getElementById(
            "bloqueCantidad"
        );


    const selectSensor =
        document.getElementById(
            "productoSensorId"
        );


    function poblarSensoresDisponibles() {

        const sensores =
            window.sensoresDisponibles || [];

        if (!selectSensor) {
            return;
        }

        if (!sensores.length) {

            selectSensor.innerHTML = `
                <option value="" selected>
                    Elegir sensor
                </option>

                <option value="" disabled>
                    No hay sensores disponibles
                </option>
            `;

            return;
        }

        selectSensor.innerHTML = `
            <option value="" selected>
                Elegir sensor
            </option>

            ${
                sensores
                    .map(
                        sensor => `
                            <option value="${escapeHtml(sensor.id)}">
                                ${escapeHtml(sensor.nombre)}
                            </option>
                        `
                    )
                    .join("")
            }
        `;
}


    /*
     * Si faltan elementos del formulario,
     * no debemos romper el resto del archivo.
     */

    if (
        !checkSensor ||
        !bloqueSensor ||
        !bloqueCantidad ||
        !mensajeSensorSolido
    ) {
        return;
    }


    checkSensor.addEventListener(
        "change",
        () => {

            const usaSensor =
                checkSensor.checked;


            bloqueSensor.classList.toggle(
                "d-none",
                !usaSensor
            );


            bloqueCantidad.classList.toggle(
                "d-none",
                usaSensor
            );


            mensajeSensorSolido.style.display =
                usaSensor
                    ? "block"
                    : "none";


            if (usaSensor) {

                poblarSensoresDisponibles();

            }

        }
    );

}


/* ==========================================================================
   HISTORIAL
   ========================================================================== */

function renderHistorial() {

    const container =
        document.getElementById(
            "historialLista"
        );


    if (!container) {
        return;
    }


    if (
        typeof Pantry === "undefined"
    ) {
        return;
    }


    const historial =
        Pantry.getHistorial();


    if (!historial.length) {

        container.innerHTML = `

            <div class="pantry-empty">

                <i class="bi bi-inboxes"></i>

                Todavía no hay productos
                en el historial.

            </div>

        `;

        return;
    }


    container.innerHTML =
        historial.map(
            item => `

                <div
                    class="pantry-card d-flex
                           align-items-center
                           justify-content-between
                           p-3 mb-2"
                >

                    <div
                        class="d-flex
                               align-items-center
                               gap-3"
                    >

                        <div class="product-icon">

                            <i class="bi bi-box-seam"></i>

                        </div>


                        <div>

                            <div class="product-name mb-0">

                                ${escapeHtml(
                                    item.nombre
                                )}

                            </div>


                            <div class="product-meta">

                                <span
                                    class="badge-tag bg-tone-gray"
                                >

                                    <i class="bi bi-x-circle"></i>

                                    Agotado

                                </span>

                                ·

                                ${fmtFecha(
                                    item.fecha
                                )}

                            </div>

                        </div>

                    </div>


                    <button
                        type="button"
                        class="btn-pantry-outline"
                        onclick="abrirRestaurar(${item.id})"
                    >

                        <i
                            class="bi bi-arrow-counterclockwise me-1"
                        ></i>

                        Restaurar

                    </button>

                </div>

            `
        ).join("");

}


/* ==========================================================================
   RESTAURAR
   ========================================================================== */

let restaurarIdActual = null;


function abrirRestaurar(id) {

    if (
        typeof Pantry === "undefined"
    ) {
        return;
    }


    const historial =
        Pantry.getHistorial();


    const item =
        historial.find(
            registro =>
                registro.id === id
        );


    if (!item) {
        return;
    }


    restaurarIdActual =
        id;


    const nombre =
        document.getElementById(
            "restaurarNombre"
        );


    if (nombre) {

        nombre.textContent =
            item.nombre;

    }


    const fechaAdquisicion =
        document.getElementById(
            "restaurarFechaAdquisicion"
        );


    if (fechaAdquisicion) {

        fechaAdquisicion.value =
            Pantry.fechaLocal();

    }


    const cantidad =
        document.getElementById(
            "restaurarCantidad"
        );


    if (cantidad) {

        cantidad.value =
            1;

    }


    const fechaVencimiento =
        document.getElementById(
            "restaurarFechaVencimiento"
        );


    if (fechaVencimiento) {

        fechaVencimiento.value =
            "";

    }


    const notas =
        document.getElementById(
            "restaurarNotas"
        );


    if (notas) {

        notas.value =
            "";

    }


    const usaSensor =
        document.getElementById(
            "restaurarUsaSensor"
        );


    if (usaSensor) {

        usaSensor.checked =
            false;

        usaSensor.dispatchEvent(
            new Event("change")
        );

    }


    const modal =
        document.getElementById(
            "modalRestaurar"
        );


    if (!modal) {

        toast(
            "El formulario de restauración todavía no está disponible.",
            "red"
        );

        return;
    }


    if (
        typeof bootstrap === "undefined"
    ) {

        toast(
            "No se pudo abrir el formulario de restauración.",
            "red"
        );

        return;
    }


    new bootstrap.Modal(
        modal
    ).show();

}


/**
 * Confirma la restauración utilizando los datos
 * ingresados nuevamente por el usuario.
 */
function confirmarRestaurar() {

    if (
        restaurarIdActual === null ||
        typeof Pantry === "undefined"
    ) {
        return;
    }


    const historial =
        Pantry.getHistorial();


    const indice =
        historial.findIndex(
            item =>
                item.id ===
                restaurarIdActual
        );


    if (indice === -1) {
        return;
    }


    const item =
        historial[indice];


    const categoria =
        document.getElementById(
            "restaurarCategoria"
        )?.value;


    const cantidad =
        Number(
            document.getElementById(
                "restaurarCantidad"
            )?.value
        );


    const fechaAdquisicion =
        document.getElementById(
            "restaurarFechaAdquisicion"
        )?.value ||
        Pantry.fechaLocal();


    const fechaVencimiento =
        document.getElementById(
            "restaurarFechaVencimiento"
        )?.value ||
        null;


    const notas =
        document.getElementById(
            "restaurarNotas"
        )?.value
            ?.trim() || "";


    const usaSensor =
        document.getElementById(
            "restaurarUsaSensor"
        )?.checked || false;


    if (!categoria) {

        toast(
            "Selecciona una categoría.",
            "red"
        );

        return;
    }


    if (
        !usaSensor &&
        cantidad < 1
    ) {

        toast(
            "La cantidad debe ser de al menos 1.",
            "red"
        );

        return;
    }


    const productos =
        Pantry.getProductos();


    const nuevo = {

        id: Pantry.nextId(
            productos
        ),

        nombre:
            item.nombre,

        categoria,

        cantidad:
            usaSensor
                ? null
                : cantidad,

        fechaAdquisicion,

        fechaVencimiento,

        notas,

        esSensor:
            usaSensor

    };


    /* -----------------------------------------
       SENSOR
       ----------------------------------------- */

    if (usaSensor) {

        const sensorId =
            document.getElementById(
                "restaurarSensorId"
            )?.value;


        if (!sensorId) {

            toast(
                "Selecciona un sensor.",
                "red"
            );

            return;
        }


        const pesoMinimo =
            Number(
                document.getElementById(
                    "restaurarPesoMinimo"
                )?.value
            );


        nuevo.sensorId =
            sensorId;


        nuevo.pesoActual =
            0;


        nuevo.pesoMinimo =
            pesoMinimo > 0
                ? pesoMinimo
                : 100;


        const sensores =
            Pantry.getSensores();


        const sensor =
            sensores.find(
                item =>
                    String(item.id) ===
                    String(sensorId)
            );


        if (!sensor) {

            toast(
                "El sensor seleccionado no existe.",
                "red"
            );

            return;
        }


        sensor.productoId =
            nuevo.id;


        sensor.ultimaMedicion =
            nuevo.pesoActual;


        Pantry.saveSensores(
            sensores
        );

    }


    /* -----------------------------------------
       GUARDAR PRODUCTO
       ----------------------------------------- */

    productos.push(
        nuevo
    );


    Pantry.saveProductos(
        productos
    );


    /* -----------------------------------------
       ELIMINAR DEL HISTORIAL
       ----------------------------------------- */

    historial.splice(
        indice,
        1
    );


    Pantry.saveHistorial(
        historial
    );


    toast(
        `${item.nombre} fue restaurado correctamente.`
    );


    const modal =
        document.getElementById(
            "modalRestaurar"
        );


    if (
        modal &&
        typeof bootstrap !== "undefined"
    ) {

        bootstrap.Modal
            .getInstance(modal)
            ?.hide();

    }


    restaurarIdActual =
        null;


    renderHistorial();
    renderProductos();
    renderDashboard();
    renderAlertas();

}


/* ==========================================================================
   ALERTAS
   ========================================================================== */

function alertItemHtml(
    producto,
    badge
) {

    let frase;


    if (
        badge.label ===
        "Vencido"
    ) {

        frase =
            `${producto.nombre} está vencido.`;

    }

    else if (
        badge.label ===
        "Próximo a vencer"
    ) {

        frase =
            `${producto.nombre} está próximo a vencer.`;

    }

    else {

        frase =
            `${producto.nombre} tiene stock bajo.`;

    }


    const iconBg =
        badge.tone === "red"
            ? "bg-tone-red"
            : "bg-tone-amber";


    return `

        <div class="alert-item">

            <div
                class="alert-icon ${iconBg}"
            >

                <i
                    class="bi ${badge.icon}"
                ></i>

            </div>


            <div>

                <div class="fw-semibold">

                    ${escapeHtml(
                        frase
                    )}

                </div>


                <div class="product-meta">

                    ${
                        CATEGORIA_LABEL[
                            producto.categoria
                        ] || "Sin categoría"
                    }

                </div>

            </div>

        </div>

    `;

}


/*
 * Esta función se conserva para las partes antiguas
 * de la aplicación que todavía la llaman.
 *
 * Si alertas.php actual ya trabaja directamente
 * con PHP/MySQL, simplemente no modifica nada.
 */

function renderAlertas() {

    const container =
        document.getElementById(
            "alertasLista"
        );


    if (!container) {
        return;
    }


    if (
        typeof Pantry === "undefined"
    ) {
        return;
    }


    const productos =
        Pantry.getProductos();


    const alertas =
        productos.flatMap(
            producto =>
                badgesDe(producto).map(
                    badge => ({
                        producto,
                        badge
                    })
                )
        );


    if (!alertas.length) {

        container.innerHTML = `

            <div class="col-12">

                <div class="pantry-empty">

                    <i class="bi bi-check-circle"></i>

                    No hay alertas por ahora.

                </div>

            </div>

        `;

        return;
    }


    container.innerHTML =
        alertas
            .map(
                ({ producto, badge }) =>
                    alertItemHtml(
                        producto,
                        badge
                    )
            )
            .join("");

}


/* ==========================================================================
   NOTAS
   ========================================================================== */

function renderNotas() {

    const container =
        document.getElementById(
            "notasLista"
        );


    if (!container) {
        return;
    }


    if (
        typeof Pantry === "undefined"
    ) {
        return;
    }


    const notas =
        Pantry.getNotas();


    if (!notas.length) {

        container.innerHTML = `

            <div class="col-12">

                <div class="pantry-empty">

                    <i class="bi bi-sticky"></i>

                    No hay notas todavía.

                </div>

            </div>

        `;

        return;
    }


    container.innerHTML =
        notas.map(
            nota => `

                <div class="col-md-6 col-xl-4">

                    <div class="note-card h-100">

                        <div
                            class="d-flex
                                   justify-content-between
                                   align-items-start"
                        >

                            <div class="product-name">

                                ${escapeHtml(
                                    nota.titulo
                                )}

                            </div>


                            <button
                                type="button"
                                class="btn btn-sm text-secondary"
                                onclick="eliminarNota(${nota.id})"
                                aria-label="Eliminar nota"
                            >

                                <i class="bi bi-trash"></i>

                            </button>

                        </div>


                        <p
                            class="mb-1 mt-1"
                            style="font-size:0.9rem;"
                        >

                            ${escapeHtml(
                                nota.contenido
                            )}

                        </p>


                        <div class="product-meta">

                            ${fmtFecha(
                                nota.fecha
                            )}

                        </div>

                    </div>

                </div>

            `
        ).join("");

}


/**
 * Elimina una nota del sistema antiguo.
 */
function eliminarNota(id) {

    if (
        typeof Pantry === "undefined"
    ) {
        return;
    }


    const notas =
        Pantry.getNotas();


    const nuevasNotas =
        notas.filter(
            nota =>
                nota.id !== id
        );


    Pantry.saveNotas(
        nuevasNotas
    );


    renderNotas();


    toast(
        "Nota eliminada correctamente."
    );

}


/* ==========================================================================
   SENSORES
   ========================================================================== */

function renderSensores() {

    const container =
        document.getElementById(
            "sensoresLista"
        );


    if (!container) {
        return;
    }


    if (
        typeof Pantry === "undefined"
    ) {
        return;
    }


    const sensores =
        Pantry.getSensores();


    const productos =
        Pantry.getProductos();


    if (!sensores.length) {

        container.innerHTML = `

            <div class="col-12">

                <div class="pantry-empty">

                    <i class="bi bi-broadcast"></i>

                    No hay sensores registrados.

                </div>

            </div>

        `;

        return;
    }


    container.innerHTML =
        sensores.map(
            sensor => {

                const producto =
                    productos.find(
                        item =>
                            item.id ===
                            sensor.productoId
                    );


                const conectado =
                    sensor.estado ===
                    "conectado";


                const peso =
                    conectado
                        ? (
                            producto?.pesoActual ??
                            sensor.ultimaMedicion
                        )
                        : sensor.ultimaMedicion;


                return `

                    <div class="col-md-6">

                        <div
                            class="pantry-card p-3 h-100"
                        >

                            <div
                                class="d-flex
                                       justify-content-between
                                       align-items-start
                                       mb-2"
                            >

                                <div>

                                    <div
                                        class="product-name mb-0"
                                    >

                                        ${escapeHtml(
                                            sensor.nombre
                                        )}

                                    </div>


                                    <div
                                        class="product-meta"
                                    >

                                        ${
                                            producto
                                                ? escapeHtml(
                                                    producto.nombre
                                                )
                                                : "Sin producto asignado"
                                        }

                                    </div>

                                </div>


                                <span
                                    class="sensor-pill ${
                                        conectado
                                            ? "online"
                                            : "offline"
                                    }"
                                >

                                    <span
                                        class="dot"
                                    ></span>

                                    ${
                                        conectado
                                            ? "Conectado"
                                            : "Desconectado"
                                    }

                                </span>

                            </div>


                            <div
                                class="d-flex
                                       align-items-baseline
                                       gap-2 mt-3"
                            >

                                <span
                                    class="num fw-semibold"
                                    style="font-size:1.6rem;"
                                >

                                    ${peso ?? "—"} g

                                </span>


                                <span
                                    class="product-meta"
                                >

                                    ${
                                        conectado
                                            ? "peso actual"
                                            : "última medición"
                                    }

                                </span>

                            </div>


                            <button
                                type="button"
                                class="btn-pantry-outline mt-3"
                                onclick="toggleSensor('${escapeHtml(sensor.id)}')"
                            >

                                <i
                                    class="bi bi-arrow-repeat me-1"
                                ></i>

                                ${
                                    conectado
                                        ? "Simular desconexión"
                                        : "Simular reconexión"
                                }

                            </button>

                        </div>

                    </div>

                `;

            }
        ).join("");

}


/* ==========================================================================
   CAMBIAR ESTADO DEL SENSOR
   ========================================================================== */

function toggleSensor(id) {

    if (
        typeof Pantry === "undefined"
    ) {
        return;
    }


    const sensores =
        Pantry.getSensores();


    const sensor =
        sensores.find(
            item =>
                String(item.id) ===
                String(id)
        );


    if (!sensor) {
        return;
    }


    const productos =
        Pantry.getProductos();


    const producto =
        productos.find(
            item =>
                String(item.id) ===
                String(sensor.productoId)
        );


    /* -----------------------------------------
       DESCONECTAR
       ----------------------------------------- */

    if (
        sensor.estado ===
        "conectado"
    ) {

        sensor.estado =
            "desconectado";


        if (producto) {

            sensor.ultimaMedicion =
                producto.pesoActual;

        }


        Pantry.saveSensores(
            sensores
        );


        toast(
            `${sensor.nombre} se desconectó. Se conserva la última medición.`,
            "amber"
        );

    }


    /* -----------------------------------------
       RECONECTAR
       ----------------------------------------- */

    else {

        sensor.estado =
            "conectado";


        const variacion =
            Math.round(
                (Math.random() - 0.5) * 20
            );


        const nuevoPeso =
            Math.max(
                0,
                (sensor.ultimaMedicion || 0) +
                variacion
            );


        sensor.ultimaMedicion =
            nuevoPeso;


        if (producto) {

            producto.pesoActual =
                nuevoPeso;

        }


        Pantry.saveSensores(
            sensores
        );


        Pantry.saveProductos(
            productos
        );


        toast(
            `${sensor.nombre} volvió a conectarse.`
        );

    }


    renderSensores();
    renderProductos();
    renderDashboard();
    renderAlertas();

}
