<?php

$CObjeto = $CObjeto ?? null;
$datos = $datos ?? [];
$mensaje = $CObjeto->mensaje ?? '';

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css">
    <title>Asignaturas</title>
</head>

<body>
    <main>
        <h1>Clase <?= $datos['clase']['codigoClase'] ?></h1>
        <div><span><?= $datos['dia'] ?> <?= $datos['hora'] ?></span></div>
        <h3><?= $mensaje ?></h3>
        <form action="" method="post">
            <input type="hidden" name="clase" value="<?= $datos['clase']['idClase'] ?>">
            <input type="hidden" name="asignatura" value="<?= $datos['asignatura']['idAsignatura'] ?>">
            <label for="profesor">Profesor:</label>
            <select name="profesor" id="profesor" required>
                <option hidden value="">Selecciona un profesor...</option>
                <!-- Lista de asignaturas -->
                <?php foreach ($datos['profesores'] as $profesor) : ?>
                    <option value="<?= $profesor['idProfesor'] ?>"><?= $profesor['nombreProfesor'] . " " . $profesor['apellido1Profesor'] . " " . $profesor['apellido2Profesor'] ?></option>
                <?php endforeach; ?>
            </select>
            <input type="submit" value="Añadir">
        </form>
    </main>
</body>

</html>