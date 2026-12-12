<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rol</title>
</head>
<body>
    <a href="?">Home</a>
    <h1>Rol</h1>
    <table border="1">
        <thead>
            <tr>
                <th>Código</th>
                <th>Nombre</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><?php echo $rol->getRolCode(); ?></td>
                <td><?php echo $rol->getRolName(); ?></td>
            </tr>
        </tbody>
    </table>
</body>
</html>