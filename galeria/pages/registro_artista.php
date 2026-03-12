<?php
include '../scripts/db.php';

if (isset($_POST['registrar'])) {
    $cedula   = mysqli_real_escape_string($conexion, $_POST['cedula']);
    $nombre   = mysqli_real_escape_string($conexion, $_POST['nombre']);
    $apellido = mysqli_real_escape_string($conexion, $_POST['apellido']);
    $email    = mysqli_real_escape_string($conexion, $_POST['email']);
    $tel      = mysqli_real_escape_string($conexion, $_POST['telefono']);
    $nac      = mysqli_real_escape_string($conexion, $_POST['nacionalidad']);
    $fnac     = mysqli_real_escape_string($conexion, $_POST['fecha_nacimiento']);
    $user     = mysqli_real_escape_string($conexion, $_POST['usuario']);
    $pass     = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $foto_nombre  = $_FILES['foto']['name'];
    $foto_temp    = $_FILES['foto']['tmp_name'];
    $ruta_destino = "../resources/perfiles/" . uniqid() . "_" . $foto_nombre;

    if (move_uploaded_file($foto_temp, $ruta_destino)) {
        $sql = "INSERT INTO artista (id_artista, nombre, apellido, email, telefono, nacionalidad, fecha_nacimiento, usuario, password, foto_perfil)
                VALUES ('$cedula', '$nombre', '$apellido', '$email', '$tel', '$nac', '$fnac', '$user', '$pass', '$ruta_destino')";

        if (mysqli_query($conexion, $sql)) {
            header("Location: login.php?success=1");
            exit;
        } else {
            $error = "Error en SQL: " . mysqli_error($conexion);
        }
    } else {
        $error = "Error al subir la foto de perfil.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro de Artista - Galería de Arte</title>
    <link rel="stylesheet" href="../styles/login.css">
    <link rel="stylesheet" href="../styles/style.css">
</head>
<body>
    <div class="form-container">
        <h2>Registro de Artista</h2>
        <?php if (isset($error)) echo "<p class='error'>$error</p>"; ?>
        <form method="POST" enctype="multipart/form-data">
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

            <label>Nacionalidad</label>
            <input type="text" name="nacionalidad" placeholder="Nacionalidad" required>

            <label>Fecha de nacimiento</label>
            <input type="date" name="fecha_nacimiento" required>

            <label>Usuario</label>
            <input type="text" name="usuario" placeholder="Nombre de usuario" required>

            <label>Contraseña</label>
            <input type="password" name="password" placeholder="Contraseña" required>

            <label>Foto de perfil</label>
            <input type="file" name="foto" accept="image/*" required>

            <button type="submit" name="registrar">Crear Cuenta de Artista</button>
        </form>
        <p>¿Ya tienes cuenta? <a href="login.php">Iniciar sesión</a></p>
    </div>
</body>
</html>
