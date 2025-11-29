<?php
// Incluye la conexión a la base de datos
include "../config/conexion.php"; 

// Lógica para mostrar mensajes de error si el email ya existe (viene de store.php)
$error = $_GET['error'] ?? null;
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Agregar Nuevo Cliente</title>
    <style>
        /* ... Tu CSS ... */
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin: 40px; background-color: #eef1f6; color: #333; text-align: center; }
        .form-container { max-width: 450px; margin: 0 auto; background-color: #fff; padding: 30px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1); text-align: left; }
        h1 { color: #34495e; text-align: center; margin-bottom: 30px; border-bottom: 2px solid #3498db; padding-bottom: 10px; }
        input[type="text"], input[type="email"], textarea { width: 100%; padding: 12px; margin-bottom: 20px; border: 1px solid #ccc; border-radius: 6px; box-sizing: border-box; font-size: 16px; }
        button { width: 100%; background-color: #3498db; color: white; padding: 14px 20px; border: none; border-radius: 6px; cursor: pointer; font-size: 18px; font-weight: bold; }
        button:hover { background-color: #2980b9; }
        .back-link { display: block; text-align: center; margin-top: 20px; color: #3498db; text-decoration: none; }
        .error-message { color: red; font-weight: bold; text-align: center; margin-bottom: 15px; }
    </style>
</head>
<body>
    <div class="form-container">
        <h1>👤 Agregar Nuevo Cliente</h1>
        
        <?php if ($error === 'email_exists'): ?>
            <p class="error-message">
                🚨 Error: El correo electrónico ingresado ya está registrado.
            </p>
        <?php endif; ?>
        
        <form action="store.php" method="POST">
            
            <label for="nombre">Nombre</label>
            <input type="text" name="nombre" id="nombre" placeholder="Nombre completo" required>

            <label for="email">Email</label>
            <input type="email" name="email" id="email" placeholder="ejemplo@correo.com" required>

            <label for="telefono">Teléfono</label>
            <input type="text" name="telefono" id="telefono" placeholder="555-1234567">
            
            <label for="direccion">Dirección</label>
            <textarea name="direccion" id="direccion" placeholder="Dirección completa"></textarea>
            
            <button type="submit">Guardar Cliente</button>
        </form>
        
        <a href="list.php" class="back-link">← Volver al Listado</a>
    </div>
</body>
</html>