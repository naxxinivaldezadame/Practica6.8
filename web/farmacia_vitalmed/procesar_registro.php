<?php
require_once 'conexion.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Recibir y limpiar datos del formulario
    $nombre_pila = trim($_POST['nombre_pila']);
    $ap_paterno  = trim($_POST['ap_paterno']);
    $ap_materno  = !empty(trim($_POST['ap_materno'])) ? trim($_POST['ap_materno']) : null;
    $fecha_nac   = $_POST['fecha_nac'];
    $telefono    = !empty(trim($_POST['telefono'])) ? trim($_POST['telefono']) : null;
    $alergia     = trim($_POST['alergia']);
    $correo      = trim($_POST['correo']);
    $contrasena  = password_hash($_POST['contrasena'], PASSWORD_DEFAULT); // Encriptación segura

    try {
        // Iniciar transacción para asegurar integridad entre tablas
        $pdo->beginTransaction();

        // 1. Insertar en la superclase PERSONA
        $sqlPersona = "INSERT INTO persona (nombre_pila, ap_paterno, ap_materno, telefono, correo, contrasena) 
                       VALUES (:nombre, :paterno, :materno, :telefono, :correo, :contrasena)";
        $stmtPersona = $pdo->prepare($sqlPersona);
        $stmtPersona->execute([
            ':nombre'     => $nombre_pila,
            ':paterno'    => $ap_paterno,
            ':materno'    => $ap_materno,
            ':telefono'   => $telefono,
            ':correo'     => $correo,
            ':contrasena' => $contrasena
        ]);

        // Obtener el id_persona recién generado
        $id_persona = $pdo->lastInsertId();

        // 2. Insertar en la subclase PACIENTE
        $sqlPaciente = "INSERT INTO paciente (id_persona, fecha_nac) VALUES (:id_persona, :fecha_nac)";
        $stmtPaciente = $pdo->prepare($sqlPaciente);
        $stmtPaciente->execute([
            ':id_persona' => $id_persona,
            ':fecha_nac'  => $fecha_nac
        ]);

        // 3. Si escribió una alergia, insertarla en ALERGIA_PACIENTE
        if (!empty($alergia)) {
            $sqlAlergia = "INSERT INTO alergia_paciente (id_persona, alergia) VALUES (:id_persona, :alergia)";
            $stmtAlergia = $pdo->prepare($sqlAlergia);
            $stmtAlergia->execute([
                ':id_persona' => $id_persona,
                ':alergia'    => $alergia
            ]);
        }

        // Confirmar todos los cambios en la base de datos
        $pdo->commit();

        echo "<script>
                alert('¡Registro exitoso! Bienvenido(a) a Farmacias VitalMed.');
                window.location.href = 'registro.html';
              </script>";

    } catch (PDOException $e) {
        // Si algo falla (ej. correo duplicado), deshacer todo
        $pdo->rollBack();

if (in_array((string)$e->getCode(), ['23000', '23505'], true)) {
            echo "<script>
                    alert('Error: Ese correo electrónico ya está registrado.');
                    window.history.back();
                  </script>";
        } else {
            echo "Error al registrar usuario: " . $e->getMessage();
        }
    }
} else {
    header("Location: registro.html");
    exit;
}
?>