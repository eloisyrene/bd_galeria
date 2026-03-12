<?php
session_start();
include 'db.php';

if (!isset($_SESSION['id']) || $_SESSION['rol'] !== 'comprador') {
    header("Location: ../pages/login.php");
    exit();
}

$id_obra     = intval($_GET['id']);
$id_comprador = $_SESSION['id'];

// Verificar que la obra existe y está disponible
$query = "SELECT o.id_obra, o.nombre, o.precio, o.archivo,
                 CONCAT(a.nombre, ' ', a.apellido) AS artista
          FROM obra o
          JOIN artista a ON o.id_artista = a.id_artista
          WHERE o.id_obra = $id_obra AND o.status = 'disponible'";

$res  = mysqli_query($conexion, $query);
$obra = mysqli_fetch_assoc($res);

if (!$obra) {
    header("Location: ../pages/index.php");
    exit();
}

// Procesar compra
if (isset($_POST['confirmar'])) {
    $precio_venta   = $obra['precio'];
    $iva            = round($precio_venta * 0.16, 2);
    $tarifa_museo   = round($precio_venta * 0.15, 2);
    $total          = round($precio_venta + $iva, 2);
    $fecha          = date('Y-m-d');

    // Registrar venta
    $sql_venta = "INSERT INTO venta (id_obra, id_comprador, precio_venta, IVA, tarifa_museo, total, fecha)
                  VALUES ('$id_obra', '$id_comprador', '$precio_venta', '$iva', '$tarifa_museo', '$total', '$fecha')";

    if (mysqli_query($conexion, $sql_venta)) {
        // Marcar obra como vendida
        mysqli_query($conexion, "UPDATE obra SET status = 'vendida' WHERE id_obra = $id_obra");

        echo "<script>alert('¡Compra realizada con éxito! Total facturado: $" . number_format($total, 2) . "'); window.location='../pages/index.php';</script>";
        exit();
    } else {
        $error = "Error al procesar la compra: " . mysqli_error($conexion);
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Confirmar Compra - Galería de Arte</title>
    <link rel="stylesheet" href="../styles/login.css">
    <link rel="stylesheet" href="../styles/style.css">
</head>
<body>
    <div class="form-container">
        <h2>Confirmar Compra</h2>
        <?php if (isset($error)) echo "<p class='error'>$error</p>"; ?>

        <p style="font-size:15px; color:var(--text); margin-bottom:8px;">
            <strong><?php echo htmlspecialchars($obra['nombre']); ?></strong>
        </p>
        <p style="font-size:13px; color:var(--text-muted); margin-bottom:4px;">
            Artista: <?php echo htmlspecialchars($obra['artista']); ?>
        </p>
        <p style="font-size:18px; color:var(--gold); margin: 16px 0 24px; font-weight:500;">
            $<?php echo number_format($obra['precio'], 2); ?>
            <span style="font-size:11px; color:var(--text-muted); margin-left:8px;">+ IVA 16%</span>
        </p>
        <p style="font-size:12px; color:var(--text-muted); margin-bottom:28px;">
            Total a pagar: <strong style="color:var(--text);">
                $<?php echo number_format($obra['precio'] * 1.16, 2); ?>
            </strong>
        </p>

        <form method="POST">
            <button type="submit" name="confirmar">Confirmar y Pagar</button>
        </form>
        <p><a href="../pages/index.php">← Volver a la Galería</a></p>
    </div>
</body>
</html>
