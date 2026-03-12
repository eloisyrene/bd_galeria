<?php
include '../scripts/db.php';

if (isset($_POST['registrar_empleado'])) {
    $id_empleado = mysqli_real_escape_string($conexion, $_POST['id_empleado']);
    $nombre      = mysqli_real_escape_string($conexion, $_POST['nombre']);
    $apellido    = mysqli_real_escape_string($conexion, $_POST['apellido']);
    $telefono    = mysqli_real_escape_string($conexion, $_POST['telefono']);
    $salario     = (float)$_POST['salario'];
    $puesto      = mysqli_real_escape_string($conexion, $_POST['puesto']);
    $usuario     = mysqli_real_escape_string($conexion, $_POST['usuario']);
    $password    = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO empleado (id_empleado, nombre, apellido, telefono, salario, puesto, usuario, password, fecha_registro)
            VALUES ('$id_empleado', '$nombre', '$apellido', '$telefono', '$salario', '$puesto', '$usuario', '$password', NOW())";

    if (mysqli_query($conexion, $sql)) {
        echo "<script>alert('Empleado registrado con éxito'); window.location='login.php';</script>";
        exit;
    } else {
        $error = "Error: " . mysqli_error($conexion);
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro de Empleado - Galería de Arte</title>
    <link rel="stylesheet" href="../styles/login.css">
    <link rel="stylesheet" href="../styles/style.css">
</head>
<body>
    <div class="form-container">
        <h2>Registro de Personal</h2>
        <?php if (isset($error)) echo "<p class='error'>$error</p>"; ?>
        <form method="POST">
            <label>CI / Cédula</label>
            <input type="text" name="id_empleado" placeholder="Cédula de Identidad" required>

            <label>Nombre</label>
            <input type="text" name="nombre" placeholder="Nombre" required>

            <label>Apellido</label>
            <input type="text" name="apellido" placeholder="Apellido" required>

            <label>Teléfono</label>
            <input type="text" name="telefono" placeholder="Teléfono" required>

            <label>Salario Mensual</label>
            <input type="number" step="0.01" name="salario" placeholder="0.00" required>

            <label>Puesto / Rol</label>
            <select name="puesto" required>
                <option value="" disabled selected>Seleccionar puesto</option>
                <option value="vendedor">Vendedor</option>
                <option value="guia">Guía</option>
                <option value="admin">Administrador</option>
            </select>

            <label>Usuario</label>
            <input type="text" name="usuario" placeholder="Nombre de usuario" required>

            <label>Contraseña</label>
            <input type="password" name="password" placeholder="Contraseña" required>

            <button type="submit" name="registrar_empleado">Registrar Empleado</button>
        </form>
        <p><a href="login.php">← Volver al Login</a></p>
    </div>
</body>
</html>
