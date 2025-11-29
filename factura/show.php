<?php
include "../config/conexion.php";

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: list.php"); 
    exit;
}

$factura_id = $_GET['id'];

try {
    // A. Obtener datos de la cabecera de la factura y el cliente
    $sql_cabecera = "
        SELECT f.id, f.fecha, f.total, c.nombre AS nombre_cliente, c.email, c.direccion 
        FROM factura f
        INNER JOIN clientes c ON f.cliente_id = c.id
        WHERE f.id = :id
    ";
    $stmt_cabecera = $pdo->prepare($sql_cabecera);
    $stmt_cabecera->execute(['id' => $factura_id]);
    $factura = $stmt_cabecera->fetch(PDO::FETCH_ASSOC);

    if (!$factura) {
        die("Error: Factura no encontrada.");
    }

    // B. Obtener los detalles de los productos
    $sql_detalles = "
        SELECT 
            d.cantidad, d.precio, d.subtotal, 
            p.nombre AS nombre_producto
        FROM detalle_factura d
        INNER JOIN productos p ON d.producto_id = p.id
        WHERE d.factura_id = :id
    ";
    $stmt_detalles = $pdo->prepare($sql_detalles);
    $stmt_detalles->execute(['id' => $factura_id]);
    $detalles = $stmt_detalles->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Error al cargar la factura: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Factura #<?php echo htmlspecialchars($factura['id']); ?></title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin: 40px; background-color: #f4f4f4; }
        .invoice-box { max-width: 800px; margin: auto; padding: 30px; border: 1px solid #eee; box-shadow: 0 0 10px rgba(0, 0, 0, .15); font-size: 16px; line-height: 24px; color: #555; background: #fff; }
        .invoice-box table { width: 100%; line-height: inherit; text-align: left; border-collapse: collapse; }
        .invoice-box table td { padding: 5px; vertical-align: top; }
        .invoice-box table tr.top table td { padding-bottom: 20px; }
        .invoice-box table tr.heading td { background: #eee; border-bottom: 1px solid #ddd; font-weight: bold; }
        .invoice-box table tr.item td { border-bottom: 1px solid #eee; }
        .invoice-box table tr.item.last td { border-bottom: none; }
        .invoice-box table tr.total td:nth-child(2) { border-top: 2px solid #eee; font-weight: bold; }
        .header-section, .client-info { margin-bottom: 20px; }
    </style>
</head>
<body>
    <div class="invoice-box">
        
        <div class="header-section">
            <h1>FACTURA #<?php echo htmlspecialchars($factura['id']); ?></h1>
            <p>Fecha de Emisión: **<?php echo htmlspecialchars($factura['fecha']); ?>**</p>
        </div>

        <hr>

        <div class="client-info">
            <h2>Información del Cliente</h2>
            <p><strong>Cliente:</strong> <?php echo htmlspecialchars($factura['nombre_cliente']); ?></p>
            <p><strong>Email:</strong> <?php echo htmlspecialchars($factura['email']); ?></p>
            <p><strong>Dirección:</strong> <?php echo htmlspecialchars($factura['direccion']); ?></p>
        </div>

        <hr>

        <h2>Detalles de la Compra</h2>
        <table>
            <tr class="heading">
                <td>Producto</td>
                <td style="text-align: right;">Precio Unitario</td>
                <td style="text-align: right;">Cantidad</td>
                <td style="text-align: right;">Subtotal</td>
            </tr>

            <?php foreach ($detalles as $d): ?>
            <tr class="item">
                <td><?php echo htmlspecialchars($d['nombre_producto']); ?></td>
                <td style="text-align: right;">$<?php echo htmlspecialchars(number_format($d['precio'], 2)); ?></td>
                <td style="text-align: right;"><?php echo htmlspecialchars($d['cantidad']); ?></td>
                <td style="text-align: right;">$<?php echo htmlspecialchars(number_format($d['subtotal'], 2)); ?></td>
            </tr>
            <?php endforeach; ?>

            <tr class="total">
                <td></td>
                <td></td>
                <td></td>
                <td style="text-align: right;">
                   Total: **$<?php echo htmlspecialchars(number_format($factura['total'], 2)); ?>**
                </td>
            </tr>
        </table>
        
        <a href="list.php" style="margin-top: 30px; display: block; text-align: center;">← Volver al Listado de Facturas</a>

    </div>
</body>
</html>