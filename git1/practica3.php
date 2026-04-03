<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Imágenes</title>
</head>
<body>

<h2>Selecciona la opinión</h2>

<form method="post">
    <select name="opinion">
        <option value="chicharito">chicharito</option>
        <option value="cr7">cristiano</option>
        <option value="luismi">luismi</option>
    </select>
    <br><br>
    <input type="submit" value="Enviar">
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $opinion = $_POST["opinion"];

    switch ($opinion) {
        case "chicharito":
            echo "<h3>elegiste: </h3>";
            echo "<img src='imagenes/chicha.webp' width='200'>";
            break;

        case "cr7":
            echo "<h3>Elegiste </h3>";
            echo "<img src='imagenes/cr7.webp' width='200'>";
            break;

        case "luismi":
            echo "<h3>elegiste </h3>";
            echo "<img src='imagenes/luismi.webp' width='200'>";
            break;

        default:
            echo "<h3>Opción no válida</h3>";
            break;
    }
}
?>

</body>
</html>