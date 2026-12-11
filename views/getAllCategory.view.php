<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
</head>

<body>
  <a href="?">Home</a>
  <h1>Categorías</h1>
  <table border="1">
    <thead>
      <th>Codigo</th>
      <th>Nombre</th>
      <th>Descripción</th>
      <th>Estado</th>
      <th>Acciones</th>
    </thead>
    <tbody>
      <?php foreach ($categories as $category) : ?>
        <tr>
          <td><?php echo $category->getCategoryId(); ?></td>
          <td><?php echo $category->getCategoryName(); ?></td>
          <td><?php echo $category->getCategoryDescription(); ?></td>
          <td><?php echo $state[$category->getCategoryState()]; ?></td>
          <td>
            <a href="?c=Categories&a=getCategoryById&idCategory=<?php echo $category->getCategoryId(); ?>">Consultar</a>
            <a href="?c=Categories&a=categoryUpdate&idCategory=<?php echo $category->getCategoryId(); ?>">Actualizar</a>
            <a href="?c=Categories&a=categoryDelete&idCategory=<?php echo $category->getCategoryId(); ?>">Eliminar</a>
          </td>
        </tr>
      <?php endforeach; ?>

    </tbody>
  </table>
</body>

</html>