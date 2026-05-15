<?php
session_start();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Sistema de Gestión de Biblioteca</title>

    <!-- CSS externo -->
    <link rel="stylesheet" href="css/styles.css">

    <!-- Iconos -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/boxicons@2.1.4/css/boxicons.min.css">
</head>
<body>

<header>
    <h1>Sistema de Gestión de Biblioteca</h1>
    <p>Automatización de préstamos, libros, usuarios y reportes</p>
</header>

<!-- MENÚ PRINCIPAL -->
<nav>
    <a href="index.php">Inicio</a>
    <a href="modules/auth/login.php">Iniciar Sesión</a>
    <a href="modules/books/list_books.php">Libros</a>
    <a href="modules/users/list_users.php">Usuarios</a>
    <a href="modules/loans/list_loans.php">Préstamos</a>
    <a href="modules/reports/reports.php">Reportes</a>
    <a href="modules/newbooks/new_books.php">Libros Nuevos</a>
</nav>

<div class="content">
    <h2>Bienvenido al Sistema de Gestión de Biblioteca</h2>
    <p>Seleccione un módulo para comenzar.</p>

    <!-- TARJETAS DE MÓDULOS -->
    <div class="modules">

        <div class="card">
            <i class='bx bx-lock'></i>
            <h3>Módulo de Inicio de Sesión</h3>
            <p>Control de acceso y roles.</p>
            <a class="btn" href="modules/auth/login.php">Ingresar</a>
        </div>

        <div class="card">
            <i class='bx bx-book'></i>
            <h3>Gestión de Libros</h3>
            <p>Registro, edición, eliminación y búsqueda.</p>
            <a class="btn" href="modules/books/list_books.php">Ingresar</a>
        </div>

        <div class="card">
            <i class='bx bx-user'></i>
            <h3>Gestión de Usuarios</h3>
            <p>Administración de usuarios del sistema.</p>
            <a class="btn" href="modules/users/list_users.php">Ingresar</a>
        </div>

        <div class="card">
            <i class='bx bx-book-reader'></i>
            <h3>Préstamos y Devoluciones</h3>
            <p>Control de préstamos y devoluciones.</p>
            <a class="btn" href="modules/loans/list_loans.php">Ingresar</a>
        </div>

        <div class="card">
            <i class='bx bx-line-chart'></i>
            <h3>Reportes</h3>
            <p>Estadísticas y reportes administrativos.</p>
            <a class="btn" href="modules/reports/reports.php">Ingresar</a>
        </div>

        <div class="card">
            <i class='bx bx-star'></i>
            <h3>Libros Nuevos</h3>
            <p>Novedades bibliográficas recientes.</p>
            <a class="btn" href="modules/newbooks/new_books.php">Ingresar</a>
        </div>

    </div>
</div>

<footer>
    <p>&copy; <?php echo date("Y"); ?> Biblioteca - Sistema de Gestión</p>
</footer>

</body>
</html>