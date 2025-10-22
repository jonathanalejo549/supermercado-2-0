<?php
include('conexion.php');
session_start();
$id = isset($_GET['id'])?intval($_GET['id']):0;
$res = $conexion->query("SELECT * FROM productos WHERE id=$id LIMIT 1");
if (!$res || $res->num_rows===0) { header('Location: tienda.php'); exit; }
$p = $res->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="es">
<head><meta charset="utf-8"><title><?php echo htmlspecialchars($p['nombre']); ?></title><link rel="stylesheet" href="css/estilos.css"></head>
<body>
<div class="contenedor">
  <a href="tienda.php" class="boton-cancelar">Volver a tienda</a>
  <div class="producto-detalle">
    <?php if(!empty($p['imagen']) && file_exists(__DIR__.'/images/'.$p['imagen'])): ?>
      <img src="images/<?php echo $p['imagen']; ?>" alt="<?php echo htmlspecialchars($p['nombre']); ?>" style="max-width:300px">
    <?php else: ?>
      <div class="producto-placeholder" style="width:300px;height:200px">No Image</div>
    <?php endif; ?>
    <h1><?php echo htmlspecialchars($p['nombre']); ?></h1>
    <p><?php echo isset($p['descripcion'])?nl2br(htmlspecialchars($p['descripcion'])):'Descripción no disponible.'; ?></p>
    <p class="precio">$<?php echo $p['precio']; ?></p>
    <form method="POST" action="carrito.php">
      <input type="hidden" name="id" value="<?php echo $p['id']; ?>">
      <input type="number" name="cantidad" value="1" min="1">
      <button type="submit" name="add">Agregar al carrito</button>
    </form>
  </div>
</div>
</body>
</html>
