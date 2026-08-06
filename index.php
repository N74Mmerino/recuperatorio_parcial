<?php

include 'conexion.php';
$stmt = $pdo->query('SELECT * FROM peliculas where estado = 1');
$peliculas = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Peliculas</title>
</head>

<body>
    <table border="1">
        <thead>
            <tr>
                <th>Titulo</th>
                <th>Genero</th>
                <th>Duracion</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php

            if (count($peliculas) > 0) {
                foreach ($peliculas as $pelicula) {
                    echo
                    '<tr>
                        <td>' . $pelicula->titulo . '</td>
                        <td>' . $pelicula->genero . '</td>
                        <td>' . $pelicula->duracion . '</td>
                        <td>
                            <a href="editar.php?id=' . $pelicula->id . '">Editar</a>
                            <a href="eliminar.php?id=' . $pelicula->id . '">Eliminar</a>
                        </td>
                    </tr>';
                }
            } else {
                echo
                '<tr>
                    <td colspan="3">No Hay Películas Registradas</td>
                </tr>';
            }

            ?>

        </tbody>

        <button><a href="agregar.php">Agregar Película</a></button>

</body>

</html>