/* ==========================================================================
   PANTRY — CAPA DE DATOS DE DEMOSTRACIÓN
   ==========================================================================

   Esta capa simula temporalmente la base de datos.

   IMPORTANTE:
   - Actualmente utiliza localStorage para que la demo sea funcional.
   - Más adelante será reemplazada por PHP + MySQL.
   - La estructura de los objetos está pensada para coincidir con las
     futuras entidades de la base de datos.

   Decisiones del proyecto:
   - Stock bajo manual = 1 unidad.
   - No se almacena ubicación.
   - Historial conserva únicamente nombre y fecha de agotamiento.
   - Al restaurar, se solicitan nuevamente los datos del producto.
   ========================================================================== */

const Pantry = (() => {
  const KEYS = {
    productos: "pantry_productos",
    historial: "pantry_historial",
    sensores: "pantry_sensores",
    notas: "pantry_notas",
  };

  /* ------------------------------------------------------------------------
     FECHAS
     ------------------------------------------------------------------------ */

  function fechaLocal() {
    const fecha = new Date();

    const year = fecha.getFullYear();
    const month = String(fecha.getMonth() + 1).padStart(2, "0");
    const day = String(fecha.getDate()).padStart(2, "0");

    return `${year}-${month}-${day}`;
  }

  function diasDesdeHoy(dias) {
    const fecha = new Date();

    fecha.setHours(12, 0, 0, 0);
    fecha.setDate(fecha.getDate() + dias);

    const year = fecha.getFullYear();
    const month = String(fecha.getMonth() + 1).padStart(2, "0");
    const day = String(fecha.getDate()).padStart(2, "0");

    return `${year}-${month}-${day}`;
  }

  /* ------------------------------------------------------------------------
     PRODUCTOS DE PRUEBA
     ------------------------------------------------------------------------ */

  const SEED_PRODUCTOS = [
    {
      id: 1,
      nombre: "Arroz 1 kg",
      categoria: "alimentos",
      cantidad: 4,
      fechaAdquisicion: diasDesdeHoy(-20),
      fechaVencimiento: diasDesdeHoy(120),
      notas: "",
      esSensor: false,
    },

    {
      id: 2,
      nombre: "Arroz 500 g",
      categoria: "alimentos",
      cantidad: 1,
      fechaAdquisicion: diasDesdeHoy(-10),
      fechaVencimiento: diasDesdeHoy(95),
      notas: "",
      esSensor: false,
    },

    {
      id: 3,
      nombre: "Leche entera 1 L",
      categoria: "alimentos",
      cantidad: 2,
      fechaAdquisicion: diasDesdeHoy(-3),
      fechaVencimiento: diasDesdeHoy(3),
      notas: "",
      esSensor: false,
    },

    {
      id: 4,
      nombre: "Atún en lata",
      categoria: "alimentos",
      cantidad: 6,
      fechaAdquisicion: diasDesdeHoy(-40),
      fechaVencimiento: diasDesdeHoy(-2),
      notas: "Revisar antes de consumir.",
      esSensor: false,
    },

    {
      id: 5,
      nombre: "Detergente líquido",
      categoria: "limpieza",
      cantidad: 1,
      fechaAdquisicion: diasDesdeHoy(-30),
      fechaVencimiento: diasDesdeHoy(200),
      notas: "",
      esSensor: false,
    },

    {
      id: 6,
      nombre: "Jabón para trastes",
      categoria: "limpieza",
      cantidad: 3,
      fechaAdquisicion: diasDesdeHoy(-15),
      fechaVencimiento: diasDesdeHoy(300),
      notas: "",
      esSensor: false,
    },

    {
      id: 7,
      nombre: "Pasta dental",
      categoria: "higiene",
      cantidad: 2,
      fechaAdquisicion: diasDesdeHoy(-25),
      fechaVencimiento: diasDesdeHoy(250),
      notas: "",
      esSensor: false,
    },

    {
      id: 8,
      nombre: "Papel higiénico",
      categoria: "higiene",
      cantidad: 5,
      fechaAdquisicion: diasDesdeHoy(-8),
      fechaVencimiento: null,
      notas: "",
      esSensor: false,
    },

    {
      id: 9,
      nombre: "Arroz a granel",
      categoria: "alimentos",
      cantidad: null,
      fechaAdquisicion: diasDesdeHoy(-5),
      fechaVencimiento: null,
      notas: "",
      esSensor: true,
      sensorId: "sensor-1",
      pesoActual: 734,
      pesoMinimo: 200,
    },

    {
      id: 10,
      nombre: "Azúcar a granel",
      categoria: "alimentos",
      cantidad: null,
      fechaAdquisicion: diasDesdeHoy(-12),
      fechaVencimiento: null,
      notas: "",
      esSensor: true,
      sensorId: "sensor-2",
      pesoActual: 180,
      pesoMinimo: 250,
    },
  ];

  /* ------------------------------------------------------------------------
     HISTORIAL

     Solo se conserva:
     - id del registro histórico
     - nombre
     - fecha de agotamiento
     ------------------------------------------------------------------------ */

  const SEED_HISTORIAL = [
    {
      id: 101,
      nombre: "Café molido 250 g",
      fecha: diasDesdeHoy(-4),
    },
  ];

  /* ------------------------------------------------------------------------
     SENSORES
     ------------------------------------------------------------------------ */

  const SEED_SENSORES = [
    {
      id: "sensor-1",
      nombre: "Sensor 1",
      estado: "conectado",
      productoId: 9,
      ultimaMedicion: 734,
    },

    {
      id: "sensor-2",
      nombre: "Sensor 2",
      estado: "desconectado",
      productoId: 10,
      ultimaMedicion: 520,
    },
  ];

  /* ------------------------------------------------------------------------
     NOTAS
     ------------------------------------------------------------------------ */

  const SEED_NOTAS = [
    {
      id: 201,
      titulo: "Lista del súper",
      contenido: "Comprar arroz y detergente.",
      fecha: diasDesdeHoy(-1),
    },

    {
      id: 202,
      titulo: "Recordatorio",
      contenido: "Revisar fecha de vencimiento de la leche.",
      fecha: diasDesdeHoy(0),
    },
  ];

  /* ------------------------------------------------------------------------
     LOCAL STORAGE
     ------------------------------------------------------------------------ */

  function seedIfEmpty(key, seed) {
    if (localStorage.getItem(key) === null) {
      localStorage.setItem(key, JSON.stringify(seed));
    }
  }

  function init() {
    seedIfEmpty(KEYS.productos, SEED_PRODUCTOS);

    seedIfEmpty(KEYS.historial, SEED_HISTORIAL);

    seedIfEmpty(KEYS.sensores, SEED_SENSORES);

    seedIfEmpty(KEYS.notas, SEED_NOTAS);
  }

  function get(key) {
    try {
      return JSON.parse(localStorage.getItem(key) || "[]");
    } catch (error) {
      console.error("Error leyendo datos de Pantry:", error);

      return [];
    }
  }

  function set(key, value) {
    localStorage.setItem(key, JSON.stringify(value));
  }

  function nextId(list) {
    if (!list.length) {
      return 1;
    }

    return Math.max(...list.map((item) => Number(item.id) || 0)) + 1;
  }

  /* ------------------------------------------------------------------------
     RESET DE DEMOSTRACIÓN
     ------------------------------------------------------------------------ */

  function resetDemo() {
    localStorage.setItem(KEYS.productos, JSON.stringify(SEED_PRODUCTOS));

    localStorage.setItem(KEYS.historial, JSON.stringify(SEED_HISTORIAL));

    localStorage.setItem(KEYS.sensores, JSON.stringify(SEED_SENSORES));

    localStorage.setItem(KEYS.notas, JSON.stringify(SEED_NOTAS));
  }

  /* ------------------------------------------------------------------------
     INICIALIZACIÓN
     ------------------------------------------------------------------------ */

  init();

  /* ------------------------------------------------------------------------
     API PÚBLICA
     ------------------------------------------------------------------------ */

  return {
    KEYS,

    get,
    set,
    nextId,
    resetDemo,

    fechaLocal,

    getProductos: () => get(KEYS.productos),

    saveProductos: (productos) => set(KEYS.productos, productos),

    getHistorial: () => get(KEYS.historial),

    saveHistorial: (historial) => set(KEYS.historial, historial),

    getSensores: () => get(KEYS.sensores),

    saveSensores: (sensores) => set(KEYS.sensores, sensores),

    getNotas: () => get(KEYS.notas),

    saveNotas: (notas) => set(KEYS.notas, notas),
  };
})();
