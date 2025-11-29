<?php
include "../config/conexion.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. Obtener y validar datos
    $id = (int)($_POST['id'] ?? 0);
    $nombre = trim($_POST['nombre'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $telefono = trim($_POST['telefono'] ?? '');
    
    // Validación mínima
    if ($id <= 0 || empty($nombre)) {
        die("Error: ID de cliente o nombre inválido.");
    }
    
    try {
        // 2. Consulta de actualización
        // Asumo columnas: nombre, email, telefono. Ajusta si es necesario.
        $sql = "UPDATE clientes SET nombre = :nombre, email = :email, telefono = :telefono WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        
        $stmt->execute([
            'nombre' => $nombre,
            'email' => $email,
            'telefono' => $telefono,
            'id' => $id
        ]);

        // 3. Redirigir al listado
        header("Location: list.php?status=client_updated");
        exit;
        
    } catch (PDOException $e) {
        die("Error al actualizar el cliente: " . $e->getMessage());
    }
} else {
    header("Location: list.php");
    exit;
}
?>