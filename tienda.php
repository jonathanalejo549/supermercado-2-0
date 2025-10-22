<?php
include('conexion.php');
session_start();

// Obtener publicidades si existen
$ads = [];
$resAds = $conexion->query("SELECT * FROM publicidades ORDER BY id DESC LIMIT 5");
if ($resAds) { while($a = $resAds->fetch_assoc()) $ads[] = $a; }

$productos = $conexion->query("SELECT * FROM productos");
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Tienda</title>
  <link rel="stylesheet" href="css/estilos.css">
  </head>
<body>
<div class="contenedor">
  <h1>Tienda</h1>
  <?php if(!empty($ads)): ?>
    <div class="ads">
      <?php foreach($ads as $ad): ?>
        <div class="ad-item">
          <h4><?php echo htmlspecialchars($ad['titulo']); ?></h4>
          <p><?php echo htmlspecialchars($ad['texto']); ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

  <div class="productos-grid">
  <?php while($p = $productos->fetch_assoc()): ?>
    <div class="producto-card">
      <a href="producto.php?id=<?php echo $p['id']; ?>">
      <?php if(!empty($p['imagen']) && file_exists(__DIR__ . '/images/' . $p['imagen'])): ?>
        <img src="images/<?php echo $p['imagen']; ?>" alt="<?php echo htmlspecialchars($p['nombre']); ?>" class="producto-img">
      <?php else: ?>
        <div class="producto-placeholder">No Image</div>
      <?php endif; ?>
      </a>
      <h3><?php echo htmlspecialchars($p['nombre']); ?></h3>
      <p class="desc"><?php echo isset($p['descripcion'])?htmlspecialchars(substr($p['descripcion'],0,80)):'Buen producto.'; ?></p>
      <p class="precio">$<?php echo $p['precio']; ?></p>
      <form method="POST" action="carrito.php">
        <input type="hidden" name="id" value="<?php echo $p['id']; ?>">
        <input type="number" name="cantidad" value="1" min="1" style="width:60px">
        <button type="submit" name="add">Agregar</button>
      </form>
    </div>
  <?php endwhile; ?>
  </div>

  <a href="carrito.php" class="boton">Ver carrito</a>
</div>
</body>
</html>
