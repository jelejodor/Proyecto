```php
<?php

session_start();

if (!isset($_SESSION["usuario_id"])) {
    header("Location: login.php");
    exit;
}

require_once "config/conexion.php";

$usuario_id = $_SESSION["usuario_id"];

$titulo = trim($_POST["titulo"] ?? "");
$contenido = trim($_POST["contenido"] ?? "");


/*
 * VALIDAR DATOS
 */

if ($titulo === "") {
    die("El título de la nota es obligatorio.");
}

if ($contenido === "") {
    die("El contenido de la nota es obligatorio.");
}


/*
 * GUARDAR NOTA
 */

$sql = "INSERT INTO notas (
            usuario_id,
            titulo,
            contenido
        )
        VALUES (?, ?, ?)";

$stmt = $conexion->prepare($sql);

if (!$stmt) {
    die("Error al preparar la consulta: " . $conexion->error);
}

$stmt->bind_param(
    "iss",
    $usuario_id,
    $titulo,
    $contenido
);


/*
 * REDIRECCIÓN
 */

if ($stmt->execute()) {

    header("Location: notas.php");
    exit;
} else {

    die("Error al guardar la nota: " . $stmt->error);
}
