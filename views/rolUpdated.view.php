<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Actualizar Usuario</title>
</head>
<body>
    <a href="?">Home</a>
    <h1>Actualizar Usuario</h1>
    <form action="" method="POST">
        <input type="hidden" name="user_code" value="<?php echo htmlspecialchars($user->getUserCode()); ?>">

        <label for="rol_code">Rol</label>
        <select name="rol_code" id="rol_code" required>
            <?php foreach ($roles as $rol): ?>
                <option value="<?php echo htmlspecialchars($rol->getRolCode()); ?>"
                    <?php echo $rol->getRolCode() == $user->getRol()->getRolCode() ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($rol->getRolName()); ?>
                </option>
            <?php endforeach; ?>
        </select><br>

        <label for="user_name">Nombres</label>
        <input type="text" id="user_name" name="user_name" value="<?php echo htmlspecialchars($user->getUserName()); ?>" required><br>

        <label for="user_lastname">Apellidos</label>
        <input type="text" id="user_lastname" name="user_lastname" value="<?php echo htmlspecialchars($user->getUserLastName()); ?>" required><br>

        <label for="user_id">Identificación</label>
        <input type="text" id="user_id" name="user_id" value="<?php echo htmlspecialchars($user->getUserId()); ?>" required><br>

        <label for="user_email">Email</label>
        <input type="email" id="user_email" name="user_email" value="<?php echo htmlspecialchars($user->getUserEmail()); ?>" required><br>

        <label for="user_pass">Nueva contraseña</label>
        <input type="password" id="user_pass" name="user_pass" placeholder="Dejar vacío para no cambiar"><br>

        <label for="user_state">Estado</label>
        <select name="user_state" id="user_state">
            <option value="1" <?php echo $user->getUserState() == 1 ? 'selected' : ''; ?>>Activo</option>
            <option value="0" <?php echo $user->getUserState() == 0 ? 'selected' : ''; ?>>Inactivo</option>
        </select><br>

        <input type="submit" value="Actualizar">
    </form>
</body>
</html>