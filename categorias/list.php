<?php
include "../config/conexion.php";

// 1. CAPTURAR EL TÉRMINO DE BÚSQUEDA
$search_term = $_GET['search'] ?? ''; 
$search_term = trim($search_term);

// 2. CONSTRUIR LA CONSULTA SQL
// Utilizamos GROUP_CONCAT para juntar todas las categorías de un producto en una sola celda
$sql = "SELECT 
            p.id, 
            p.nombre AS nombre_producto, 
            p.precio, 
            GROUP_CONCAT(c.nombre SEPARATOR ', ') AS lista_categorias
        FROM productos p
        
        -- JOIN a la tabla intermedia producto_categoria
        INNER JOIN producto_categoria pc ON p.id = pc.producto_id 
        -- JOIN a la tabla de categorías
        INNER JOIN categorias c ON pc.categoria_id = c.id";

// Si hay un término de búsqueda, añadimos la cláusula WHERE
if (!empty($search_term)) {
    // Buscamos productos cuyo nombre contenga el término (case-insensitive)
    $sql .= " WHERE p.nombre LIKE :search_term";
}

// Agrupamos por producto para que GROUP_CONCAT funcione correctamente
$sql .= " GROUP BY p.id, p.nombre, p.precio";

// Ordenamos por el alias que creamos para el producto
$sql .= " ORDER BY nombre_producto ASC"; 

try {
    $stmt = $pdo->prepare($sql);

    // 3. EJECUTAR LA CONSULTA (con parámetros si hay búsqueda)
    if (!empty($search_term)) {
        // Envolvemos el término con % para buscar coincidencias parciales
        $stmt->execute(['search_term' => '%' . $search_term . '%']);
    } else {
        $stmt->execute();
    }
    
    $productos = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    // Si la tabla 'producto_categoria' no existe, aquí dará un error
    die("Error al consultar productos: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reporte de Productos</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin: 0; padding: 40px 0; background-color: #f4f7f6; color: #333; }
        .container { max-width: 1200px; margin: 0 auto; background-color: #ffffff; padding: 40px; border-radius: 12px; box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1); }
        h1 { color: #2c3e50; border-bottom: 3px solid #3498db; padding-bottom: 15px; margin-bottom: 30px; font-size: 2em; }
        
        /* Estilos de la Tabla */
        table { width: 100%; border-collapse: collapse; margin-top: 20px; border: 1px solid #ddd; border-radius: 8px; overflow: hidden; }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background-color: #3498db; color: #fff; text-transform: uppercase; font-size: 0.95em; letter-spacing: 0.05em; }
        tr:nth-child(even) { background-color: #f9f9f9; }
        tr:hover { background-color: #f1f1f1; }
        
        /* Formato de Precio */
        td:nth-child(3) { font-weight: bold; color: #e67e22; }

        /* Estilos del Buscador */
        .search-form { display: flex; margin-bottom: 25px; gap: 10px; }
        .search-form input[type="text"] {
            flex-grow: 1;
            padding: 10px 15px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 1em;
        }
        .search-form button {
            padding: 10px 20px;
            background-color: #3498db;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        .search-form button:hover {
            background-color: #2980b9;
        }
        
        /* Enlace Volver */
        .back-link { display: block; text-align: center; margin-top: 30px; color: #3498db; text-decoration: none; font-weight: 500; }
        .back-link:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔍 Reporte de Productos</h1>
        
        <form method="GET" action="list.php" class="search-form">
            <input 
                type="text" 
                name="search" 
                placeholder="Buscar producto por nombre..." 
                value="<?php echo htmlspecialchars($search_term); ?>"
            >
            <button type="submit">Buscar</button>
            <?php if (!empty($search_term)): ?>
                <a href="list.php" style="padding: 10px 20px; background-color: #95a5a6; color: white; border-radius: 8px; text-decoration: none;">Limpiar</a>
            <?php endif; ?>
        </form>
        
        <table>
            <thead>
                <tr>
                    <th>ID Producto</th>
                    <th>Producto</th>
                    <th>Precio</th>
                    <th>Categorías Asignadas</th> 
                </tr>
            </thead>
            <tbody>
                <?php foreach($productos as $p): ?>
                <tr>
                    <td><?php echo htmlspecialchars($p["id"]); ?></td> 
                    <td><?php echo htmlspecialchars($p["nombre_producto"]); ?></td>
                    <td>$<?php echo htmlspecialchars(number_format($p["precio"], 2)); ?></td>
                    <td><?php echo htmlspecialchars($p["lista_categorias"]); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        
        <?php if (empty($productos)): ?>
            <p style="text-align: center; margin-top: 50px; color: #7f8c8d;">
                <?php echo empty($search_term) ? 'No hay productos registrados.' : 'No se encontraron productos con el nombre "' . htmlspecialchars($search_term) . '".'; ?>
            </p>
        <?php endif; ?>

        <a href="../index.php" class="back-link">← Volver al Menú Principal</a>
    </div>
</body>
</html>