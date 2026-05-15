<?php
include("../config/sesion.php");
include("../config/conexion.php");

$id = $_GET["id"];
$conexion->query("DELETE FROM libros WHERE id=$id");
header("Location: listar.php");
?>