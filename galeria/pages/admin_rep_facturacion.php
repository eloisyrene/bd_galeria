<?php
include '../scripts/db.php';

$fecha_inicio = $_POST['desde'] ?? date('Y-m-01');
$fecha_fin    = $_POST['hasta'] ?? date('Y-m-d');

$query = "SELECT
            COUNT(id_venta)       AS total_facturas,
            SUM(precio_venta)     AS subtotal,
            SUM(IVA)              AS total_iva,
            SUM(tarifa_museo)     AS total_ganancia_museo,
            SUM(total)            AS gran_total
          FROM venta
          WHERE fecha BETWEEN '$fecha_inicio' AND '$fecha_fin'";

$res                = mysqli_query($conexion, $query);
$datos              = mysqli_fetch_assoc($res);
$numero_de_facturas = $datos['total_facturas'] ?? 0;
?>

<div class="reporte-container">

    <h2>Resumen de Facturación</h2>

    <form method="POST" class="filter-bar">
        <span>Periodo:</span>
        <input type="date" name="desde" value="<?php echo $fecha_inicio; ?>">
        <input type="date" name="hasta" value="<?php echo $fecha_fin; ?>">
        <button type="submit">Actualizar</button>
    </form>

    <div class="kpi-grid">
        <div class="kpi-card highlight">
            <h3>Facturas Emitidas</h3>
            <p class="number"><?php echo $numero_de_facturas; ?></p>
            <span>Documentos en el periodo</span>
        </div>
        <div class="kpi-card">
            <h3>Recaudación Bruta</h3>
            <p class="number">$<?php echo number_format($datos['gran_total'] ?? 0, 2); ?></p>
            <span>Total cobrado a clientes</span>
        </div>
        <div class="kpi-card highlight">
            <h3>Comisión Museo</h3>
            <p class="number">$<?php echo number_format($datos['total_ganancia_museo'] ?? 0, 2); ?></p>
            <span>Ganancia neta (15%)</span>
        </div>
    </div>

    <h3>Desglose de Facturas</h3>
    <table class="admin-table">
        <thead>
            <tr>
                <th>Nro. Factura</th>
                <th>Fecha</th>
                <th>Monto Obra</th>
                <th>IVA (16%)</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $detalle = mysqli_query($conexion, "SELECT * FROM venta WHERE fecha BETWEEN '$fecha_inicio' AND '$fecha_fin' ORDER BY id_venta DESC");
            if (mysqli_num_rows($detalle) > 0):
                while ($v = mysqli_fetch_assoc($detalle)):
            ?>
                <tr>
                    <td>#<?php echo $v['id_venta']; ?></td>
                    <td><?php echo date("d/m/Y", strtotime($v['fecha'])); ?></td>
                    <td>$<?php echo number_format($v['precio_venta'], 2); ?></td>
                    <td>$<?php echo number_format($v['IVA'], 2); ?></td>
                    <td><strong>$<?php echo number_format($v['total'], 2); ?></strong></td>
                </tr>
            <?php
                endwhile;
            else:
            ?>
                <tr>
                    <td colspan="5" style="text-align:center; color:var(--text-muted); font-style:italic; padding:32px;">
                        No hay facturas en este periodo.
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

</div>
