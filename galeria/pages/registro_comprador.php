<?php
include '../scripts/db.php';

if (isset($_POST['registrar'])) {
    $cedula     = mysqli_real_escape_string($conexion, $_POST['cedula']);
    $nombre     = mysqli_real_escape_string($conexion, $_POST['nombre']);
    $apellido   = mysqli_real_escape_string($conexion, $_POST['apellido']);
    $email      = mysqli_real_escape_string($conexion, $_POST['email']);
    $tel        = mysqli_real_escape_string($conexion, $_POST['telefono']);
    $direc      = mysqli_real_escape_string($conexion, $_POST['direccion']);
    $tcred      = mysqli_real_escape_string($conexion, $_POST['tcredito']);
    $codigo_seg = rand(1000, 9999);
    $user       = mysqli_real_escape_string($conexion, $_POST['usuario']);
    $pass       = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $p1         = mysqli_real_escape_string($conexion, $_POST['p1']);
    $p2         = mysqli_real_escape_string($conexion, $_POST['p2']);
    $p3         = mysqli_real_escape_string($conexion, $_POST['p3']);

    $sql = "INSERT INTO comprador (id_comprador, apellido, nombre, email, telefono, direccion, tcredito, cod_seguridad, usuario, password, p1, p2, p3)
            VALUES ('$cedula', '$apellido', '$nombre', '$email', '$tel', '$direc', '$tcred', '$codigo_seg', '$user', '$pass', '$p1', '$p2', '$p3')";

    if (mysqli_query($conexion, $sql)) {
        echo "<script>alert('Tu código de seguridad es: $codigo_seg. GUÁRDALO BIEN.'); window.location='login.php';</script>";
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
    <title>Registro de Comprador - Galería de Arte</title>
    <link rel="stylesheet" href="../styles/login.css">
    <link rel="stylesheet" href="../styles/style.css">
</head>
<body>
    <div class="form-container">
        <h2>Registro de Comprador</h2>
        <?php if (isset($error)) echo "<p class='error'>$error</p>"; ?>
        <form method="POST">
            <label>Cédula</label>
            <input type="text" name="cedula" placeholder="Cédula de identidad" required>

            <label>Nombre</label>
            <input type="text" name="nombre" placeholder="Nombre" required>

            <label>Apellido</label>
            <input type="text" name="apellido" placeholder="Apellido" required>

            <label>Email</label>
            <input type="email" name="email" placeholder="correo@ejemplo.com" required>

            <label>Teléfono</label>
            <input type="text" name="telefono" placeholder="Número de teléfono" required>

            <label>Dirección</label>
            <input type="text" name="direccion" placeholder="Dirección" required>

            <label>Últimos 4 dígitos de tu tarjeta</label>
            <input type="number" name="tcredito" placeholder="0000" required>

            <label>Usuario</label>
            <input type="text" name="usuario" placeholder="Nombre de usuario" required>

            <label>Contraseña</label>
            <input type="password" name="password" placeholder="Contraseña" required>

            <label>¿Nombre de tu primera mascota?</label>
            <input type="text" name="p1" placeholder="Respuesta" required>

            <label>¿Ciudad de nacimiento?</label>
            <input type="text" name="p2" placeholder="Respuesta" required>

            <label>¿Nombre de tu abuela?</label>
            <input type="text" name="p3" placeholder="Respuesta" required>

            <button type="submit" name="registrar">Registrarse y obtener código</button>
        </form>
        <p>¿Ya tienes cuenta? <a href="login.php">Iniciar sesión</a></p>
    </div>
</body>
</html>
