<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Actualizar Usuario</title>
</head>
<body>
    <a href="?">Home</a>
    <h1>Actualizar Usuario</h1>
    <form action="" method="POST">
        <input type="hidden" name="user_code" value="<?php echo htmlspecialchars($user->getUserCode()); ?>">
        <label>Rol</label>
        <select name="rol_code" required>
            <?php foreach ($roles as $rol): ?>
                <option value="<?php echo $rol->getRolCode(); ?>" <?php echo $rol->getRolCode() == $user->getRol()->getRolCode() ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($rol->getRolName()); ?>
                </option>
            <?php endforeach; ?>
        </select><br>
        <label>Nombres</label>
        <input type="text" name="user_name" value="<?php echo htmlspecialchars($user->getUserName()); ?>" required><br>
        <label>Apellidos</label>
        <input type="text" name="user_lastname" value="<?php echo htmlspecialchars($user->getUserLastName()); ?>" required><br>
        <label>Identificaci&oacute;n</label>
        <input type="text" name="user_id" value="<?php echo htmlspecialchars($user->getUserId()); ?>" required><br>
        <label>Email</label>
        <input type="email" name="user_email" value="<?php echo htmlspecialchars($user->getUserEmail()); ?>" required><br>
        <label>Nueva contrase&ntilde;a</label>
        <input type="password" name="user_pass" placeholder="Opcional"><br>
        <label>Estado</label>
        <select name="user_state">
            <option value="1" <?php echo $user->getUserState() == 1 ? 'selected' : ''; ?>>Activo</option>
            <option value="0" <?php echo $user->getUserState() == 0 ? 'selected' : ''; ?>>Inactivo</option>
        </select><br>
        <input type="submit" value="Actualizar">
    </form>
</body>
</html>