<?php

$CObjeto = $CObjeto ?? null;
$datos = $datos ?? [];
$mensaje = $CObjeto->mensaje ?? '';

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="css/style.css">
    <title>Clases</title>
</head>

<body>
    <main>
        <h1>Clase</h1>
        <h3><?= $mensaje ?></h3>
        <form action="index.php?controller=C_Imparte&method=listarAsignaturas" method="post">
            <label for="clase">Clase:</label>
            <select id="clase" name="clase" required>
                <option value="" hidden>Selecciona la clase...</option>
                <!-- Lista de Clases -->
                <?php foreach ($datos as $clases) : ?>
                    <option value="<?= $clases['idClase'] ?>"><?= $clases['codigoClase'] ?></option>
                <?php endforeach; ?>
            </select>
            <input type="submit" value="Siguiente">
            <a href="#">Cancelar</a>
        </form>
    </main>
</body>

</html>