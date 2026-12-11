<?php
require_once 'conexion.php';

$sqlMedicamentos = "
    SELECT
        m.id_medicamento,
        m.nombre,
        m.marca,
        m.tipo_venta,
        m.costo,
        STRING_AGG(DISTINCT sa.sustancia, ', ') AS sustancias,
        COALESCE(SUM(a.cantidad), 0) AS stock_total
    FROM medicamento m
    LEFT JOIN sustancia_activa sa ON m.id_medicamento = sa.id_medicamento
    LEFT JOIN almacena a ON m.id_medicamento = a.id_medicamento
    GROUP BY m.id_medicamento, m.nombre, m.marca, m.tipo_venta, m.costo
    ORDER BY m.id_medicamento
    LIMIT 6
";
$medicamentos = $pdo->query($sqlMedicamentos)->fetchAll(PDO::FETCH_ASSOC);

// Consultar sucursales registradas en la base de datos
$sucursales = $pdo->query("SELECT * FROM sucursal ORDER BY id_sucursal")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Farmacias VitalMed - Salud y Bienestar</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>

    <header class="navbar">
        <div class="nav-contenedor">
            <a href="index.php" class="logo">Farmacias <span>VitalMed</span></a>
            
            <nav class="nav-links">
                <a href="#inventario">Medicamentos</a>
                <a href="#sucursales">Sucursales</a>
                <a href="login.php" class="btn-secundario">Iniciar Sesión</a>
                <a href="registro.html" class="btn-primario">Registrarse</a>
            </nav>
        </div>
    </header>


    <section class="hero">
        <div class="hero-contenido">
            <span class="etiqueta">Atención Farmacéutica Integral</span>
            <h1>Tu salud en manos confiables</h1>
            <p>Consulta la disponibilidad de medicamento</p>
            <div class="hero-botones">
                <a href="registro.html" class="btn-primario btn-grande">Crear Cuenta de Paciente</a>
                <a href="#inventario" class="btn-outline btn-grande">Ver Catálogo</a>
            </div>
        </div>
    </section>


    <section id="inventario" class="seccion">
        <div class="seccion-contenedor">
            <div class="seccion-header">
                <h2>Inventario Disponible</h2>
            </div>

            <div class="grid-tarjetas">
                <?php foreach ($medicamentos as $med): ?>
                    <div class="tarjeta-med">
                        <div class="tarjeta-top">
                            <span class="badge <?php echo $med['tipo_venta'] === 'Libre' ? 'badge-libre' : 'badge-receta'; ?>">
                                <?php echo htmlspecialchars($med['tipo_venta']); ?>
                            </span>
                            <span class="stock">Stock: <strong><?php echo $med['stock_total']; ?></strong> uds.</span>
                        </div>
                        <h3><?php echo htmlspecialchars($med['nombre']); ?></h3>
                        <p class="marca">Marca: <?php echo htmlspecialchars($med['marca']); ?></p>
                        <p class="sustancia">Sustancia: <?php echo htmlspecialchars($med['sustancias'] ?? 'N/A'); ?></p>
                        <div class="tarjeta-footer">
                            <span class="precio">$<?php echo number_format($med['costo'], 2); ?> MXN</span>
                            <a href="registro.html" class="link-accion">Solicitar &rarr;</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

   
    <section id="sucursales" class="seccion seccion-gris">
        <div class="seccion-contenedor">
            <div class="seccion-header">
                <h2>Nuestras Sucursales</h2>
            </div>

            <div class="grid-sucursales">
                <?php foreach ($sucursales as $suc): ?>
                    <div class="tarjeta-sucursal">
                        <h3><?php echo htmlspecialchars($suc['nombre']); ?></h3>
                        <p><?php echo htmlspecialchars($suc['calle'] . ' #' . $suc['numero'] . ', Col. ' . $suc['colonia']); ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <footer class="footer">
        <p>&copy; 2026 Farmacias VitalMed</p>
    </footer>

</body>
</html>