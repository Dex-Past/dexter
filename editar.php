<?php

$conn = new mysqli("localhost", "root", "", "slider_db");

if($conn->connect_error){

    die("Error de conexión");

}

$id = $_GET['id'];

$nombre = $_GET['nombre'];

$sql = "UPDATE imagenes
SET nombre='$nombre'
WHERE id=$id";

if($conn->query($sql)){

    echo "Imagen editada correctamente";

}else{

    echo "Error al editar";

}

?>