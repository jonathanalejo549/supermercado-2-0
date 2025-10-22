<?php
include('conexion.php');
session_start();
if (!isset($_SESSION['usuario']) || !in_array($_SESSION['rol'], ['admin','vendedor','empleado'])){
  header('Location: index.php'); exit;
}

// Crear usuario
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create_user'])){
  $nombre = trim($_POST['nombre']);
  $u = trim($_POST['usuario']);
  $p = $_POST['password'];
  $r = $_POST['rol'];
  if ($nombre === '' || $u === '' || $p === '') {
    $error = 'Nombre, usuario y contraseña son obligatorios.';
  } else {
    $hash = password_hash($p, PASSWORD_DEFAULT);
    $stmt = $conexion->prepare("INSERT INTO usuarios (nombre, usuario, password, rol) VALUES (?, ?, ?, ?)");
    if ($stmt) {
      $stmt->bind_param('ssss', $nombre, $u, $hash, $r);
      if (!$stmt->execute()) {
        $error = 'Error al crear usuario: ' . $stmt->error;
      }
      $stmt->close();
    } else {
      $error = 'Error en la base de datos: ' . $conexion->error;
    }
    if (!isset($error)) { header('Location: users.php'); exit; }
  }
}

// Eliminar
if (isset($_GET['delete'])){
  $id = intval($_GET['delete']);
  $conexion->query("DELETE FROM usuarios WHERE id=$id");
  header('Location: users.php'); exit;
}

// Editar: mostrar formulario
if (isset($_GET['edit'])){
  $eid = intval($_GET['edit']);
  $resu = $conexion->query("SELECT id, nombre, usuario, rol FROM usuarios WHERE id=$eid LIMIT 1");
  if ($resu && $resu->num_rows===1) $editRow = $resu->fetch_assoc();
}

// Procesar edición
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_user'])){
  $id = intval($_POST['id']);
  $nombre = trim($_POST['nombre']);
  $usuario = trim($_POST['usuario']);
  $rol = $_POST['rol'];
  if (isset($_POST['password']) && $_POST['password']!==''){
    $hash = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $stmt = $conexion->prepare("UPDATE usuarios SET nombre=?, usuario=?, password=?, rol=? WHERE id=?");
    $stmt->bind_param('ssssi', $nombre, $usuario, $hash, $rol, $id);
  } else {
    $stmt = $conexion->prepare("UPDATE usuarios SET nombre=?, usuario=?, rol=? WHERE id=?");
    $stmt->bind_param('sssi', $nombre, $usuario, $rol, $id);
  }
  $stmt->execute(); $stmt->close();
  header('Location: users.php'); exit;
}

// Obtener lista
$res = $conexion->query("SELECT id, usuario, rol FROM usuarios");
?>
<!DOCTYPE html>
<html lang="es">
<head><meta charset="utf-8"><title>Usuarios</title><link rel="stylesheet" href="css/estilos.css"></head>
<body>
<div class="contenedor">
  <?php include('inc_flash.php'); ?>
  <h1>Gestión de Usuarios</h1>
  <h3><?php echo isset($editRow) ? 'Editar usuario' : 'Crear usuario'; ?></h3>
  <?php if (isset($error)) { $_SESSION['flash'] = ['type'=>'error','message'=>$error]; header('Location: users.php'); exit; } ?>
  <form method="POST">
    <?php if (isset($editRow)): ?><input type="hidden" name="id" value="<?php echo $editRow['id']; ?>"><?php endif; ?>
    <input name="nombre" placeholder="Nombre completo" value="<?php echo isset($editRow)?htmlspecialchars($editRow['nombre']):''; ?>" required>
    <input name="usuario" placeholder="usuario" value="<?php echo isset($editRow)?htmlspecialchars($editRow['usuario']):''; ?>" required>
    <input name="password" type="password" placeholder="contraseña (dejar en blanco para no cambiar)">
    <select name="rol"><option value="admin" <?php echo (isset($editRow) && $editRow['rol']=='admin')?'selected':''; ?>>admin</option><option value="empleado" <?php echo (isset($editRow) && $editRow['rol']=='empleado')?'selected':''; ?>>empleado</option><option value="cliente" <?php echo (isset($editRow) && $editRow['rol']=='cliente')?'selected':''; ?>>cliente</option></select>
    <?php if (isset($editRow)): ?>
      <button name="update_user" type="submit">Guardar</button>
      <a href="users.php" class="boton-cancelar">Cancelar</a>
    <?php else: ?>
      <button name="create_user" type="submit">Crear</button>
    <?php endif; ?>
  </form>

  <h3>Lista</h3>
  <table>
    <tr><th>ID</th><th>Usuario</th><th>Rol</th><th>Acciones</th></tr>
    <?php while($u = $res->fetch_assoc()): ?>
      <tr>
        <td><?php echo $u['id']; ?></td>
        <td><?php echo htmlspecialchars($u['usuario']); ?></td>
        <td><?php echo $u['rol']; ?></td>
        <td>
          <a href="users.php?edit=<?php echo $u['id']; ?>">Editar</a>
          <a href="users.php?delete=<?php echo $u['id']; ?>">Eliminar</a>
        </td>
      </tr>
    <?php endwhile; ?>
  </table>
  <a href="dashboard.php" class="boton-cancelar">Volver</a>
</div>
</body>
</html>
