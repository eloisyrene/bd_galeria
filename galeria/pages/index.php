<?php
session_start();
include '../scripts/db.php';

// =============================================
// 1. LÓGICA DE FILTRADO DINÁMICO (solo comprador)
// =============================================
$where = " WHERE 1=1 ";

if (isset($_SESSION['rol']) && $_SESSION['rol'] === 'comprador') {
    if (!empty($_GET['fecha'])) {
        $f = mysqli_real_escape_string($conexion, $_GET['fecha']);
        $where .= " AND DATE(o.fecha_publicacion) = '$f'";
    }
    if (!empty($_GET['precio_max'])) {
        $p = (int)$_GET['precio_max'];
        $where .= " AND o.precio <= $p";
    }
    if (!empty($_GET['artista'])) {
        $art = (int)$_GET['artista'];
        $where .= " AND o.id_artista = $art";
    }
}

// =============================================
// 2. CONSULTA PRINCIPAL CON JOINs Y FILTROS
// =============================================
$query = "SELECT o.id_obra, o.nombre, o.archivo, o.precio,
                 g.nombre AS genero,
                 CONCAT(a.nombre, ' ', a.apellido) AS artista
          FROM obra o
          JOIN genero g ON o.id_genero = g.ID
          JOIN artista a ON o.id_artista = a.id_artista
          $where
          ORDER BY o.fecha_publicacion DESC";

$resultado = mysqli_query($conexion, $query);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel de la Galería - Galería de Arte</title>
    <link rel="stylesheet" href="../styles/style.css">
</head>
<body>

    <a href="login.php" class="btn-logout">Cerrar Sesión</a>

    <!-- ========== FORMULARIO SUBIR OBRA (solo artistas) ========== -->
    <?php if (isset($_SESSION['rol']) && $_SESSION['rol'] === 'artista'): ?>
    <form action="../scripts/subir.php" method="POST" enctype="multipart/form-data">
        <h2>Subir nueva obra</h2>
        <input type="file" name="foto_obra" required>
        <label>Nombre de la obra:</label>
        <input type="text" name="nombre_obra" placeholder="Título de la obra" required>
        <label>Precio de la obra:</label>
        <input type="number" name="precio" placeholder="Precio de la obra" required>
        <label>Género de la obra:</label>
        <select name="id_genero" required>
            <option value="" disabled selected>Género</option>
            <option value="1">Pintura</option>
            <option value="2">Escultura</option>
            <option value="3">Fotografía</option>
            <option value="4">Cerámica</option>
            <option value="5">Orfebrería</option>
        </select>
        <button type="submit" name="enviar">Publicar Imagen</button>
    </form>
    <?php endif; ?>

    <!-- ========== FILTROS (solo compradores) ========== -->
    <?php if (isset($_SESSION['rol']) && $_SESSION['rol'] === 'comprador'): ?>
    <form method="GET" class="filter-section">
        <div>
            <label>Fecha:</label>
            <input type="date" name="fecha" value="<?php echo htmlspecialchars($_GET['fecha'] ?? ''); ?>">
        </div>
        <div>
            <label>Precio Máx:</label>
            <input type="number" name="precio_max" placeholder="Ej: 500" value="<?php echo htmlspecialchars($_GET['precio_max'] ?? ''); ?>">
        </div>
        <div>
            <label>Artista:</label>
            <select name="artista">
                <option value="">Todos</option>
                <?php
                $res_art = mysqli_query($conexion, "SELECT id_artista, CONCAT(nombre, ' ', apellido) AS nombre_completo FROM artista");
                while ($a = mysqli_fetch_assoc($res_art)) {
                    $sel = (isset($_GET['artista']) && $_GET['artista'] == $a['id_artista']) ? 'selected' : '';
                    echo "<option value='{$a['id_artista']}' $sel>" . htmlspecialchars($a['nombre_completo']) . "</option>";
                }
                ?>
            </select>
        </div>
        <button type="submit" class="btn-filtrar">Aplicar Filtros</button>
        <a href="index.php" class="btn-limpiar">Limpiar</a>
    </form>
    <?php endif; ?>

    <!-- ========== GALERÍA ========== -->
    <div class="galeria-container">
        <?php
        if (mysqli_num_rows($resultado) > 0):
            while ($fila = mysqli_fetch_assoc($resultado)):
                $id_obra      = $fila['id_obra'];
                $titulo       = $fila['nombre'];
                $nombreImagen = $fila['archivo'];
                $precio       = $fila['precio'];
                $genero       = $fila['genero'];
                $artista      = $fila['artista'];
                $rutaCompleta = "../resources/" . $nombreImagen;

                if (empty($nombreImagen) || !file_exists($rutaCompleta)) {
                    mysqli_query($conexion, "DELETE FROM obra WHERE id_obra = $id_obra");
                    continue;
                }
        ?>
                <div class="foto-card">
                    <img src="<?php echo $rutaCompleta; ?>" alt="<?php echo htmlspecialchars($titulo); ?>">
                    <div class="foto-info">
                        <p class="foto-titulo"><?php echo htmlspecialchars($titulo); ?></p>
                        <p class="foto-artista"><?php echo htmlspecialchars($artista); ?></p>
                        <p class="foto-precio">$<?php echo number_format($precio, 2); ?></p>
                        <p class="foto-genero"><?php echo htmlspecialchars($genero); ?></p>

                        <div class="foto-acciones">
                            <?php if (isset($_SESSION['rol']) && $_SESSION['rol'] === 'artista'): ?>
                                <a href="editar.php?id=<?php echo $id_obra; ?>" class="btn-editar">Editar</a>
                                <a href="../scripts/eliminar.php?id=<?php echo $id_obra; ?>"
                                   class="btn-eliminar"
                                   onclick="return confirm('¿Seguro que deseas eliminar esta obra?')">Eliminar</a>

                            <?php elseif (isset($_SESSION['rol']) && $_SESSION['rol'] === 'comprador'): ?>
                                <a href="../scripts/comprar.php?id=<?php echo $id_obra; ?>" class="btn-comprar">Comprar</a>

                            <?php else: ?>
                                <span class="msg-login">Inicia sesión para adquirir</span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
        <?php
            endwhile;
        else:
            echo "<p class='sin-resultados'>No hay obras que coincidan con la búsqueda.</p>";
        endif;
        ?>
    </div>

</body>
</html>