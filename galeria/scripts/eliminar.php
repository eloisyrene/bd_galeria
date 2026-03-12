<?php
session_start();
include 'db.php';

if (!isset($_SESSION['id']) || $_SESSION['rol'] !== 'artista') {
    die("Acceso denegado.");
}

$id_obra = intval($_GET['id']);

// Obtener el nombre del archivo para borrarlo de la carpeta
$query = "SELECT archivo FROM obra WHERE id_obra = $id_obra";
$resultado = mysqli_query($conexion, $query);
$obra = mysqli_fetch_assoc($resultado);

if ($obra) {
    $rutaArchivo = "../resources/" . $obra['archivo'];

    // Eliminar de la BD
    $sql = "DELETE FROM obra WHERE id_obra = $id_obra";
    if (mysqli_query($conexion, $sql)) {
        // Eliminar el archivo físico si existe
        if (file_exists($rutaArchivo)) {
            unlink($rutaArchivo);
        }
        header("Location: ../pages/index.php");
        exit();
    } else {
        echo "Error al eliminar: " . mysqli_error($conexion);
    }
} else {
    echo "Obra no encontrada.";
}
?>