<?php

include "conexion.php";

$id_eliminar = $_GET['id'];

$STMT = $pdo->prepare("SELECT * FROM peliculas WHERE id = :id");
$STMT->execute(['id'=>$id_eliminar]);
$resultado = $STMT->fetch();

$STMT = $pdo->prepare("UPDATE peliculas SET estado = 0 WHERE id = :id");
$STMT->execute(['id'=>$id_eliminar]);

if($resultado){
    echo "La Película se Dió de Baja Correctamente:" . $resultado->titulo . "<br>";
}else{
    echo "Error al Dar de Baja la Película";
}

echo '<a href="index.php">Volver</a>';

?>