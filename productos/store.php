<?php
// Incluye la conexión a la base de datos (asegúrate de que la ruta sea correcta)
include "../config/conexion.php";

// Detiene el script si no se reciben datos por POST
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: create.php");
    exit;
}

// 1. CAPTURAR DATOS DEL FORMULARIO
$nombre = trim($_POST['nombre'] ?? '');
$precio = (float)($_POST['precio'] ?? 0);
$new_category_name = trim($_POST['new_category'] ?? '');
// Las categorías seleccionadas son un array de IDs (o nulo si no se seleccionó nada)
$categorias_seleccionadas = $_POST['categorias'] ?? []; 

// Variables obligatorias (puedes agregar más validaciones)
if (empty($nombre) || $precio <= 0) {
    die("Error: El nombre y el precio son obligatorios y deben ser válidos.");
}

// 2. INICIAR TRANSACCIÓN
// Usamos una transacción para asegurar que si falla la inserción de categorías,
// el producto tampoco se guarde, manteniendo la integridad.
try {
    $pdo->beginTransaction();

    // 3. INSERTAR EL PRODUCTO PRINCIPAL
    // NOTA: Asignamos valores por defecto para 'stock' y 'estado' al crear.
    // Asegúrate de que las columnas 'nombre', 'precio', 'stock', y 'estado' existan en la tabla 'productos'.
    $sql_producto = "INSERT INTO productos (nombre, precio, stock, estado) 
                     VALUES (:nombre, :precio, :stock, :estado)";
    
    $stmt_producto = $pdo->prepare($sql_producto);
    $stmt_producto->execute([
        'nombre' => $nombre,
        'precio' => $precio,
        'stock' => 10,  // Valor por defecto (puedes cambiarlo o añadir un input en el formulario)
        'estado' => 'activo' 
    ]);

    // Obtener el ID del producto recién insertado
    $producto_id = $pdo->lastInsertId();

    // 4. PROCESAR NUEVA CATEGORÍA (si existe)
    if (!empty($new_category_name)) {
        $sql_new_cat = "INSERT INTO categorias (nombre) VALUES (:nombre)";
        $stmt_new_cat = $pdo->prepare($sql_new_cat);
        $stmt_new_cat->execute(['nombre' => $new_category_name]);
        
        // Agregar el ID de la nueva categoría al array de seleccionadas
        $categorias_seleccionadas[] = $pdo->lastInsertId();
    }

    // 5. INSERTAR RELACIONES EN LA TABLA PIVOTE (producto_categoria)
    if (!empty($categorias_seleccionadas)) {
        $sql_pivot = "INSERT INTO producto_categoria (producto_id, categoria_id) 
                      VALUES (:producto_id, :categoria_id)";
        $stmt_pivot = $pdo->prepare($sql_pivot);

        foreach ($categorias_seleccionadas as $cat_id) {
            // Asegurarse de que el ID es un número antes de ejecutar
            $cat_id = (int)$cat_id;
            if ($cat_id > 0) {
                $stmt_pivot->execute([
                    'producto_id' => $producto_id,
                    'categoria_id' => $cat_id
                ]);
            }
        }
    }

    // 6. CONFIRMAR TRANSACCIÓN
    $pdo->commit();

    // Redirigir al listado con un mensaje de éxito
    header("Location: list.php?status=success_created");
    exit;

} catch (PDOException $e) {
    // 7. MANEJAR ERROR
    if ($pdo->inTransaction()) {
        $pdo->rollBack(); // Revertir todos los cambios
    }
    // Puedes redirigir a una página de error o mostrar el mensaje
    die("Error al guardar el producto: " . $e->getMessage());
}
?>