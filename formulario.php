<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Formulario de registro</title>
</head>
<body>
    <h2>Registro de Datos</h2>
    <form action="procesar.php" method="POST">
        <label>Nombre:</label>
        <input type="text" name="nombre"><br><br>

        <label>Email:</label>
        <input type="text" name="email"><br><br>

        <label>Contraseña:</label>
        <input type="password" name="password"><br><br>

        <button type="submit">Enviar Información</button>
    </form>
</body>
</html>