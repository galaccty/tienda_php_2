<?php
include "../config/conexion.php"; 

if (!isset($_POST['cliente_id']) || !isset($_POST['productos']) || count($_POST['productos']) == 0) {
    header("Location: create.php?error=data_missing");
    exit;
}

$cliente_id = $_POST['cliente_id'];
$productos_detalle = $_POST['productos'];
$total_factura = 0;

try {
    // 🚨 1. INICIAR TRANSACCIÓN: Asegura que todo se guarde o nada se guarde.
    $pdo->beginTransaction();

    // 2. INSERTAR LA CABECERA (factura) con total inicial 0
    $stmt_factura = $pdo->prepare("INSERT INTO factura (cliente_id, total) VALUES (:c_id, 0)");
    $stmt_factura->execute(['c_id' => $cliente_id]);
    
    // 🚨 Obtener el ID de la factura recién creada
    $factura_id = $pdo->lastInsertId();

    // 3. INSERTAR LOS DETALLES (detalle_factura) y calcular el total
    
    // Preparar la consulta para los detalles (la misma para cada producto)
    $stmt_detalle = $pdo->prepare("
        INSERT INTO detalle_factura (factura_id, producto_id, cantidad, precio, subtotal) 
        VALUES (:f_id, :p_id, :cant, :precio, :subtotal)
    ");
    
    // Preparar la consulta para obtener el precio del producto (seguridad)
    $stmt_precio = $pdo->prepare("SELECT precio FROM productos WHERE id = :p_id");

    foreach ($productos_detalle as $item) {
        $producto_id = $item['id'];
        $cantidad = (int)$item['cantidad'];

        // Obtener el precio actual del producto desde la BD (no confiar en el cliente)
        $stmt_precio->execute(['p_id' => $producto_id]);
        $producto_info = $stmt_precio->fetch();
        
        if (!$producto_info) {
             // Si el producto no existe, abortar la transacción
            throw new Exception("Producto con ID $producto_id no encontrado.");
        }
        
        $precio = (float)$producto_info['precio'];
        $subtotal = $precio * $cantidad;
        $total_factura += $subtotal;
        
        // Ejecutar el INSERT en detalle_factura
        $stmt_detalle->execute([
            'f_id' => $factura_id,
            'p_id' => $producto_id,
            'cant' => $cantidad,
            'precio' => $precio, // Precio unitario al momento de la venta
            'subtotal' => $subtotal
        ]);
    }

    // 4. ACTUALIZAR EL TOTAL en la cabecera de la factura
    $stmt_update_total = $pdo->prepare("UPDATE factura SET total = :total WHERE id = :f_id");
    $stmt_update_total->execute(['total' => $total_factura, 'f_id' => $factura_id]);

    // 🚨 5. CONFIRMAR TRANSACCIÓN
    $pdo->commit();
    
    // Éxito: Redirigir a la vista de la factura (que crearás después)
    header("Location: list.php?status=factura_creada&id=" . $factura_id);
    exit;

} catch (Exception $e) {
    // 🚨 ROLLBACK: Si algo falla (producto no existe, DB error), deshace todo.
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    // Muestra el error al usuario o redirige con un mensaje de fallo
    die("Error al generar la factura: " . $e->getMessage());
}
?>