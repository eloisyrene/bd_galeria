<?php
session_start();
include 'db.php';

if (!isset($_SESSION['id']) || $_SESSION['rol'] !== 'artista') {
    die("Acceso denegado. Inicie sesión como artista para continuar.");
}

if (isset($_POST['enviar'])) {
    $id_artista  = $_SESSION['id'];
    $id_genero   = intval($_POST['id_genero']);
    $nombre_obra = isset($_POST['nombre_obra']) ? mysqli_real_escape_string($conexion, $_POST['nombre_obra']) : 'Sin título';
    $precio      = intval($_POST['precio']);

    $archivo       = $_FILES['foto_obra'];
    $nombre_limpio = str_replace(' ', '_', $nombre_obra);
    $nombreUnico   = uniqid() . "_" . $nombre_limpio . "." . pathinfo($archivo['name'], PATHINFO_EXTENSION);
    $rutaFinal     = "../resources/" . $nombreUnico;

    if (move_uploaded_file($archivo['tmp_name'], $rutaFinal)) {
        $sql = "INSERT INTO obra (id_artista, id_genero, nombre, archivo, status, precio)
                VALUES ('$id_artista', '$id_genero', '$nombre_obra', '$nombreUnico', 'disponible', '$precio')";

        if (mysqli_query($conexion, $sql)) {
            header("Location: ../pages/index.php");
            exit();
        } else {
            echo "Error: " . mysqli_error($conexion);
        }
    } else {
        echo "Error: No se pudo subir el archivo. Revisa que la carpeta 'resources' exista.";
    }
}
?>
