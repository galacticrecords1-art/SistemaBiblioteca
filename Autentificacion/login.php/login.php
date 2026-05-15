<?php
session_start();
include("../config/conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $usuario = $_POST["usuario"];
    $password = $_POST["password"];

    $sql = "SELECT * FROM usuarios WHERE usuario='$usuario' AND password='$password'";
    $resultado = $conexion->query($sql);

    if ($resultado->num_rows > 0) {
        $user = $resultado->fetch_assoc();

        $_SESSION["usuario"] = $user["usuario"];
        $_SESSION["rol"] = $user["rol"];

        header("Location: ../index.php");
        exit();
    } else {
        $error = "Credenciales incorrectas";
    }
}
?>

<!DOCTYPE html>
<html>
<head><title>Login</title></head>
<body>

<h2>Inicio de Sesión</h2>

<form method="POST">
    <input type="text" name="usuario" placeholder="Usuario" required><br><br>
    <input type="password" name="password" placeholder="Contraseña" required><br><br>
    <button type="submit">Ingresar</button>
</form>

<?php if (isset($error))
    echo "<p style='color:red'>$error</p>"; ?>

</body>
</html>

