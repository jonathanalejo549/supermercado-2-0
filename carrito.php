<?php
include('conexion.php');
session_start();

if (!isset($_SESSION['cart'])) { $_SESSION['cart'] = []; }
// Añadir al carrito
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add']) && isset($_POST['id'])){
  $id = intval($_POST['id']);
  $cantidad = max(1, intval($_POST['cantidad']));
  if (!isset($_SESSION['cart'][$id])) $_SESSION['cart'][$id] = 0;
  $_SESSION['cart'][$id] += $cantidad;
  $_SESSION['flash'] = ['type'=>'success','message'=>'Producto añadido al carrito'];
  header('Location: carrito.php'); exit;
}

// Quitar del carrito
if (isset($_GET['remove'])){
  $rid = intval($_GET['remove']);
  if (isset($_SESSION['cart'][$rid])) unset($_SESSION['cart'][$rid]);
  $_SESSION['flash'] = ['type'=>'info','message'=>'Producto eliminado del carrito'];
  header('Location: carrito.php'); exit;
}

// Mostrar carrito
$items = [];
if (!empty($_SESSION['cart'])){
  $ids = implode(',', array_keys($_SESSION['cart']));
  $res = $conexion->query("SELECT * FROM productos WHERE id IN ($ids)");
  while($p = $res->fetch_assoc()){
    $p['cantidad'] = $_SESSION['cart'][$p['id']];
    $items[] = $p;
  }
}
?>
<!DOCTYPE html>
<html lang="es">
<head><meta charset="utf-8"><title>Carrito</title><link rel="stylesheet" href="css/estilos.css"></head>
<body>
<div class="contenedor">
  <?php include('inc_flash.php'); ?>
  <h1>Carrito</h1>
  <?php if(empty($items)): ?>
    <p>Tu carrito está vacío. <a href="tienda.php">Ir a la tienda</a></p>
  <?php else: ?>
    <table>
      <tr><th>Producto</th><th>Precio</th><th>Cantidad</th><th>Subtotal</th><th>Acciones</th></tr>
      <?php $total=0; foreach($items as $it): $sub=$it['precio']*$it['cantidad']; $total += $sub; ?>
      <tr>
        <td><?php echo htmlspecialchars($it['nombre']); ?></td>
        <td>$<?php echo $it['precio']; ?></td>
        <td><?php echo $it['cantidad']; ?></td>
        <td>$<?php echo number_format($sub,2); ?></td>
        <td><a href="carrito.php?remove=<?php echo $it['id']; ?>">Quitar</a></td>
      </tr>
      <?php endforeach; ?>
    </table>
    <p>Total: $<?php echo number_format($total,2); ?></p>
    <form method="POST" action="comprar.php"><button type="submit" name="comprar">Generar compra</button></form>
  <?php endif; ?>
</div>
</body>
</html>
