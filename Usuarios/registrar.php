<?php
include("../config/sesion.php");
include("../config/conexion.php");

if ($_POST) {
    $usuario = $_POST["usuario"];
    $password = $_POST["password"];
    $email = $_POST["email"];
    $rol = $_POST["rol"];

    $conexion->query("INSERT INTO usuarios (usuario,password,email,rol)
                      VALUES('$usuario','$password','$email','$rol')");

    header("Location: listar.php");
}
?>

<h2>Registrar Usuario</h2>

<form method="POST">
    <input type="text" name="usuario" placeholder="Usuario" required><br><br>
    <input type="password" name="password" placeholder="Contraseña"><br><br>
    <input type="email" name="email" placeholder="Correo"><br><br>

    <select name="rol">
        <option value="administrador">Administrador</option>
        <option value="bibliotecario">Bibliotecario</option>
        <option value="lector">Lector</option>
    </select><br><br>

    <button type="submit">Guardar</button>
</form>