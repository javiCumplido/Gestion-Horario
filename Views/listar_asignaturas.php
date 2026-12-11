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
        <form action="index.php?controller=C_Imparte&method=listarProfesores" method="post">
            <input type="hidden" name="dia" value="<?= $datos['dia'] ?>">
            <input type="hidden" name="hora" value="<?= $datos['hora'] ?>">
            <input type="hidden" name="clase" value="<?= $datos['clase']['idClase'] ?>">
            <label for="asignatura">Asignatura:</label>
            <select name="asignatura" id="asignatura" required>
                <option hidden value="">Selecciona una asignatura...</option>
                <!-- Lista de asignaturas -->
                <?php foreach ($datos['asignaturas'] as $asignatura) : ?>
                    <option value="<?= $asignatura['idAsignatura'] ?>"><?= $asignatura['nombreAsignatura'] ?></option>
                <?php endforeach; ?>
            </select>
            <input type="submit" value="Siguiente">
        </form>
    </main>
</body>

</html>