<?php
include "../config/conexion.php";

$id = $_GET['id'] ?? 0;

if ($id > 0) {
    try {
        // 1. Verificar si el producto tiene historial en detalle_factura
        $sql_check = "SELECT COUNT(*) FROM detalle_factura WHERE producto_id = :id";
        $stmt_check = $pdo->prepare($sql_check);
        $stmt_check->execute(['id' => $id]);
        $count = $stmt_check->fetchColumn();

        // Si tiene historial de ventas (count > 0)
        if ($count > 0) {
            
            // 2. Si hay historial: SOLO DESACTIVAR (Eliminación Lógica)
            $sql = "UPDATE productos SET estado = 'inactivo' WHERE id = :id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute(['id' => $id]);
            
            $status = "product_deactivated_with_history";
            
        } else {
            
            // 3. Si NO hay historial: BORRADO PERMANENTE (Eliminación Física)
            $pdo->beginTransaction();
            
            // Eliminar referencias en la tabla pivote de categorías (producto_categoria)
            $sql_cat = "DELETE FROM producto_categoria WHERE producto_id = :id";
            $stmt_cat = $pdo->prepare($sql_cat);
            $stmt_cat->execute(['id' => $id]);
            
            // Eliminar el producto principal de la tabla 'productos'
            $sql_prod = "DELETE FROM productos WHERE id = :id";
            $stmt_prod = $pdo->prepare($sql_prod);
            $stmt_prod->execute(['id' => $id]);

            $pdo->commit();
            $status = "product_deleted_permanently";
        }
        
        // Redirigir al listado
        header("Location: list.php?status=" . $status);
        exit;
        
    } catch (PDOException $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        die("Error al procesar la eliminación: " . $e->getMessage());
    }
} else {
    header("Location: list.php");
    exit;
}
?>