<?php
include("../config/sesion.php");
include("../config/conexion.php");

if ($_POST) {
    $titulo = $_POST["titulo"];
    $autor = $_POST["autor"];
    $categoria = $_POST["categoria"];

    $sql = "INSERT INTO libros (titulo,autor,categoria)
            VALUES ('$titulo','$autor','$categoria')";
    $conexion->query($sql);
    header("Location: listar.php");
}
?>

<h2>Registrar Libro</h2>

<form method="POST">
    <input type="text" name="titulo" placeholder="Título" required><br><br>
    <input type="text" name="autor" placeholder="Autor" required><br><br>
    <input type="text" name="categoria" placeholder="Categoría" required><br><br>

    <button type="submit">Guardar</button>
</form>