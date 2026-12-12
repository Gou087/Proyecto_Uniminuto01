<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registrar Categoría</title>
</head>
<body>
    <a href="?">Home</a>
    <h1>Registrar Categoría</h1>
    <form action="?c=Categories&a=categoryRegister" method="POST">
        <label for="category_code">Código</label>
        <br>
        <input type="number" id="category_code" name="category_code" required>
        <br>  
        <label for="nameCategory">Nombre Categoría</label>
        <br>
        <input type="text" id="nameCategory" name="nameCategory" required>
        <br>
        <br>
        <input type="submit" value="Enviar">
    </form>
</body>
</html>