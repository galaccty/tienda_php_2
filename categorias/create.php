<?php
include "../config/conexion.php";
?>
<form action="store.php" method="POST">
    <!DOCTYPE html>
    <html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Crear Nuevo Producto</title>
        <style>
            body {
                font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                margin: 0;
                padding: 40px;
                background-color: #eef1f6;
                color: #333;
                text-align: center;
            }
            .form-container {
                max-width: 450px;
                margin: 0 auto;
                background-color: #fff;
                padding: 30px;
                border-radius: 10px;
                box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
                text-align: left;
            }
            h1 {
                color: #34495e;
                text-align: center;
                margin-bottom: 30px;
                border-bottom: 2px solid #3498db;
                padding-bottom: 10px;
            }

            /* Estilos para los campos de entrada */
            input[type="text"], 
            input[type="number"] {
                width: 100%;
                padding: 12px;
                margin-bottom: 20px;
                border: 1px solid #ccc;
                border-radius: 6px;
                box-sizing: border-box; /* Asegura que el padding no cambie el ancho total */
                font-size: 16px;
                transition: border-color 0.3s;
            }
            input[type="text"]:focus, 
            input[type="number"]:focus {
                border-color: #3498db;
                outline: none;
                box-shadow: 0 0 5px rgba(52, 152, 219, 0.5);
            }

            /* Estilos para el botón de Guardar */
            button {
                width: 100%;
                background-color: #2ecc71; /* Verde para acción de guardar */
                color: white;
                padding: 14px 20px;
                border: none;
                border-radius: 6px;
                cursor: pointer;
                font-size: 18px;
                font-weight: bold;
                transition: background-color 0.3s ease;
            }
            button:hover {
                background-color: #27ae60;
            }
            
            /* Enlace para volver */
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
            <h1>✍️ Crear Nuevo Producto</h1>
            
            <form action="store.php" method="POST">
                
                <label for="nombre">Nombre del Producto</label>
                <input type="text" name="nombre" id="nombre" placeholder="Ej: Teclado Mecánico" required>

                <label for="precio">Precio</label>
                <input type="number" name="precio" id="precio" placeholder="Ej: 150000" min="0" step="0.01" required>
                
                <button type="submit">Guardar Producto</button>
            </form>
            
            <a href="list.php" class="back-link">← Volver al Listado</a>
        </div>
    </body>
    </html>
</form>