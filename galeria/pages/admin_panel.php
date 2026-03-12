<?php
session_start();
include '../scripts/db.php';

if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$view = $_GET['view'] ?? 'dashboard';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel Admin - Galería de Arte</title>
    <link rel="stylesheet" href="../styles/style.css">
</head>
<body class="admin-body">

<div class="admin-container">

    <!-- ── Sidebar ── -->
    <nav class="sidebar">
        <h3>Administración</h3>
        <ul>
            <li><a href="admin_panel.php?view=dashboard">Dashboard</a></li>
            <li><a href="admin_panel.php?view=crud">Gestionar Usuarios</a></li>
            <li><a href="admin_panel.php?view=rep_obras">Obras Vendidas</a></li>
            <li><a href="admin_panel.php?view=rep_facturacion">Facturación</a></li>
            <li><hr></li>
            <li><a href="index.php">← Volver a Galería</a></li>
            <li><a href="../scripts/logout.php">Cerrar Sesión</a></li>
        </ul>
    </nav>

    <!-- ── Contenido ── -->
    <section class="content">
        <?php
        switch ($view) {
            case 'crud':
                include 'admin_crud.php';
                break;
            case 'rep_obras':
                include 'admin_rep_obras.php';
                break;
            case 'rep_facturacion':
                include 'admin_rep_facturacion.php';
                break;
            default:
                echo "<h2>Bienvenido, " . htmlspecialchars($_SESSION['nombre']) . "</h2>";
                echo "<p style='color:var(--text-muted); font-size:14px; margin-top:8px;'>Selecciona una sección del menú lateral.</p>";
                break;
        }
        ?>
    </section>

</div>

</body>
</html>
