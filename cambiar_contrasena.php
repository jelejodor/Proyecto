<?php

session_start();

if (!isset($_SESSION["usuario_id"])) {
    header("Location: login.php");
    exit;
}

require_once "config/conexion.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: configuracion.php");
    exit;
}

$usuario_id = $_SESSION["usuario_id"];

$contrasena_actual = $_POST["contrasena_actual"] ?? "";
$nueva_contrasena = $_POST["nueva_contrasena"] ?? "";
$confirmar_contrasena = $_POST["confirmar_contrasena"] ?? "";

/* Verificar que los campos estén completos */
if (
    $contrasena_actual === "" ||
    $nueva_contrasena === "" ||
    $confirmar_contrasena === ""
) {
    header("Location: configuracion.php");
    exit;
}

/* Verificar que las nuevas contraseñas coincidan */
if ($nueva_contrasena !== $confirmar_contrasena) {
    header("Location: configuracion.php");
    exit;
}

/* Obtener la contraseña actual de la base de datos */
$sql = "SELECT password FROM usuarios WHERE id = ?";
$stmt = $conexion->prepare($sql);

if (!$stmt) {
    header("Location: configuracion.php");
    exit;
}

$stmt->bind_param("i", $usuario_id);
$stmt->execute();

$resultado = $stmt->get_result();

if ($resultado->num_rows !== 1) {
    $stmt->close();
    header("Location: configuracion.php");
    exit;
}

$usuario = $resultado->fetch_assoc();

$stmt->close();

/* Comprobar la contraseña actual */
if (!password_verify($contrasena_actual, $usuario["password"])) {
    header("Location: configuracion.php");
    exit;
}

/* Crear el nuevo hash */
$nueva_contrasena_hash = password_hash(
    $nueva_contrasena,
    PASSWORD_DEFAULT
);

/* Guardar la nueva contraseña */
$sql = "UPDATE usuarios SET password = ? WHERE id = ?";
$stmt = $conexion->prepare($sql);

if ($stmt) {

    $stmt->bind_param(
        "si",
        $nueva_contrasena_hash,
        $usuario_id
    );

    $stmt->execute();

    $stmt->close();
}

header("Location: configuracion.php");
exit;