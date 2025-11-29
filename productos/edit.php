<?php
include "../config/conexion.php";

$id = $_GET['id'] ?? 0;
if ($id == 0) {
    header("Location: list.php");
    exit;
}

try {
    // 1. Obtener detalles del producto (nombre y precio)
    $sql_producto = "SELECT id, nombre, precio FROM productos WHERE id = :id";
    $stmt_producto = $pdo->prepare($sql_producto);
    $stmt_producto->execute(['id' => $id]);
    $producto = $stmt_producto->fetch(PDO::FETCH_ASSOC);

    if (!$producto) {
        die("Producto no encontrado.");
    }

    // 2. Obtener TODAS las categorías disponibles
    $stmt_categorias = $pdo->query("SELECT id, nombre FROM categorias ORDER BY nombre ASC");
    $categorias = $stmt_categorias->fetchAll(PDO::FETCH_ASSOC);

    // 3. Obtener las categorías actualmente asignadas al producto
    $sql_seleccionadas = "SELECT categoria_id FROM producto_categoria WHERE producto_id = :id";
    $stmt_seleccionadas = $pdo->prepare($sql_seleccionadas);
    $stmt_seleccionadas->execute(['id' => $id]);
    // Creamos un array simple de IDs: [1, 5, 8]
    $categorias_seleccionadas = $stmt_seleccionadas->fetchAll(PDO::FETCH_COLUMN);

} catch (PDOException $e) {
    die("Error al cargar datos: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Producto</title>
    <style>
        /* Estilos básicos */
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin: 0; padding: 40px 0; background-color: #f4f7f6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; background-color: #ffffff; padding: 40px; border-radius: 12px; box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1); }
        h1 { color: #2c3e50; border-bottom: 3px solid #f39c12; padding-bottom: 15px; margin-bottom: 30px; font-size: 2em; text-align: center; }
        
        label { display: block; margin-bottom: 8px; font-weight: bold; color: #333; }
        input[type="text"], input[type="number"], select {
            width: 100%;
            padding: 12px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 6px;
            box-sizing: border-box;
            font-size: 1em;
        }
        /* Estilo para el selector múltiple */
        select[multiple] { 
            min-height: 150px; 
            padding: 10px;
            height: auto; 
        }
        
        .btn-submit {
            background-color: #f39c12; 
            color: white; 
            padding: 12px 20px; 
            border: none; 
            border-radius: 8px; 
            font-weight: bold; 
            cursor: pointer; 
            width: 100%; 
            transition: background-color 0.3s;
        }
        .btn-submit:hover { background-color: #e67e22; }

        .back-link { display: block; text-align: center; margin-top: 20px; color: #3498db; text-decoration: none; font-weight: 500; }
        .back-link:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="container">
        <h1>✏️ Editar Producto #<?php echo htmlspecialchars($producto['id']); ?></h1>
        
        <form action="update.php" method="POST">
            <input type="hidden" name="id" value="<?php echo htmlspecialchars($producto['id']); ?>">
            
            <label for="nombre">Nombre del Producto:</label>
            <input type="text" id="nombre" name="nombre" value="<?php echo htmlspecialchars($producto['nombre']); ?>" required>
            
            <label for="precio">Precio:</label>
            <input type="number" id="precio" name="precio" step="0.01" value="<?php echo htmlspecialchars($producto['precio']); ?>" required>
            
            <label for="categorias">Categorías (Seleccione una o más):</label>
            <select id="categorias" name="categorias[]" multiple required>
                <?php foreach ($categorias as $c): ?>
                    <?php 
                        // Marca la opción como 'selected' si su ID está en el array de IDs seleccionados
                        $selected = in_array($c["id"], $categorias_seleccionadas) ? 'selected' : '';
                    ?>
                    <option value="<?php echo htmlspecialchars($c["id"]); ?>" <?php echo $selected; ?>>
                        <?php echo htmlspecialchars($c["nombre"]); ?>
                    </option>
                <?php endforeach; ?>
            </select>
            
            <button type="submit" class="btn-submit">Guardar Cambios</button>
        </form>

        <a href="list.php" class="back-link">← Volver al Listado</a>
    </div>
</body>
</html>