<?php
include "../config/conexion.php"; 

// 1. Obtener todos los clientes (para el primer select)
try {
    $stmt_clientes = $pdo->query("SELECT id, nombre FROM clientes ORDER BY nombre ASC");
    $clientes = $stmt_clientes->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error al cargar clientes: " . $e->getMessage());
}

// 2. Obtener todos los productos (para el segundo select)
try {
    $stmt_productos = $pdo->query("SELECT id, nombre, precio FROM productos ORDER BY nombre ASC");
    $productos = $stmt_productos->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error al cargar productos: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Crear Nueva Factura</title>
    <style>
        /* Reutiliza o adapta tus estilos */
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin: 40px; background-color: #f8f8f8; color: #333; }
        .container { max-width: 900px; margin: 0 auto; background-color: #fff; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1); }
        h1 { color: #2c3e50; border-bottom: 3px solid #3498db; padding-bottom: 10px; margin-bottom: 25px; }
        label, input, select, button { display: block; margin-bottom: 10px; }
        .producto-row { display: flex; gap: 10px; align-items: center; margin-bottom: 15px; border: 1px solid #ccc; padding: 10px; border-radius: 5px; }
        .producto-row select, .producto-row input { flex: 1; padding: 8px; }
        .add-btn { background-color: #2ecc71; color: white; border: none; padding: 10px 15px; cursor: pointer; border-radius: 5px; }
        .remove-btn { background-color: #e74c3c; color: white; border: none; padding: 8px; cursor: pointer; border-radius: 5px; }
        .final-btn { background-color: #3498db; color: white; padding: 15px; margin-top: 20px; font-size: 1.1em; }
    </style>
</head>
<body>
    <div class="container">
        <h1>📝 Crear Factura</h1>
        
        <form action="store.php" method="POST">
            
            <h2>Cliente</h2>
            <label for="cliente_id">Seleccionar Cliente:</label>
            <select name="cliente_id" id="cliente_id" required>
                <option value="">-- Seleccione Cliente --</option>
                <?php foreach ($clientes as $c): ?>
                    <option value="<?php echo htmlspecialchars($c['id']); ?>">
                        <?php echo htmlspecialchars($c['nombre']); ?> (<?php echo htmlspecialchars($c['id']); ?>)
                    </option>
                <?php endforeach; ?>
            </select>
            
            <hr>
            
            <h2>Productos</h2>
            
            <div id="productos-container">
                </div>
            
            <button type="button" class="add-btn" id="add-product">➕ Agregar Producto</button>
            
            <hr>
            
            <button type="submit" class="final-btn">Generar Factura</button>
        </form>
    </div>

    <script>
        const productosData = <?php echo json_encode($productos); ?>;
        let productCounter = 0;

        function createProductRow() {
            productCounter++;
            const row = document.createElement('div');
            row.classList.add('producto-row');
            row.id = `row-${productCounter}`;
            
            // SELECT de Productos
            const select = document.createElement('select');
            select.name = `productos[${productCounter}][id]`;
            select.required = true;
            
            const defaultOption = document.createElement('option');
            defaultOption.value = "";
            defaultOption.textContent = "Seleccione un producto";
            select.appendChild(defaultOption);
            
            productosData.forEach(producto => {
                const option = document.createElement('option');
                option.value = producto.id;
                option.textContent = `${producto.nombre} ($${parseFloat(producto.precio).toFixed(2)})`;
                option.dataset.precio = producto.precio; // Guardar el precio en un data-attribute
                select.appendChild(option);
            });
            
            // INPUT de Cantidad
            const quantityInput = document.createElement('input');
            quantityInput.type = 'number';
            quantityInput.name = `productos[${productCounter}][cantidad]`;
            quantityInput.placeholder = 'Cantidad';
            quantityInput.min = '1';
            quantityInput.value = '1';
            quantityInput.required = true;
            
            // Botón de Remover
            const removeBtn = document.createElement('button');
            removeBtn.type = 'button';
            removeBtn.classList.add('remove-btn');
            removeBtn.textContent = 'X';
            removeBtn.onclick = function() {
                row.remove();
            };
            
            row.appendChild(select);
            row.appendChild(quantityInput);
            row.appendChild(removeBtn);
            
            document.getElementById('productos-container').appendChild(row);
        }

        document.getElementById('add-product').addEventListener('click', createProductRow);

        // Generar la primera fila al cargar la página
        createProductRow(); 
    </script>
</body>
</html>