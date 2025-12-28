<?php
// Conexión a MySQL sin especificar base de datos
$conexion = new mysqli("localhost", "root", "");

// Verificar si hay error de conexión
if ($conexion->connect_error) {
    echo " Error de conexión: " . $conexion->connect_error;
    exit();
}

echo "Conexión exitosa a MySQL\n";
echo "Versión de MySQL: " . $conexion->server_info . "\n\n";

// Crear base de datos si no existe
$sql = "CREATE DATABASE IF NOT EXISTS mi_base3";
if ($conexion->query($sql) === TRUE) {
    echo " Base de datos 'mi_base3' creada o ya existe\n";
} else {
    echo "Error al crear base de datos: " . $conexion->error . "\n";
}

// Seleccionar la base de datos
if ($conexion->select_db("mi_base3")) {
    echo "Base de datos 'mi_base3' seleccionada\n\n";
    
    // Crear una tabla de ejemplo
    $sql = "CREATE TABLE IF NOT EXISTS usuarios (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nombre VARCHAR(100) NOT NULL,
        email VARCHAR(100) NOT NULL,
        fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    
    if ($conexion->query($sql) === TRUE) {
        echo " Tabla 'usuarios' creada o ya existe\n";
    } else {
        echo "Error al crear tabla: " . $conexion->error . "\n";
    }
} else {
    echo "Error al seleccionar base de datos: " . $conexion->error . "\n";
}

// Listar bases de datos
$result = $conexion->query("SHOW DATABASES;");
echo "\n Bases de datos disponibles:\n";
if ($result) {
    while ($row = $result->fetch_array(MYSQLI_ASSOC)) {
        echo "  - " . $row['Database'] . "\n";
    }
}

$conexion->close();
?>
