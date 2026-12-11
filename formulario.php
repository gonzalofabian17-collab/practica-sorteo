<!DOCTYPE html>
<html>
<head>
    <title>Formulario de comprobación</title>
</head>
<body>

    <h2>Formulario de números</h2>

    <!-- Formulario que envía los datos a "procesa2.php" usando GET (los valores viajan en la URL). -->
    <form action="procesa2.php" method="GET">
        <!-- Etiqueta vinculada al campo con id="numero" mediante el atributo "for". -->
        <label for="numero">Introduce el número:</label>
        <!-- Caja donde escribes el número; "name" es el nombre que leerá PHP ($_GET["numero"]) y "id" identifica el campo. -->
        <input type="number" name="numero" id="numero">
        <!-- Botón que envía los datos a procesa2.php; "value" es el texto que se ve en el botón. -->
        <input type="submit" name="enviar" value="Comprobar número">
        <!-- Botón que limpia lo escrito en la caja sin enviar el formulario. -->
        <input type="reset" name="borrar" value="Borrar datos">
    </form>

</body>
</html>