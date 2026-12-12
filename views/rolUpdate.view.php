<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Actualizar Rol</title>
</head>
<body>
    <a href="?">Home</a>
    <h1>Actualizar Rol</h1>
    <form action="" method="POST">
        <input type="hidden" name="rol_code" value="<?php echo htmlspecialchars($rol->getRolCode()); ?>">
        <label for="rol_name">Nombre Rol</label>
        <input type="text" id="rol_name" name="rol_name" value="<?php echo htmlspecialchars($rol->getRolName()); ?>" required>
        <input type="submit" value="Actualizar">
    </form>
</body>
</html>