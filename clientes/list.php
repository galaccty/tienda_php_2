<?php
include "../config/conexion.php";

try {
    // Consulta para obtener todos los clientes
    $stmt = $pdo->query("SELECT id, nombre, email, telefono, direccion FROM clientes ORDER BY nombre ASC");
    $clientes = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error al consultar clientes: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listado de Clientes</title>
    <style>
        /* Puedes usar y adaptar los estilos que ya tienes en productos/list.php */
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin: 40px; background-color: #f8f8f8; color: #333; }
        .container { max-width: 1000px; margin: 0 auto; background-color: #fff; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1); }
        h1 { color: #2c3e50; border-bottom: 3px solid #3498db; padding-bottom: 10px; margin-bottom: 25px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px 15px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background-color: #3498db; color: #fff; text-transform: uppercase; font-size: 0.9em; }
        tr:nth-child(even) { background-color: #f2f2f2; }
        .btn-new { display: inline-block; background-color: #2ecc71; color: white; padding: 10px 15px; text-decoration: none; border-radius: 5px; font-weight: bold; margin-bottom: 20px; }
        .btn-edit, .btn-delete { padding: 5px 10px; text-decoration: none; border-radius: 3px; font-size: 0.85em; margin-right: 5px; }
        .btn-edit { background-color: #f39c12; color: white; }
        .btn-delete { background-color: #e74c3c; color: white; }
    </style>
</head>
<body>
    <div class="container">
        <h1>👤 Listado de Clientes</h1>
        
        <a href="create.php" class="btn-new">➕ Agregar Nuevo Cliente</a>
        
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Email</th>
                    <th>Teléfono</th>
                    <th>Dirección</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($clientes as $c): ?>
                <tr>
                    <td><?php echo htmlspecialchars($c["id"]); ?></td> 
                    <td><?php echo htmlspecialchars($c["nombre"]); ?></td>
                    <td><?php echo htmlspecialchars($c["email"]); ?></td>
                    <td><?php echo htmlspecialchars($c["telefono"]); ?></td>
                    <td><?php echo htmlspecialchars($c["direccion"]); ?></td>
                    <td>
                        <a href="edit.php?id=<?php echo htmlspecialchars($c["id"]); ?>" class="btn-edit">Editar</a>
                        <a href="delete.php?id=<?php echo htmlspecialchars($c["id"]); ?>" class="btn-delete" onclick="return confirm('¿Está seguro de eliminar este cliente?');">Eliminar</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        
        <?php if (empty($clientes)): ?>
            <p style="text-align: center; margin-top: 50px; color: #7f8c8d;">No hay clientes registrados.</p>
        <?php endif; ?>

        <a href="../index.php" style="display: block; text-align: center; margin-top: 20px;">← Volver al Menú Principal</a>
    </div>
</body>
</html>