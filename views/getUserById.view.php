<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Usuario</title>
</head>
<body>
    <a href="?">Home</a>
    <h1>Usuario</h1>
    <table border="1">
        <tr><th>Rol</th><td><?php echo htmlspecialchars($user->getRol()->getRolName()); ?></td></tr>
        <tr><th>C&oacute;digo</th><td><?php echo htmlspecialchars($user->getUserCode()); ?></td></tr>
        <tr><th>Nombres</th><td><?php echo htmlspecialchars($user->getUserName()); ?></td></tr>
        <tr><th>Apellidos</th><td><?php echo htmlspecialchars($user->getUserLastName()); ?></td></tr>
        <tr><th>Identificaci&oacute;n</th><td><?php echo htmlspecialchars($user->getUserId()); ?></td></tr>
        <tr><th>Email</th><td><?php echo htmlspecialchars($user->getUserEmail()); ?></td></tr>
        <tr><th>Estado</th><td><?php echo $state[$user->getUserState()] ?? 'Sin estado'; ?></td></tr>
    </table>
    <a href="?c=Users&a=getAllUsers">Volver</a>
</body>
</html>