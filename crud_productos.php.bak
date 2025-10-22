<?php include("conexion.php"); ?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Gestión de Productos</title>
<link rel="stylesheet" href="css/estilos.css">
</head>
<body>
<div class="contenedor-crud">
  <h1>Gestión de Productos 🛒</h1>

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

  <?php
  // AGREGAR
  if(isset($_POST['agregar'])){
    $nombre = $_POST['nombre'];
    $precio = $_POST['precio'];
    $stock = $_POST['stock'];
    $categoria = $_POST['categoria'];
    $proveedor = $_POST['proveedor'];
    $conexion->query("INSERT INTO productos (nombre, precio, stock, id_categoria, id_proveedor) VALUES ('$nombre','$precio','$stock','$categoria','$proveedor')");
    echo "<script>window.location='crud_productos.php'</script>";
  }

  // ELIMINAR
  if(isset($_GET['eliminar'])){
    $id = $_GET['eliminar'];
    $conexion->query("DELETE FROM productos WHERE id=$id");
    echo "<script>window.location='crud_productos.php'</script>";
  }

  // EDITAR
  if(isset($_POST['editar'])){
    $id = $_POST['id'];
    $nombre = $_POST['nombre'];
    $precio = $_POST['precio'];
    $stock = $_POST['stock'];
    $conexion->query("UPDATE productos SET nombre='$nombre', precio='$precio', stock='$stock' WHERE id=$id");
    echo "<script>window.location='crud_productos.php'</script>";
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
