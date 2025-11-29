<?php
include "../config/conexion.php";

// Inicialización mínima, los datos se cargan vía AJAX
$productos = [];
$search_term = ''; 
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listado de Productos</title>
    <style>
        /* ---------------------------------------------------- */
        /* ESTILOS GENERALES Y LAYOUT */
        /* ---------------------------------------------------- */
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            margin: 0; 
            padding: 40px 0; 
            background-color: #f4f7f6; 
            color: #333; 
        }
        .container { 
            max-width: 1200px; 
            margin: 0 auto; 
            background-color: #ffffff; 
            padding: 40px; 
            border-radius: 12px; 
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1); 
        }
        h1 { 
            color: #2c3e50; 
            border-bottom: 3px solid #3498db; 
            padding-bottom: 15px; 
            margin-bottom: 30px; 
            font-size: 2em;
        }

        /* ---------------------------------------------------- */
        /* BOTÓN AGREGAR Y BUSCADOR */
        /* ---------------------------------------------------- */
        .header-controls {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }
        .btn-new { 
            background-color: #2ecc71; 
            color: white; 
            padding: 12px 20px; 
            text-decoration: none; 
            border-radius: 8px; 
            font-weight: bold; 
            transition: background-color 0.3s;
            box-shadow: 0 4px 6px rgba(46, 204, 113, 0.3);
            white-space: nowrap;
        }
        .btn-new:hover { 
            background-color: #27ae60; 
            transform: translateY(-1px);
        }
        .search-form { 
            display: flex; 
            gap: 10px; 
            flex-grow: 1; 
            max-width: 400px;
        }
        .search-form input[type="text"] {
            flex-grow: 1;
            padding: 10px 15px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 1em;
        }

        /* ---------------------------------------------------- */
        /* TABLA Y ESTILOS DE FILAS */
        /* ---------------------------------------------------- */
        table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-top: 20px; 
            border: 1px solid #ddd;
            border-radius: 8px;
            overflow: hidden;
        }
        th, td { 
            padding: 15px; 
            text-align: left; 
        }
        th { 
            background-color: #3498db; 
            color: #fff; 
            text-transform: uppercase; 
            font-size: 0.95em; 
            letter-spacing: 0.05em;
        }
        tr:nth-child(even) { 
            background-color: #f9f9f9; 
        }
        tr:hover {
            background-color: #f1f1f1;
        }
        
        /* Formato de Precio */
        td:nth-child(3) { 
            font-weight: bold; 
            color: #e67e22; 
        }

        /* Columna Stock (nueva) */
        td:nth-child(4) { 
            text-align: center;
            font-weight: 600;
        }

        /* BOTONES DE ACCIONES */
        .btn-edit, .btn-delete { 
            padding: 8px 12px; 
            text-decoration: none; 
            border-radius: 5px; 
            font-size: 0.9em; 
            margin-right: 8px; 
            transition: opacity 0.2s;
        }
        .btn-edit { 
            background-color: #f39c12; 
            color: white; 
        }
        .btn-delete { 
            background-color: #e74c3c; 
            color: white; 
        }
        .btn-edit:hover, .btn-delete:hover {
            opacity: 0.8;
        }
        .back-link { 
            display: block; 
            text-align: center; 
            margin-top: 30px; 
            color: #3498db; 
            text-decoration: none;
            font-weight: 500;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>📦 Listado de Productos</h1>
        
        <div class="header-controls">
            <a href="create.php" class="btn-new">➕ Agregar Nuevo Producto</a>
            
            <form method="GET" action="list.php" class="search-form" id="search-form">
                <input 
                    type="text" 
                    name="search" 
                    id="search-input" 
                    placeholder="Buscar producto o categoría..." 
                    value="<?php echo htmlspecialchars($search_term); ?>"
                >
            </form>
        </div>
        
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Precio</th>
                    <th>Stock</th> <th>Categorías</th> 
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody id="products-table-body">
                </tbody>
        </table>
        
        <p id="no-results" style="text-align: center; margin-top: 50px; color: #7f8c8d; display: none;">
            No se encontraron productos activos con stock.
        </p>

        <a href="../index.php" class="back-link">← Volver al Menú Principal</a>
    </div>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('search-input');
            const tableBody = document.getElementById('products-table-body');
            const noResultsMessage = document.getElementById('no-results');
            let typingTimer;
            const doneTypingInterval = 300; 

            // Función principal que realiza la búsqueda AJAX
            function performSearch() {
                const searchTerm = searchInput.value;
                
                // Llama al script search.php
                fetch('search.php?search=' + encodeURIComponent(searchTerm))
                    .then(response => response.json()) 
                    .then(data => {
                        if (data.error) {
                             console.error('Error del servidor:', data.error);
                             tableBody.innerHTML = '<tr><td colspan="6" style="text-align:center; color: red;">Error al cargar datos: ' + data.error + '</td></tr>';
                             return;
                        }
                        renderResults(data);
                    })
                    .catch(error => {
                        console.error('Error al realizar la búsqueda:', error);
                        tableBody.innerHTML = '<tr><td colspan="6" style="text-align:center; color: red;">Error al cargar datos.</td></tr>';
                    });
            }

            // Función que dibuja los resultados en la tabla
            function renderResults(products) {
                tableBody.innerHTML = ''; // Limpiar resultados anteriores
                
                if (products.length === 0) {
                    noResultsMessage.style.display = 'block';
                    return;
                }
                
                noResultsMessage.style.display = 'none';

                products.forEach(p => {
                    const row = document.createElement('tr');
                    
                    // Nota: Se ha añadido una columna <td> para el Stock
                    row.innerHTML = `
                        <td>${p.id}</td>
                        <td>${p.nombre_producto}</td>
                        <td>$${parseFloat(p.precio).toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",")}</td>
                        <td>${p.stock}</td> 
                        <td>${p.lista_categorias}</td>
                        <td>
                            <a href="edit.php?id=${p.id}" class="btn-edit">Editar</a>
                            <a href="delete.php?id=${p.id}" class="btn-delete" 
                                onclick="return confirm('¿Está seguro? Este producto tiene ${p.stock} unidades en stock. Si tiene historial de ventas, se DESACTIVARÁ. Si NO tiene historial, se BORRARÁ PERMANENTEMENTE.');">
                                Eliminar
                            </a>
                        </td>
                    `;
                    tableBody.appendChild(row);
                });
            }

            // Evento que se dispara al escribir
            searchInput.addEventListener('keyup', () => {
                clearTimeout(typingTimer);
                typingTimer = setTimeout(performSearch, doneTypingInterval);
            });

            // Evitar que el formulario se envíe con la tecla Enter
            searchInput.closest('form').addEventListener('submit', (e) => {
                e.preventDefault();
            });

            // Cargar los productos al inicio
            performSearch(); 
        });
    </script>
</body>
</html>