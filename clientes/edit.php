<?php
include "../config/conexion.php";

$id = $_GET['id'] ?? 0;
if ($id == 0) {
    header("Location: list.php");
    exit;
}

try {
    // Consulta para obtener los detalles del cliente
    // Asumo columnas: id, nombre, email, telefono. Ajusta si es necesario.
    $sql = "SELECT id, nombre, email, telefono FROM clientes WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['id' => $id]);
    $cliente = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$cliente) {
        die("Cliente no encontrado.");
    }

} catch (PDOException $e) {
    die("Error al cargar datos del cliente: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Cliente</title>
    <style>
        /* Estilos básicos */
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin: 0; padding: 40px 0; background-color: #f4f7f6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; background-color: #ffffff; padding: 40px; border-radius: 12px; box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1); }
        h1 { color: #2c3e50; border-bottom: 3px solid #f39c12; padding-bottom: 15px; margin-bottom: 30px; font-size: 2em; text-align: center; }
        
        label { display: block; margin-bottom: 8px; font-weight: bold; color: #333; }
        input[type="text"], input[type="email"], input[type="tel"] {
            width: 100%;
            padding: 12px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 6px;
            box-sizing: border-box;
            font-size: 1em;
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
        <h1>✏️ Editar Cliente #<?php echo htmlspecialchars($cliente['id']); ?></h1>
        
        <form action="update.php" method="POST">
            <input type="hidden" name="id" value="<?php echo htmlspecialchars($cliente['id']); ?>">
            
            <label for="nombre">Nombre:</label>
            <input type="text" id="nombre" name="nombre" value="<?php echo htmlspecialchars($cliente['nombre']); ?>" required>
            
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($cliente['email']); ?>">
            
            <label for="telefono">Teléfono:</label>
            <input type="tel" id="telefono" name="telefono" value="<?php echo htmlspecialchars($cliente['telefono']); ?>">
            
            <button type="submit" class="btn-submit">Guardar Cambios</button>
        </form>

        <a href="list.php" class="back-link">← Volver al Listado</a>
    </div>
</body>
</html>