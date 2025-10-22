<?php
include("conexion.php");
session_start();

// Obtener datos de forma segura
$usuario = isset($_POST['usuario']) ? trim($_POST['usuario']) : '';
$password = isset($_POST['password']) ? $_POST['password'] : '';

// Uso de prepared statements para evitar SQL injection
$stmt = $conexion->prepare("SELECT id, usuario, password, rol FROM usuarios WHERE usuario = ? LIMIT 1");
if (!$stmt) {
    // En caso de fallo en la preparación, mostrar un error mínimo
    error_log('Prepare failed: ' . $conexion->error);
    $_SESSION['flash'] = ['type'=>'error','message'=>'Error en el servidor'];
    header('Location: index.php');
    exit;
}
$stmt->bind_param('s', $usuario);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado && $resultado->num_rows === 1) {
    $row = $resultado->fetch_assoc();
    $hash = $row['password'];

    // Verificar la contraseña con password_verify (si las contraseñas están hasheadas)
    if (password_verify($password, $hash)) {
        // Login correcto
        $_SESSION['usuario'] = $row['usuario'];
        $_SESSION['rol'] = $row['rol'];
        header('Location: dashboard.php');
        exit;
    }

    // Si password_verify falla, comprobar si la contraseña almacenada estaba en texto plano
    if ($password !== '' && $password === $hash) {
        // Re-hashear la contraseña y actualizar en la base de datos para mejorar seguridad
        $newHash = password_hash($password, PASSWORD_DEFAULT);
        if ($newHash !== false) {
            $upd = $conexion->prepare("UPDATE usuarios SET password = ? WHERE id = ?");
            if ($upd) {
                $upd->bind_param('si', $newHash, $row['id']);
                $upd->execute();
                $upd->close();
            }
        }
    // Login correcto (usuario migrado)
    $_SESSION['usuario'] = $row['usuario'];
    $_SESSION['rol'] = $row['rol'];
    $_SESSION['flash'] = ['type'=>'success','message'=>'Contraseña migrada y login correcto.'];
    header('Location: dashboard.php');
    exit;
    }
}

echo "<script>alert('Usuario o contraseña incorrectos'); window.location='index.php';</script>";
// Si llega aquí, credenciales incorrectas o usuario no encontrado
$_SESSION['flash'] = ['type'=>'error','message'=>'Usuario o contraseña incorrectos'];
header('Location: index.php');
exit;
?>
