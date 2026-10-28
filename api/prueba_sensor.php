<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Prueba de sensor</title>
</head>
<body>
<h2>Prueba del sensor Shelv</h2>
<form action="recibir_peso.php" method="POST">

    <input
        type="hidden"
        name="identificador"
        value="SHELV_SENSOR_01"
    >

    <label>Peso en gramos:</label>

    <input
        type="number"
        name="peso"
        value="750"
        step="0.01"
        required
    >

    <button type="submit">Enviar peso</button>

</form>
</body>
</html>