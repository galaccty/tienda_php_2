<?php
include "../config/conexion.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. Obtener y validar datos
    $id = (int)($_POST['id'] ?? 0);
    $nombre = trim($_POST['nombre'] ?? '');
    $precio = (float)($_POST['precio'] ?? 0);
    // Las categorías se reciben como un ARRAY
    $categorias_ids = $_POST['categorias'] ?? []; 
    
    if ($id <= 0 || empty($nombre) || $precio <= 0 || empty($categorias_ids) || !is_array($categorias_ids)) {
        die("Error: Datos de entrada inválidos o incompletos.");
    }
    
    try {
        // Iniciar una transacción para asegurar que todas las operaciones se completen
        $pdo->beginTransaction();

        // 2. Actualizar la tabla 'productos' (Nombre y Precio)
        $sql_producto = "UPDATE productos SET nombre = :nombre, precio = :precio WHERE id = :id";
        $stmt_producto = $pdo->prepare($sql_producto);
        $stmt_producto->execute([
            'nombre' => $nombre,
            'precio' => $precio,
            'id' => $id
        ]);
        
        // 3. GESTIONAR LA RELACIÓN MUCHOS A MUCHOS
        
        // a) Eliminar TODAS las categorías anteriores para este producto
        $sql_delete_pivot = "DELETE FROM producto_categoria WHERE producto_id = :id";
        $stmt_delete_pivot = $pdo->prepare($sql_delete_pivot);
        $stmt_delete_pivot->execute(['id' => $id]);

        // b) Insertar las NUEVAS categorías seleccionadas en la tabla pivote
        $sql_insert_pivot = "INSERT INTO producto_categoria (producto_id, categoria_id) VALUES (:producto_id, :categoria_id)";
        $stmt_insert_pivot = $pdo->prepare($sql_insert_pivot);

        foreach ($categorias_ids as $categoria_id) {
            $stmt_insert_pivot->execute([
                'producto_id' => $id,
                'categoria_id' => $categoria_id
            ]);
        }

        // Si todo fue bien, confirmar la transacción
        $pdo->commit();
        
        // Redirigir al listado
        header("Location: list.php?status=product_updated");
        exit;
        
    } catch (PDOException $e) {
        // Si hay algún error, revertir
        $pdo->rollBack();
        die("Error al actualizar el producto: " . $e->getMessage());
    }
} else {
    header("Location: list.php");
    exit;
}
?>