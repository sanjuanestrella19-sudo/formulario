<?php
// Conexión a MySQL
$conexion = new mysqli("localhost", "root", "", "mi_base3");

// Verificar si hay error de conexión
if ($conexion->connect_error) {
    echo " Error de conexión: " . $conexion->connect_error;
    exit();
}

echo " Conexión exitosa a MySQL\n";
echo "Host: localhost\n";
echo "Usuario: root\n";
echo "Base de datos: mi_base3\n";

// Mostrar versión de MySQL
$version = $conexion->server_info;
echo "Versión de MySQL: " . $version . "\n";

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
