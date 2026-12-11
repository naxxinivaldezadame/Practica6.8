<?php
session_start();
require_once 'conexion.php';

if (!isset($_SESSION['id_persona'])) {
    header("Location: login.php");
    exit;
}

$mensaje = "";
$tipo_mensaje = "";

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['registrar_venta'])) {
    $id_medicamento = (int)$_POST['id_medicamento'];
    $cantidad       = (int)$_POST['cantidad'];
    $id_empleado    = $_SESSION['es_empleado'] ? $_SESSION['id_persona'] : 6;
    $id_sucursal    = $_SESSION['id_sucursal'] ?? 1;

    try {
        $pdo->beginTransaction();

        $stmtCheck = $pdo->prepare("
            SELECT m.costo, m.nombre, a.cantidad AS stock
            FROM medicamento m
            JOIN almacena a ON m.id_medicamento = a.id_medicamento
            WHERE m.id_medicamento = :med AND a.id_sucursal = :suc
        ");
        $stmtCheck->execute([':med' => $id_medicamento, ':suc' => $id_sucursal]);
        $producto = $stmtCheck->fetch(PDO::FETCH_ASSOC);

        if (!$producto || $producto['stock'] < $cantidad) {
            throw new Exception("Stock insuficiente en esta sucursal para completar la operación.");
        }

        $stmtVenta = $pdo->prepare("INSERT INTO venta (id_empleado) VALUES (:emp)");
        $stmtVenta->execute([':emp' => $id_empleado]);
        $id_venta = $pdo->lastInsertId();

        $stmtDetalle = $pdo->prepare("
            INSERT INTO detalle_venta (id_venta, no_linea, id_medicamento, cantidad, precio_unitario)
            VALUES (:venta, 1, :med, :cant, :precio)
        ");
        $stmtDetalle->execute([
            ':venta'  => $id_venta,
            ':med'    => $id_medicamento,
            ':cant'   => $cantidad,
            ':precio' => $producto['costo']
        ]);

        $pdo->commit();
        $mensaje = "¡Venta #$id_venta registrada con éxito! Se descontaron $cantidad unidad(es) de {$producto['nombre']} en PostgreSQL.";
        $tipo_mensaje = "exito";

    } catch (Exception $e) {
        $pdo->rollBack();
        $mensaje = "Error: " . $e->getMessage();
        $tipo_mensaje = "error";
    }
}

$sucursal_actual = $_SESSION['id_sucursal'] ?? 1;
$stmtInv = $pdo->prepare("
    SELECT m.id_medicamento, m.nombre, m.marca, m.tipo_venta, m.costo, a.cantidad, s.nombre AS sucursal
    FROM almacena a
    JOIN medicamento m ON a.id_medicamento = m.id_medicamento
    JOIN sucursal s ON a.id_sucursal = s.id_sucursal
    WHERE a.id_sucursal = :suc
    ORDER BY m.id_medicamento
");
$stmtInv->execute([':suc' => $sucursal_actual]);
$inventario = $stmtInv->fetchAll(PDO::FETCH_ASSOC);

$ventas = $pdo->query("
    SELECT v.id_venta, v.fecha, v.total, CONCAT(p.nombre_pila, ' ', p.ap_paterno) AS empleado
    FROM v_venta_total v
    JOIN persona p ON v.id_empleado = p.id_persona
    ORDER BY v.id_venta DESC LIMIT 5
")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Control - Farmacias VitalMed</title>
    <link rel="stylesheet" href="estilos.css">
    <style>
        .panel-grid { display: grid; grid-template-columns: 1fr 2fr; gap: 24px; margin-top: 24px; }
        @media (max-width: 850px) { .panel-grid { grid-template-columns: 1fr; } }
        .card-panel { background: #fff; padding: 24px; border-radius: 12px; box-shadow: 0 4px 15px rgba(15,23,42,0.05); border: 1px solid #e2e8f0; }
        table { width: 100%; border-collapse: collapse; margin-top: 14px; font-size: 0.9rem; }
        th, td { padding: 10px 12px; text-align: left; border-bottom: 1px solid #e2e8f0; }
        th { background-color: #f1f5f9; color: #334155; font-weight: 600; }
        .alerta-exito { background: #dcfce7; color: #166534; padding: 12px; border-radius: 8px; margin-top: 16px; }
        .alerta-error { background: #fee2e2; color: #991b1b; padding: 12px; border-radius: 8px; margin-top: 16px; }
    </style>
</head>
<body>

    <header class="navbar">
        <div class="nav-contenedor">
            <a href="index.php" class="logo">Farmacias <span>VitalMed</span></a>
            <nav class="nav-links">
                <span>Hola, <strong><?php echo htmlspecialchars($_SESSION['nombre']); ?></strong></span>
                <a href="index.php">Inicio</a>
                <a href="logout.php" class="btn-primario" style="background:#dc2626;">Cerrar Sesión</a>
            </nav>
        </div>
    </header>

    <div class="seccion-contenedor" style="padding: 32px 24px;">
        <h2>Panel de Operaciones en Vivo</h2>
        <p style="color:#64748b;">
            Rol activo: 
            <strong>
                <?php 
                $roles = [];
                if ($_SESSION['es_empleado']) $roles[] = "Empleado (" . $_SESSION['puesto'] . ")";
                if ($_SESSION['es_paciente']) $roles[] = "Paciente";
                if ($_SESSION['es_doctor'])   $roles[] = "Doctor";
                echo implode(" / ", $roles);
                ?>
            </strong>
        </p>

        <?php if ($mensaje): ?>
            <div class="<?php echo $tipo_mensaje === 'exito' ? 'alerta-exito' : 'alerta-error'; ?>">
                <?php echo htmlspecialchars($mensaje); ?>
            </div>
        <?php endif; ?>

        <div class="panel-grid">
            <!-- FORMULARIO PARA REGISTRAR VENTA / PEDIDO -->
            <div class="card-panel">
                <h3 style="color:#0369a1; margin-bottom:12px;">Registrar Compra / Venta</h3>
                <p style="font-size:0.85rem; color:#64748b; margin-bottom:16px;">
                    Al confirmar, se insertará en <code>VENTA</code> y <code>DETALLE_VENTA</code>, descontando el stock automáticamente.
                </p>

                <form method="POST" action="panel.php">
                    <div class="grupo-input">
                        <label for="id_medicamento">Medicamento</label>
                        <select name="id_medicamento" id="id_medicamento" required>
                            <?php foreach ($inventario as $item): ?>
                                <option value="<?php echo $item['id_medicamento']; ?>">
                                    <?php echo htmlspecialchars($item['nombre']) . " ($" . $item['costo'] . " - Disp: " . $item['cantidad'] . ")"; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="grupo-input">
                        <label for="cantidad">Cantidad</label>
                        <input type="number" name="cantidad" id="cantidad" min="1" max="50" value="1" required>
                    </div>

                    <button type="submit" name="registrar_venta">Confirmar Operación</button>
                </form>
            </div>

            <!-- TABLAS EN VIVO DESDE MYSQL -->
            <div class="card-panel">
                <h3 style="color:#0369a1;">Inventario Actual (Sucursal #<?php echo $sucursal_actual; ?>)</h3>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Medicamento</th>
                            <th>Tipo</th>
                            <th>Precio</th>
                            <th>Stock</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($inventario as $item): ?>
                            <tr>
                                <td><?php echo $item['id_medicamento']; ?></td>
                                <td><?php echo htmlspecialchars($item['nombre']); ?></td>
                                <td><?php echo htmlspecialchars($item['tipo_venta']); ?></td>
                                <td>$<?php echo number_format($item['costo'], 2); ?></td>
                                <td><strong><?php echo $item['cantidad']; ?></strong></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

                <h3 style="color:#0369a1; margin-top:28px;">Últimas Ventas Registradas en BD</h3>
                <table>
                    <thead>
                        <tr>
                            <th>Folio Venta</th>
                            <th>Fecha</th>
                            <th>Atendió</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($ventas)): ?>
                            <tr><td colspan="4" style="text-align:center; color:#64748b;">Aún no hay ventas registradas.</td></tr>
                        <?php else: ?>
                            <?php foreach ($ventas as $v): ?>
                                <tr>
                                    <td>#<?php echo $v['id_venta']; ?></td>
                                    <td><?php echo $v['fecha']; ?></td>
                                    <td><?php echo htmlspecialchars($v['empleado']); ?></td>
                                    <td><strong>$<?php echo number_format($v['total'], 2); ?></strong></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</body>
</html>