<?php
include "../config/conexion.php";

// Consulta con JOIN para obtener el nombre del cliente
$sql = "SELECT f.id, f.fecha, f.total, c.nombre AS nombre_cliente 
        FROM factura f
        INNER JOIN clientes c ON f.cliente_id = c.id
        ORDER BY f.fecha DESC";

try {
    $stmt = $pdo->query($sql);
    $facturas = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error al consultar facturas: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Listado de Facturas</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin: 40px; background-color: #f8f8f8; color: #333; }
        .container { max-width: 1000px; margin: 0 auto; background-color: #fff; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1); }
        h1 { color: #2c3e50; border-bottom: 3px solid #3498db; padding-bottom: 10px; margin-bottom: 25px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px 15px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background-color: #3498db; color: #fff; text-transform: uppercase; font-size: 0.9em; }
        .btn-new { display: inline-block; background-color: #2ecc71; color: white; padding: 10px 15px; text-decoration: none; border-radius: 5px; font-weight: bold; margin-bottom: 20px; }
        .btn-view { background-color: #3498db; color: white; padding: 5px 10px; text-decoration: none; border-radius: 3px; font-size: 0.85em; }
    </style>
</head>
<body>
    <div class="container">
        <h1>📋 Listado de Facturas</h1>
        <a href="create.php" class="btn-new">➕ Crear Nueva Factura</a>
        
        <table>
            <thead>
                <tr>
                    <th>Factura #</th>
                    <th>Cliente</th>
                    <th>Fecha</th>
                    <th>Total</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($facturas as $f): ?>
                <tr>
                    <td><?php echo htmlspecialchars($f["id"]); ?></td>
                    <td><?php echo htmlspecialchars($f["nombre_cliente"]); ?></td>
                    <td><?php echo htmlspecialchars($f["fecha"]); ?></td>
                    <td>$<?php echo htmlspecialchars(number_format($f["total"], 2)); ?></td>
                    <td>
                        <a href="show.php?id=<?php echo htmlspecialchars($f["id"]); ?>" class="btn-view">Ver Detalle</a> 
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <center>
        <a href="../index.php" class="back-link">← Volver al Menú Principal</a>
        </center>
    </div>
</body>
</html>