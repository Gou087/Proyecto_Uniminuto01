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
    <table border="1">
        <thead>
            <th>Código</th>
            <th>Nombre</th>
        </thead>
        <tbody>
            <tr>
                <td><?php echo $product->getProductCode(); ?></td>
                <td><?php echo $product->getProductName(); ?></td>
            </tr>
        </tbody>
    </table>
</body>
</html>