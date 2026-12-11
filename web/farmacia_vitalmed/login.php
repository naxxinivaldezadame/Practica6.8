<?php
session_start();
require_once 'conexion.php';

// Si ya inició sesión, mandarlo directo a su panel
if (isset($_SESSION['id_persona'])) {
    header("Location: panel.php");
    exit;
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $correo = trim($_POST['correo']);
    $contrasena = $_POST['contrasena'];

    // 1. Buscar a la persona por correo
    $stmt = $pdo->prepare("SELECT * FROM persona WHERE correo = :correo LIMIT 1");
    $stmt->execute([':correo' => $correo]);
    $persona = $stmt->fetch(PDO::FETCH_ASSOC);

    // 2. Verificar contraseña
    if ($persona && password_verify($contrasena, $persona['contrasena'])) {
        $id = $persona['id_persona'];
        $_SESSION['id_persona'] = $id;
        $_SESSION['nombre'] = $persona['nombre_pila'] . ' ' . $persona['ap_paterno'];
        $_SESSION['correo'] = $persona['correo'];

        // 3. Detectar roles en las subclases (Especialización solapada)
        $stmtEmp = $pdo->prepare("SELECT id_sucursal, puesto FROM empleado WHERE id_persona = ?");
        $stmtEmp->execute([$id]);
        $empleado = $stmtEmp->fetch(PDO::FETCH_ASSOC);

        $stmtPac = $pdo->prepare("SELECT fecha_nac FROM paciente WHERE id_persona = ?");
        $stmtPac->execute([$id]);
        $paciente = $stmtPac->fetch(PDO::FETCH_ASSOC);

        $stmtDoc = $pdo->prepare("SELECT cedula_prof, especialidad FROM doctor WHERE id_persona = ?");
        $stmtDoc->execute([$id]);
        $doctor = $stmtDoc->fetch(PDO::FETCH_ASSOC);

        $_SESSION['es_empleado'] = $empleado ? true : false;
        $_SESSION['id_sucursal'] = $empleado['id_sucursal'] ?? null;
        $_SESSION['puesto']      = $empleado['puesto'] ?? null;
        $_SESSION['es_paciente'] = $paciente ? true : false;
        $_SESSION['es_doctor']   = $doctor ? true : false;

        header("Location: panel.php");
        exit;
    } else {
        $error = "Correo o contraseña incorrectos.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - Farmacias VitalMed</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body class="pagina-formulario">

    <div class="contenedor">
        <h1>Iniciar Sesión</h1>
        <p class="subtitulo">Ingresa a tu cuenta de Farmacias VitalMed</p>

        <?php if (!empty($error)): ?>
            <div style="background:#fee2e2; color:#991b1b; padding:10px; border-radius:8px; margin-bottom:16px; text-align:center; font-size:0.9rem;">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <form action="login.php" method="POST">
            <div class="grupo-input">
                <label for="correo">Correo Electrónico</label>
                <input type="email" id="correo" name="correo" required placeholder="tu.correo@ejemplo.com">
            </div>

            <div class="grupo-input">
                <label for="contrasena">Contraseña</label>
                <input type="password" id="contrasena" name="contrasena" required placeholder="••••••••">
            </div>

            <button type="submit">Entrar</button>
        </form>

        <p style="text-align:center; margin-top:16px; font-size:0.9rem; color:#475569;">
            ¿Aún no tienes cuenta? <a href="registro.html" style="color:#0284c7; font-weight:600; text-decoration:none;">Regístrate aquí</a>
        </p>
        <a href="index.php" class="enlace-volver">&larr; Volver a la página principal</a>
    </div>

</body>
</html>