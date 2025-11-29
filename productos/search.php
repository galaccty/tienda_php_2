<?php
include "../config/conexion.php";

// Establece el encabezado para que el navegador sepa que es una respuesta JSON
header('Content-Type: application/json');

// 1. CAPTURAR EL TÉRMINO DE BÚSQUEDA
$search_term = $_GET['search'] ?? ''; 
$search_term = trim($search_term);

// Preparamos el término de búsqueda para LIKE
$search_param = '%' . $search_term . '%';

// 2. CONSTRUIR LA CONSULTA SQL
$sql = "SELECT 
            p.id, 
            p.nombre AS nombre_producto, 
            p.precio, 
            p.stock, -- Incluir el stock en el resultado
            GROUP_CONCAT(c.nombre SEPARATOR ', ') AS lista_categorias,
            p.estado 
        FROM productos p
        INNER JOIN producto_categoria pc ON p.id = pc.producto_id 
        INNER JOIN categorias c ON pc.categoria_id = c.id";

// 3. AÑADIR LA CLÁUSULA WHERE (Filtrado por estado y stock)
// Mostramos solo si está activo Y el stock es mayor que cero.
$sql .= " WHERE p.estado = 'activo' AND p.stock > 0"; 

if (!empty($search_term)) {
    // Si hay un término de búsqueda, usamos AND para combinar las condiciones
    $sql .= " AND (p.nombre LIKE :search_param OR c.nombre LIKE :search_param)";
}

// 4. AGRUPAR Y ORDENAR
$sql .= " GROUP BY p.id, p.nombre, p.precio, p.stock, p.estado 
          ORDER BY p.id DESC";

try {
    $stmt = $pdo->prepare($sql);
    
    // Ejecutar la consulta con el parámetro si se está buscando
    if (!empty($search_term)) {
        $stmt->execute(['search_param' => $search_param]);
    } else {
        $stmt->execute();
    }
    
    $productos = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // 5. DEVOLVER LOS DATOS COMO JSON
    echo json_encode($productos);

} catch (PDOException $e) {
    // Devolver un error JSON si falla la consulta
    http_response_code(500);
    echo json_encode(["error" => "Error al consultar la base de datos: " . $e->getMessage()]);
}
?>