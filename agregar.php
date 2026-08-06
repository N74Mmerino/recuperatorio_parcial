<?php

include 'conexion.php';


$datos = ["peliculas" => "", "titulo" => "", "duracion" => "", "genero" => ""];
$errores = ["peliculas  " => "", "titulo" => "", "duracion" => "", "genero" => ""];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $datos["titulo"] = trim($_POST["titulo"]);
    $datos["genero"] = trim($_POST["genero"]);
    $datos["duracion"] = trim($_POST["duracion"]);

    if (empty($datos["titulo"])) {
        $errores["titulo"] = "El campo titulo es obligatorio";
    } elseif (empty($datos["genero"])) {
        $errores["genero"] = "El campo genero es obligatorio";
    } elseif (empty($datos["duracion"])) {
        $errores["duracion"] = "El campo duracion es obligatorio";
    } else {
        $STMT = $pdo->prepare("INSERT INTO peliculas (titulo, genero, duracion) VALUES (:titulo, :genero, :duracion)");

        $resultado = $STMT->execute([
            ":titulo" => $datos["titulo"],
            ":genero" => $datos["genero"],
            ":duracion" => $datos["duracion"]
        ]);

        if ($resultado) {
            $errores["duracion"] = "Se agrego la pelicula correctamente";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agregar Película</title>
</head>
<body>
    <h1>Agregar Película</h1>

    <form action="" method="post">
        <input type="text" name="titulo" placeholder="Titulo" value="<?= htmlspecialchars($datos["titulo"]) ?>">
        <?= $errores["titulo"] ?>
        <input type="text" name="genero" placeholder="Genero">
        <?= $errores["genero"] ?>
        <input type="text" name="duracion" placeholder="Duracion">
        <?= $errores["duracion"] ?>
        <button type="submit">Agregar</button>
    </form>

    <a href="index.php">volver</a>


</body>
</html>