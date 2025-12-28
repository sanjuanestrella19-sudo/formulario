<?php
$conexion = new mysqli("localhost", "root", "", "mi_base3");

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

$sql = "SELECT id, nombre, email FROM usuarios";
$resultado = $conexion->query($sql);

if ($resultado->num_rows > 0) {
    echo "<h2>Lista de usuarios</h2>";
    echo "<table border='1'>
            <tr><th>ID</th><th>Nombre</th><th>Email</th></tr>";
    while($fila = $resultado->fetch_assoc()) {
        echo "<tr><td>".$fila["id"]."</td><td>".$fila["nombre"]."</td><td>".$fila["email"]."</td></tr>";
    }
    echo "</table>";
} else {
    echo "No hay registros.";
}

$conexion->close();
?>