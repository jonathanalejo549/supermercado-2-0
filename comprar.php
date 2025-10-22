<?php
include('conexion.php');
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['comprar'])){
  if (empty($_SESSION['cart'])) {
    header('Location: carrito.php'); exit;
  }
  // Intentar guardar en tabla ventas si existe
  $ids = implode(',', array_keys($_SESSION['cart']));
  $res = $conexion->query("SELECT * FROM productos WHERE id IN ($ids)");
  $total = 0;
  $items = [];
  while($p = $res->fetch_assoc()){
    $p['cantidad'] = $_SESSION['cart'][$p['id']];
    $total += $p['precio'] * $p['cantidad'];
    $items[] = $p;
  }

  // Si existe tabla ventas, insertar una venta simplificada
  $conexion->query("INSERT INTO ventas (usuario, total, created_at) VALUES ('". (isset($_SESSION['usuario'])?$_SESSION['usuario']:'guest') ."', '$total', NOW())");

  // Vaciar carrito
  $_SESSION['cart'] = [];
  header('Location: carrito.php'); exit;
}

header('Location: carrito.php');
exit;
