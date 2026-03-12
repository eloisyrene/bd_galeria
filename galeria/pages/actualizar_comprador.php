<?php
session_start();
include '../scripts/db.php';

if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') {
    header("Location: login.php");
    exit();
}

if (isset($_GET['id'])) {
    $id  = mysqli_real_escape_string($conexion, $_GET['id']);
    $res = mysqli_query($conexion, "SELECT * FROM comprador WHERE id_comprador = '$id'");
    $d   = mysqli_fetch_assoc($res);
    if (!$d) { header("Location: admin_panel.php?view=crud"); exit(); }
}

if (isset($_POST['update'])) {
    $id_ori = $_POST['id_original'];
    $id_n   = mysqli_real_escape_string($conexion, $_POST['id_comprador']);
    $nom    = mysqli_real_escape_string($conexion, $_POST['nombre']);
    $ape    = mysqli_real_escape_string($conexion, $_POST['apellido']);
    $em     = mysqli_real_escape_string($conexion, $_POST['email']);
    $tel    = mysqli_real_escape_string($conexion, $_POST['telefono']);
    $dir    = mysqli_real_escape_string($conexion, $_POST['direccion']);
    $tc     = mysqli_real_escape_string($conexion, $_POST['tcredito']);
    $cs     = mysqli_real_escape_string($conexion, $_POST['cod_seguridad']);
    $us     = mysqli_real_escape_string($conexion, $_POST['usuario']);
    $p1     = mysqli_real_escape_string($conexion, $_POST['p1']);
    $p2     = mysqli_real_escape_string($conexion, $_POST['p2']);
    $p3     = mysqli_real_escape_string($conexion, $_POST['p3']);

    $sql = "UPDATE comprador SET
                id_comprador  = '$id_n',
                nombre        = '$nom',
                apellido      = '$ape',
                email         = '$em',
                telefono      = '$tel',
                direccion     = '$dir',
                tcredito      = '$tc',
                cod_seguridad = '$cs',
                usuario       = '$us',
                p1 = '$p1', p2 = '$p2', p3 = '$p3'
            WHERE id_comprador = '$id_ori'";

    if (mysqli_query($conexion, $sql)) {
        header("Location: admin_panel.php?view=crud&m=1");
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
    <title>Actualizar Comprador - Galería de Arte</title>
    <link rel="stylesheet" href="../styles/login.css">
    <link rel="stylesheet" href="../styles/style.css">
</head>
<body>
    <div class="form-container">
        <h2>Actualizar Comprador</h2>
        <?php if (isset($error)) echo "<p class='error'>$error</p>"; ?>
        <form method="POST">
            <input type="hidden" name="id_original" value="<?php echo htmlspecialchars($d['id_comprador']); ?>">

            <label>ID / Cédula</label>
            <input type="text" name="id_comprador" value="<?php echo htmlspecialchars($d['id_comprador']); ?>">

            <label>Nombre</label>
            <input type="text" name="nombre" value="<?php echo htmlspecialchars($d['nombre']); ?>">

            <label>Apellido</label>
            <input type="text" name="apellido" value="<?php echo htmlspecialchars($d['apellido']); ?>">

            <label>Email</label>
            <input type="email" name="email" value="<?php echo htmlspecialchars($d['email']); ?>">

            <label>Teléfono</label>
            <input type="text" name="telefono" value="<?php echo htmlspecialchars($d['telefono']); ?>">

            <label>Dirección</label>
            <input type="text" name="direccion" value="<?php echo htmlspecialchars($d['direccion']); ?>">

            <label>Tarjeta de Crédito (últimos 4 dígitos)</label>
            <input type="text" name="tcredito" value="<?php echo htmlspecialchars($d['tcredito']); ?>">

            <label>Código de Seguridad</label>
            <input type="text" name="cod_seguridad" value="<?php echo htmlspecialchars($d['cod_seguridad']); ?>">

            <label>Usuario</label>
            <input type="text" name="usuario" value="<?php echo htmlspecialchars($d['usuario']); ?>">

            <label>¿Nombre de tu primera mascota?</label>
            <input type="text" name="p1" value="<?php echo htmlspecialchars($d['p1']); ?>">

            <label>¿Ciudad de nacimiento?</label>
            <input type="text" name="p2" value="<?php echo htmlspecialchars($d['p2']); ?>">

            <label>¿Nombre de tu abuela?</label>
            <input type="text" name="p3" value="<?php echo htmlspecialchars($d['p3']); ?>">

            <div class="form-buttons">
                <button type="submit" name="update">Guardar Cambios</button>
                <a href="admin_panel.php?view=crud" class="btn-cancel">Cancelar</a>
            </div>
        </form>
    </div>
</body>
</html>
