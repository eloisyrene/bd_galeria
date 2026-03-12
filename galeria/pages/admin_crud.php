<?php
// admin_crud.php — se incluye desde admin_panel.php
include '../scripts/db.php';

$artistas    = mysqli_query($conexion, "SELECT id_artista, nombre, apellido, usuario, nacionalidad FROM artista");
$empleados   = mysqli_query($conexion, "SELECT id_empleado, nombre, apellido, puesto, salario FROM empleado");
$compradores = mysqli_query($conexion, "SELECT id_comprador, nombre, usuario FROM comprador");
?>

<div class="crud-section">

    <h2>Gestión de Usuarios</h2>

    <div class="admin-actions">
        <span>Nuevo registro:</span>
        <a href="registro_artista.php" class="btn-new">+ Artista</a>
        <a href="registro_empleado.php" class="btn-new">+ Empleado</a>
        <a href="registro_comprador.php" class="btn-new">+ Comprador</a>
    </div>

    <!-- Artistas -->
    <h3>Artistas</h3>
    <table>
        <thead>
            <tr>
                <th>ID</th><th>Nombre</th><th>Usuario</th><th>Nacionalidad</th><th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($art = mysqli_fetch_assoc($artistas)): ?>
            <tr>
                <td><?php echo htmlspecialchars($art['id_artista']); ?></td>
                <td><?php echo htmlspecialchars($art['nombre'] . " " . $art['apellido']); ?></td>
                <td><?php echo htmlspecialchars($art['usuario']); ?></td>
                <td><?php echo htmlspecialchars($art['nacionalidad']); ?></td>
                <td>
                    <a href="actualizar_artista.php?id=<?php echo $art['id_artista']; ?>" class="btn-update">Actualizar</a>
                    <a href="../scripts/eliminar_usuario.php?id=<?php echo $art['id_artista']; ?>&tipo=artista"
                       class="btn-delete" onclick="return confirm('¿Eliminar este artista?')">Eliminar</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

    <!-- Compradores -->
    <h3>Compradores</h3>
    <table>
        <thead>
            <tr>
                <th>ID</th><th>Nombre</th><th>Usuario</th><th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($com = mysqli_fetch_assoc($compradores)): ?>
            <tr>
                <td><?php echo htmlspecialchars($com['id_comprador']); ?></td>
                <td><?php echo htmlspecialchars($com['nombre']); ?></td>
                <td><?php echo htmlspecialchars($com['usuario']); ?></td>
                <td>
                    <a href="actualizar_comprador.php?id=<?php echo $com['id_comprador']; ?>" class="btn-update">Actualizar</a>
                    <a href="../scripts/eliminar_usuario.php?id=<?php echo $com['id_comprador']; ?>&tipo=comprador"
                       class="btn-delete" onclick="return confirm('¿Eliminar este comprador?')">Eliminar</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

    <!-- Empleados -->
    <h3>Empleados</h3>
    <table>
        <thead>
            <tr>
                <th>ID</th><th>Nombre</th><th>Puesto</th><th>Salario</th><th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($emp = mysqli_fetch_assoc($empleados)): ?>
            <tr>
                <td><?php echo htmlspecialchars($emp['id_empleado']); ?></td>
                <td><?php echo htmlspecialchars($emp['nombre'] . " " . $emp['apellido']); ?></td>
                <td><?php echo htmlspecialchars($emp['puesto']); ?></td>
                <td>$<?php echo number_format($emp['salario'], 2); ?></td>
                <td>
                    <a href="actualizar_empleado.php?id=<?php echo $emp['id_empleado']; ?>" class="btn-update">Actualizar</a>
                    <a href="../scripts/eliminar_usuario.php?id=<?php echo $emp['id_empleado']; ?>&tipo=empleado"
                       class="btn-delete" onclick="return confirm('¿Eliminar este empleado?')">Eliminar</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

</div>
