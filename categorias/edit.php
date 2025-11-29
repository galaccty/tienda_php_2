<?php
// Lógica PHP para obtener el producto

include "../config/conexion.php";

// Validación (Buena Práctica): Asegúrate de que el ID exista
if (!isset($_GET['id']) || empty($_GET['id'])) {
    // Redirigir si no hay ID
    header("Location: list.php"); 
    exit;
}

$id = $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM productos WHERE id = :id");
$stmt->execute(['id' => $id]);
$p = $stmt->fetch();

// Si el producto no existe, redirigir o mostrar error
if (!$p) {
    die("Error: Producto no encontrado.");
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Producto: <?php echo htmlspecialchars($p["nombre"]); ?></title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 40px;
            background-color: #f6f8fa; /* Fondo más claro */
            color: #333;
            text-align: center;
        }
        .form-container {
            max-width: 450px;
            margin: 0 auto;
            background-color: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15); /* Sombra más pronunciada */
            text-align: left;
            border-top: 5px solid #f39c12; /* Borde de color de edición */
        }
        h1 {
            color: #34495e;
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 10px;
            font-size: 1.8em;
        }

        /* Estilos para los campos de entrada */
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #555;
            font-size: 0.9em;
        }
        input[type="text"], 
        input[type="number"] {
            width: 100%;
            padding: 12px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 6px;
            box-sizing: border-box; 
            font-size: 16px;
            background-color: #f9f9f9; /* Fondo ligero para inputs */
            transition: border-color 0.3s;
        }
        input[type="text"]:focus, 
        input[type="number"]:focus {
            border-color: #f39c12; /* Color de enfoque de edición */
            outline: none;
            box-shadow: 0 0 5px rgba(243, 156, 18, 0.5);
        }

        /* Estilos para el botón de Actualizar */
        button {
            width: 100%;
            background-color: #f39c12; /* Naranja para acción de actualizar */
            color: white;
            padding: 14px 20px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 18px;
            font-weight: bold;
            transition: background-color 0.3s ease;
            text-transform: uppercase;
        }
        button:hover {
            background-color: #d35400;
        }
        
        .back-link {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #3498db;
            text-decoration: none;
        }
        .back-link:hover {
            text-decoration: underline;
        }

    </style>
</head>
<body>
    <div class="form-container">
        <h1>✏️ Editando Producto #<?php echo htmlspecialchars($p["id"]); ?></h1>
        
        <form action="update.php" method="POST">
            
            <input type="hidden" name="id" value="<?php echo htmlspecialchars($p["id"]); ?>">
            
            <label for="nombre">Nombre del Producto</label>
            <input type="text" name="nombre" id="nombre" value="<?php echo htmlspecialchars($p["nombre"]); ?>" required>

            <label for="precio">Precio</label>
            <input type="number" name="precio" id="precio" value="<?php echo htmlspecialchars($p["precio"]); ?>" step="0.01" required>
            
            <button type="submit">Actualizar Producto</button>
        </form>
        
        <a href="list.php" class="back-link">← Volver al Listado sin Guardar</a>
    </div>
</body>
</html>