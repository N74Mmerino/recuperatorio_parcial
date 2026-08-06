<?php

include 'conexion.php';

$id_modificacion = $_GET["id"];

$STMT = $pdo->prepare("SELECT * FROM peliculas WHERE id = :id");
$STMT->execute([":id" => $id_modificacion]);
$pelicula = $STMT->fetch();

$datos = ["titulo" => "", "genero" => "", "duracion" => ""];
$errores = ["titulo" => "", "genero" => "", "duracion" => ""];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $datos["titulo"] = trim($_POST["titulo"]);
    $datos["genero"] = trim($_POST["genero"]);
    $datos["duracion"] = trim($_POST["duracion"]);

    if (empty($datos["titulo"])) {
        $errores["titulo"] = "El Campo Título es Obligatorio.";
    } elseif (empty($datos["genero"])) {
        $errores["genero"] = "El Campo Género es Obligatorio.";
    } elseif (empty($datos["duracion"])) {
        $errores["duracion"] = "El Campo Duración es Obligatorio.";
    } else {
        $STMT = $pdo->prepare("UPDATE peliculas SET titulo = :titulo, genero = :genero, duracion = :duracion WHERE id = :id");

        $resultado = $STMT->execute([
            ":titulo" => $datos["titulo"],
            ":genero" => $datos["genero"],
            ":duracion" => $datos["duracion"],
            ":id" => $id_modificacion
        ]);

        if ($resultado) {
            $errores["duracion"] = "Película Editada Correctamente";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Película</title>
</head>
<body>
    <h1>Editar Película</h1>

    <form action="" method="post">
        <input type="text" name="titulo" placeholder="Titulo" value="<?= $pelicula->titulo ?>">
        <?= $errores["titulo"] ?>
        <input type="text" name="genero" placeholder="Genero" value="<?= $pelicula->genero ?>">
        <?= $errores["genero"] ?>
        <input type="text" name="duracion" placeholder="Duracion" value="<?= $pelicula->duracion ?>">
        <?= $errores["duracion"] ?>
        <button type="submit">Guardar Cambios</button>
    </form>

    <a href="index.php">volver</a>


</body>
</html>