<?php
session_start();
include '../scripts/db.php';

if (!isset($_SESSION['id']) || $_SESSION['rol'] !== 'artista') {
    header("Location: login.php");
    exit();
}

$id_obra   = intval($_GET['id']);
$resultado = mysqli_query($conexion, "SELECT * FROM obra WHERE id_obra = $id_obra");
$obra      = mysqli_fetch_assoc($resultado);

if (!$obra) {
    header("Location: index.php");
    exit();
}

if (isset($_POST['actualizar'])) {
    $nuevo_nombre = mysqli_real_escape_string($conexion, $_POST['nombre_obra']);
    $nuevo_precio = intval($_POST['precio']);
    $nuevo_genero = intval($_POST['id_genero']);

    $sql = "UPDATE obra SET nombre='$nuevo_nombre', precio='$nuevo_precio', id_genero='$nuevo_genero'
            WHERE id_obra = $id_obra";

    if (mysqli_query($conexion, $sql)) {
        header("Location: index.php");
        exit();
    } else {
        $error = "Error: " . mysqli_error($conexion);
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Obra - Galería de Arte</title>
    <link rel="stylesheet" href="../styles/style.css">
</head>
<body>
    <a href="index.php" class="btn-logout">Volver a la Galería</a>

    <form action="" method="POST">
        <h2>Editar obra</h2>
        <?php if (isset($error)) echo "<p class='error'>$error</p>"; ?>

        <label>Nombre de la obra</label>
        <input type="text" name="nombre_obra" value="<?php echo htmlspecialchars($obra['nombre']); ?>" required>

        <label>Precio</label>
        <input type="number" name="precio" value="<?php echo $obra['precio']; ?>" required>

        <label>Género</label>
        <select name="id_genero" required>
            <option value="1" <?php echo $obra['id_genero'] == 1 ? 'selected' : ''; ?>>Pintura</option>
            <option value="2" <?php echo $obra['id_genero'] == 2 ? 'selected' : ''; ?>>Escultura</option>
            <option value="3" <?php echo $obra['id_genero'] == 3 ? 'selected' : ''; ?>>Fotografía</option>
            <option value="4" <?php echo $obra['id_genero'] == 4 ? 'selected' : ''; ?>>Cerámica</option>
            <option value="5" <?php echo $obra['id_genero'] == 5 ? 'selected' : ''; ?>>Orfebrería</option>
        </select>

        <button type="submit" name="actualizar">Guardar cambios</button>
    </form>
</body>
</html>
