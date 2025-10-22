<?php include("conexion.php");
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Gestión de Productos</title>
<link rel="stylesheet" href="css/estilos.css">
</head>
<body>
<div class="contenedor-crud">
  <?php include('inc_flash.php'); ?>
  <h1>Gestión de Productos 🛒</h1>
  <?php
  // Comprobar rol: permitir modificaciones solo a admin y vendedor
  session_start();
  $rol = isset($_SESSION['rol']) ? $_SESSION['rol'] : '';
  $canModify = in_array($rol, ['admin', 'vendedor']);
  if ($canModify) :
  ?>
  <!-- FORMULARIO -->
  <form action="" method="POST" class="form-producto">
    <input type="text" name="nombre" placeholder="Nombre del producto" required>
    <input type="number" step="0.01" name="precio" placeholder="Precio" required>
    <input type="number" name="stock" placeholder="Stock" required>

    <select name="categoria" required>
      <option value="">Selecciona categoría</option>
      <?php
        $cat = $conexion->query("SELECT * FROM categorias");
        while($c = $cat->fetch_assoc()){ echo "<option value='".$c['id']."'>".$c['nombre']."</option>"; }
      ?>
    </select>

    <select name="proveedor" required>
      <option value="">Selecciona proveedor</option>
      <?php
        $prov = $conexion->query("SELECT * FROM proveedores");
        while($p = $prov->fetch_assoc()){ echo "<option value='".$p['id']."'>".$p['nombre']."</option>"; }
      ?>
    </select>

    <button type="submit" name="agregar">Agregar</button>
  </form>
  <?php endif; ?>
  <div style="margin-top:15px">
    <a href="dashboard.php" class="boton-cancelar">Volver al panel</a>
  </div>

  <?php
  // AGREGAR (solo si puede modificar)
  if($canModify && isset($_POST['agregar'])){
    $nombre = $_POST['nombre'];
    $precio = $_POST['precio'];
    $stock = $_POST['stock'];
    $categoria = $_POST['categoria'];
    $proveedor = $_POST['proveedor'];
  $conexion->query("INSERT INTO productos (nombre, precio, stock, id_categoria, id_proveedor) VALUES ('$nombre','$precio','$stock','$categoria','$proveedor')");
  $_SESSION['flash'] = ['type'=>'success','message'=>'Producto agregado correctamente'];
  header('Location: crud_productos.php'); exit;
  }

  // Mostrar formulario de edición si se solicita
  if($canModify && isset($_GET['editar_form'])){
    $editId = intval($_GET['editar_form']);
    $resEdit = $conexion->query("SELECT * FROM productos WHERE id=$editId LIMIT 1");
    if($resEdit && $resEdit->num_rows === 1){
      $prod = $resEdit->fetch_assoc();
      ?>
      <div class="editar-modal">
        <h3>Editar producto (ID: <?php echo $prod['id']; ?>)</h3>
        <form method="POST" class="form-producto">
          <input type="hidden" name="id" value="<?php echo $prod['id']; ?>">
          <input type="text" name="nombre" value="<?php echo htmlspecialchars($prod['nombre']); ?>" required>
          <input type="number" step="0.01" name="precio" value="<?php echo $prod['precio']; ?>" required>
          <input type="number" name="stock" value="<?php echo $prod['stock']; ?>" required>
          <button type="submit" name="editar">Guardar cambios</button>
          <a href="crud_productos.php" class="boton-cancelar">Cancelar</a>
        </form>
      </div>
      <?php
    }
  }

  // ELIMINAR (solo si puede modificar)
  if($canModify && isset($_GET['eliminar'])){
    $id = $_GET['eliminar'];
  $conexion->query("DELETE FROM productos WHERE id=$id");
  $_SESSION['flash'] = ['type'=>'success','message'=>'Producto eliminado'];
  header('Location: crud_productos.php'); exit;
  }

  // EDITAR (solo si puede modificar)
  if($canModify && isset($_POST['editar'])){
    $id = $_POST['id'];
    $nombre = $_POST['nombre'];
    $precio = $_POST['precio'];
    $stock = $_POST['stock'];
  $conexion->query("UPDATE productos SET nombre='$nombre', precio='$precio', stock='$stock' WHERE id=$id");
  $_SESSION['flash'] = ['type'=>'success','message'=>'Producto actualizado'];
  header('Location: crud_productos.php'); exit;
  }
  ?>

  <!-- LISTADO -->
  <table>
    <tr>
      <th>ID</th>
      <th>Nombre</th>
      <th>Precio</th>
      <th>Stock</th>
      <th>Categoría</th>
      <th>Proveedor</th>
      <th>Acciones</th>
    </tr>
    <?php
    $resultado = $conexion->query("SELECT p.*, c.nombre AS categoria, pr.nombre AS proveedor 
                                   FROM productos p 
                                   LEFT JOIN categorias c ON p.id_categoria = c.id 
                                   LEFT JOIN proveedores pr ON p.id_proveedor = pr.id");
    while($fila = $resultado->fetch_assoc()){
      echo "<tr>
              <td>".$fila['id']."</td>
              <td>".$fila['nombre']."</td>
              <td>$".$fila['precio']."</td>
              <td>".$fila['stock']."</td>
              <td>".$fila['categoria']."</td>
              <td>".$fila['proveedor']."</td>
              <td>
                <a href='crud_productos.php?editar_form=".$fila['id']."' class='btn-editar'>Editar</a>
                <a href='crud_productos.php?eliminar=".$fila['id']."' class='btn-eliminar'>Eliminar</a>
              </td>
            </tr>";
    }
    ?>
  </table>
</div>
</body>
</html>
