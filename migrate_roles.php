<?php
// Ejecutar ESTE script una sola vez (hacer backup antes)
include('conexion.php');

// Añadir valores cliente y vendedor al ENUM 'rol'
$sql = "ALTER TABLE usuarios MODIFY rol ENUM('admin','empleado','vendedor','cliente') DEFAULT 'empleado'";
if ($conexion->query($sql) === TRUE) {
    echo "ENUM rol actualizado.\n";
} else {
    echo "Error actualizando ENUM: " . $conexion->error . "\n";
}

// Actualizar filas con rol NULL o vacío
$conexion->query("UPDATE usuarios SET rol='empleado' WHERE rol IS NULL OR rol=''");

echo "Migración finalizada.\n";
?>