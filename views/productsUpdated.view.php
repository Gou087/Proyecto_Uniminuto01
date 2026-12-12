<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <a href="?">Home</a>
    <h1>Productos</h1>
    <form action="" method="POST">
        <label for="nameProduct">Nombre Producto</label>
        <input type="hidden" id="product_name" name="product_code" value="<?php echo $product->getProductCode();?>">
        <input type="text" id="product_name" name="product_name" value="<?php echo $product->getProductName();?>">
        <input type="submit" value="Enviar">
    </form>
</body>
</html>