<?php
include "../config/conexion.php";

// 1. Obtener todas las categorías existentes
try {
    $stmt = $pdo->query("SELECT id, nombre FROM categorias ORDER BY nombre ASC");
    $categorias = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error al cargar categorías: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear Nuevo Producto</title>
    <style>
        /* Estilos básicos */
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin: 0; padding: 40px 0; background-color: #f4f7f6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; background-color: #ffffff; padding: 40px; border-radius: 12px; box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1); }
        h1 { color: #2c3e50; border-bottom: 3px solid #3498db; padding-bottom: 15px; margin-bottom: 30px; font-size: 2em; text-align: center; }
        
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
        select[multiple] { 
            min-height: 150px; 
            padding: 10px;
            height: auto; 
        }

        /* Contenedor de "Crear Nueva Categoría" */
        .new-category-container {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }
        .new-category-container input {
            margin-bottom: 0; /* Remover margen inferior de este input */
        }
        .btn-create-category {
            background-color: #f39c12;
            color: white;
            padding: 12px 15px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            white-space: nowrap; /* Evita que el texto se rompa */
        }
        .btn-create-category:hover { background-color: #e67e22; }
        
        .btn-submit {
            background-color: #2ecc71; 
            color: white; 
            padding: 12px 20px; 
            border: none; 
            border-radius: 8px; 
            font-weight: bold; 
            cursor: pointer; 
            width: 100%; 
            transition: background-color 0.3s;
        }
        .btn-submit:hover { background-color: #27ae60; }

        .back-link { display: block; text-align: center; margin-top: 20px; color: #3498db; text-decoration: none; font-weight: 500; }
        .back-link:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="container">
        <h1>➕ Crear Nuevo Producto</h1>
        
        <form action="store.php" method="POST">
            
            <label for="nombre">Nombre del Producto:</label>
            <input type="text" id="nombre" name="nombre" required>
            
            <label for="precio">Precio:</label>
            <input type="number" id="precio" name="precio" step="0.01" required>

            <label for="new_category">Crear Nueva Categoría (Opcional):</label>
            <div class="new-category-container">
                <input type="text" id="new_category" name="new_category" placeholder="Ej: Gaming Extremo">
                </div>
            <label for="categorias">Categorías Existentes (Seleccione una o más):</label>
            <select id="categorias" name="categorias[]" multiple>
                <?php foreach ($categorias as $c): ?>
                    <option value="<?php echo htmlspecialchars($c["id"]); ?>">
                        <?php echo htmlspecialchars($c["nombre"]); ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <small style="display: block; margin-top: -15px; margin-bottom: 25px;">Mantenga presionada la tecla Ctrl/Cmd para seleccionar múltiples.</small>
            
            <button type="submit" class="btn-submit">Guardar Producto</button>
        </form>

        <a href="list.php" class="back-link">← Volver al Listado</a>
    </div>
</body>
</html>