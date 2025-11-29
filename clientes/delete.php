<?php
include "../config/conexion.php";

// 1. Validar que el ID venga en la URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: list.php"); 
    exit;
}

$id = $_GET['id'];

// 2. Preparar la sentencia DELETE
$stmt = $pdo->prepare("DELETE FROM clientes WHERE id = :id");

try {
    $stmt->execute(['id' => $id]);
    
    // 3. Éxito: Redirigir al listado
    header("Location: list.php?status=deleted");
    exit;
} catch (PDOException $e) {
    
    // 4. 🚨 Manejo Específico de Restricción de Clave Foránea (Código 23000)
    // El código '23000' indica que no se puede eliminar porque hay registros dependientes (facturas)
    if ($e->getCode() === '23000') {
         die("Error de eliminación: El cliente no se puede eliminar porque tiene registros de facturas asociadas. Elimine las facturas primero.");
    } else {
        // Manejar otros errores de DB
        die("Error general al eliminar el cliente: " . $e->getMessage());
    }
}
?>