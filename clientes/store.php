<?php
include "../config/conexion.php"; 

// 1. Validar y capturar todos los campos de la tabla 'clientes'
if (!isset($_POST['nombre'], $_POST['email'], $_POST['telefono'], $_POST['direccion'])) {
    header("Location: create.php");
    exit;
}

$nombre = $_POST['nombre'];
$email = $_POST['email'];
$telefono = $_POST['telefono'];
$direccion = $_POST['direccion'];

// 2. Consulta SQL de inserción
$sql = "INSERT INTO clientes (nombre, email, telefono, direccion) 
        VALUES (:n, :e, :t, :d)";
            
$stmt = $pdo->prepare($sql);

try {
    // 3. Ejecutar la consulta
    $stmt->execute([
        'n' => $nombre,
        'e' => $email,
        't' => $telefono,
        'd' => $direccion 
    ]);
    
    // 4. Éxito
    header("Location: list.php?status=client_created");
    exit;
    
} catch (PDOException $e) {
    // 5. 🚨 MANEJO DE ERROR UNIQUE (Código 23000 o similar)
    
    // El código 23000 (SQLSTATE) es el código genérico para "Integrity Constraint Violation".
    // Es muy probable que este error sea causado por el campo UNIQUE (email).
    if ($e->getCode() === '23000') { 
        // Redirigir de vuelta al formulario con un mensaje de error
        header("Location: create.php?error=email_exists");
        exit;
    } else {
        // Mostrar otros errores de DB
        die("Error al guardar el cliente: " . $e->getMessage());
    }
}
?>