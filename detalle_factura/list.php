<?php
include "../config/conexion.php";
$stmt = $pdo->query("SELECT * FROM productos");
$productos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listado de Productos</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 40px;
            background-color: #f8f8f8;
            color: #333;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            background-color: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        h1 {
            color: #2c3e50;
            border-bottom: 3px solid #3498db;
            padding-bottom: 10px;
            margin-bottom: 25px;
        }
        
        /* Estilos de la Tabla */
        table {
            width: 100%;
            border-collapse: collapse; /* Elimina los bordes dobles de las celdas */
            margin-top: 20px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.05);
        }
        th, td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #3498db; /* Azul para el encabezado */
            color: #fff;
            text-transform: uppercase;
            font-size: 0.9em;
        }
        tr:nth-child(even) {
            background-color: #f2f2f2; /* Color para filas pares */
        }
        tr:hover {
            background-color: #e9e9e9; /* Resaltar fila al pasar el mouse */
        }
        
        /* Estilos de los Enlaces/Botones de Acción */
        .btn-new {
            display: inline-block;
            background-color: #2ecc71; /* Verde para 'Nuevo' */
            color: white;
            padding: 10px 15px;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            margin-bottom: 20px;
            transition: background-color 0.3s;
        }
        .btn-new:hover {
            background-color: #27ae60;
        }
        
        .btn-edit, .btn-delete {
            padding: 5px 10px;
            text-decoration: none;
            border-radius: 3px;
            font-size: 0.85em;
            margin-right: 5px;
            transition: opacity 0.3s;
        }
        .btn-edit {
            background-color: #f39c12; /* Naranja para 'Editar' */
            color: white;
        }
        .btn-delete {
            background-color: #e74c3c; /* Rojo para 'Eliminar' */
            color: white;
        }
        .btn-edit:hover, .btn-delete:hover {
            opacity: 0.8;
        }

    </style>
</head>
<body>
    <div class="container">
        <h1>📦 Listado de Productos</h1>
        
        <a href="create.php" class="btn-new">➕ Agregar Nuevo Producto</a>
        
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Precio</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($productos as $p): ?>
                <tr>
                    <td><?php echo htmlspecialchars($p["id"]); ?></td> 
                    <td><?php echo htmlspecialchars($p["nombre"]); ?></td>
                    <td><?php echo htmlspecialchars($p["precio"]); ?></td>
                    <td>
                        <a href="edit.php?id=<?php echo htmlspecialchars($p["id"]); ?>" class="btn-edit">Editar</a>
                        <a href="delete.php?id=<?php echo htmlspecialchars($p["id"]); ?>" class="btn-delete" onclick="return confirm('¿Está seguro de eliminar este producto?');">Eliminar</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        
        <?php if (empty($productos)): ?>
            <p style="text-align: center; margin-top: 50px; color: #7f8c8d;">No hay productos registrados.</p>
        <?php endif; ?>

    </div>
</body>
</html>