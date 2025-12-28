<?php
// Conexión a la BD
$conexion = new mysqli("localhost", "root", "", "mi_base3");

// Verificar conexión
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

// Sanitizar entradas
$nombre = htmlspecialchars(trim($_POST['nombre']));
$email = htmlspecialchars(trim($_POST['email']));
$password = htmlspecialchars(trim($_POST['password']));

$errores = [];

// Validaciones
if (empty($nombre)) {
    $errores[] = "El nombre no puede estar vacío.";
}
if (empty($email)) {
    $errores[] = "El email no puede estar vacío.";
}
if (empty($password)) {
    $errores[] = "La contraseña no puede estar vacía.";
}
if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errores[] = "El formato del email no es válido.";
}

if (count($errores) > 0) {
    echo "<h3>Errores encontrados:</h3>";
    foreach ($errores as $error) {
        echo "<p style='color:red;'>$error</p>";
    }
} else {
    // Encriptar contraseña
    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

    // Insertar en la BD
    $sql = "INSERT INTO usuarios (nombre, email, password) VALUES ('$nombre', '$email', '$passwordHash')";

    if ($conexion->query($sql) === TRUE) {
        echo "<h3 style='color:green;'>Registro insertado correctamente</h3>";
        echo "<p>Nombre: $nombre</p>";
        echo "<p>Email: $email</p>";
    } else {
        echo "Error al insertar: " . $conexion->error . "</p>";
}

    }

$conexion->close();
?>