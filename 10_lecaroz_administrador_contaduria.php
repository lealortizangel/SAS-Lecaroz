<?php
date_default_timezone_set('America/Mexico_City');
session_start();

require_once '1_conexion_BD.php';
require_once '2_validar_datos.php';

$validador = new validador_de_datos;

// Variables de sesión
$id_sucursal = $_SESSION['id_sucursal_is'] ?? 1; // Ajustar según tu sesión
$nombre_sucursal = $_SESSION['nombre_sucursal_is'] ?? 'San Isidro Ixhuatepec';
$nombre_usuario = $_SESSION['nombre_usuario_is'] ?? 'Administrador / Contador';
$tipo_usuario = $_SESSION['rol_is'] ?? 'admin';

// =========================================================================
// RECEPCIÓN DE FILTROS POR GET (Por defecto cargan la fecha actual)
// =========================================================================
$fecha_corte = $_GET['fecha_corte'] ?? date('Y-m-d');
$turno_corte = $_GET['turno_corte'] ?? 'matutino';

// Semana para bolillos (Por defecto los últimos 7 días)
$fecha_inicio_semana = $_GET['fecha_inicio'] ?? date('Y-m-d', strtotime('-6 days'));
$fecha_fin_semana = $_GET['fecha_fin'] ?? date('Y-m-d');

// Mes para resumen financiero (Por defecto el mes actual)
$mes_financiero = $_GET['mes_financiero'] ?? date('Y-m');

// =========================================================================
// 1. CONSULTA: RESUMEN DEL CORTE ESPECÍFICO (EL RECUADRO DEL EMPLEADO)
// =========================================================================
$sql_corte = "SELECT * FROM lecaroz_cortes_5 WHERE DATE(fecha) = :fecha AND turno = :turno AND id_sucursal_historico = :id_sucursal LIMIT 1";
$stmt = $conexion_bd->prepare($sql_corte);
$stmt->bindParam(':fecha', $fecha_corte);
$stmt->bindParam(':turno', $turno_corte);
$stmt->bindParam(':id_sucursal', $id_sucursal);
$stmt->execute();
$corte_actual = $stmt->fetch(PDO::FETCH_ASSOC);

// =========================================================================
// 2. CONSULTA: CONTROL DE BOLILLOS SEMANAL
// =========================================================================
// Extraemos solo los panes cuyo nombre incluya 'Bolillo' dentro del rango de fechas
$sql_bolillos = "SELECT DATE(c.fecha) as dia, c.turno, SUM(cp.cantidad_comprado) as total_piezas, 
                 SUM(cp.cantidad_comprado * cp.precio_compra_proveedor_historico) as total_pagar
                 FROM lecaroz_cortes_5 c
                 JOIN lecaroz_cortes_productos_10 cp ON c.id_corte = cp.id_corte
                 JOIN lecaroz_catalogo_productos_6 p ON cp.id_producto = p.id_producto
                 WHERE p.nombre LIKE '%Bolillo%' AND c.id_sucursal_historico = :id_sucursal
                 AND DATE(c.fecha) BETWEEN :inicio AND :fin
                 GROUP BY DATE(c.fecha), c.turno
                 ORDER BY DATE(c.fecha) ASC, c.turno ASC";
$stmt_bol = $conexion_bd->prepare($sql_bolillos);
$stmt_bol->bindParam(':id_sucursal', $id_sucursal);
$stmt_bol->bindParam(':inicio', $fecha_inicio_semana);
$stmt_bol->bindParam(':fin', $fecha_fin_semana);
$stmt_bol->execute();
$historial_bolillos = $stmt_bol->fetchAll(PDO::FETCH_ASSOC);

// =========================================================================
// 3. CONSULTA: CONTROL DE BOLSAS (Últimos 7 días contando hoy)
// =========================================================================
$sql_bolsas = "SELECT DATE(c.fecha) as dia, 
               SUM(cp.cantidad_encuentro) as encuentro, SUM(cp.cantidad_ingreso) as ingreso, 
               SUM(cp.cantidad_dejo) as dejo, SUM(cp.cantidad_vendida) as vendidas, 
               SUM(cp.cantidad_vendida * cp.precio_venta_publico_historico) as dinero_generado
               FROM lecaroz_cortes_5 c
               JOIN lecaroz_cortes_productos_10 cp ON c.id_corte = cp.id_corte
               JOIN lecaroz_catalogo_productos_6 p ON cp.id_producto = p.id_producto
               JOIN lecaroz_catalogo_tipos_productos_8 tp ON p.id_tipo_producto = tp.id_tipo_producto
               WHERE tp.id_categoria_producto = 5 AND c.id_sucursal_historico = :id_sucursal
               AND DATE(c.fecha) >= DATE_SUB(CURDATE(), INTERVAL 6 DAY)
               GROUP BY DATE(c.fecha)
               ORDER BY DATE(c.fecha) DESC";
$stmt_bolsas = $conexion_bd->prepare($sql_bolsas);
$stmt_bolsas->bindParam(':id_sucursal', $id_sucursal);
$stmt_bolsas->execute();
$historial_bolsas = $stmt_bolsas->fetchAll(PDO::FETCH_ASSOC);

// =========================================================================
// 4. CONSULTA: RESUMEN FINANCIERO MENSUAL (Pérdidas y Ganancias)
// =========================================================================
// Totales del mes
$sql_mes = "SELECT SUM(monto_pan_blanco + monto_pan_comprado + monto_bolsa_vendida + monto_abarrotes_vendidos) as ingresos_brutos,
            SUM(monto_gasto) as total_gastos, SUM(monto_merma) as total_mermas
            FROM lecaroz_cortes_5
            WHERE DATE_FORMAT(fecha, '%Y-%m') = :mes AND id_sucursal_historico = :id_sucursal";
$stmt_mes = $conexion_bd->prepare($sql_mes);
$stmt_mes->bindParam(':mes', $mes_financiero);
$stmt_mes->bindParam(':id_sucursal', $id_sucursal);
$stmt_mes->execute();
$totales_mes = $stmt_mes->fetch(PDO::FETCH_ASSOC);

// Desglose de Gastos en Efectivo del Mes
$sql_gastos_detalle = "SELECT tg.nombre AS concepto, SUM(gd.monto) as total_gasto
                       FROM lecaroz_gastos_dinero_11 gd
                       JOIN lecaroz_cortes_5 c ON gd.id_corte = c.id_corte
                       JOIN lecaroz_catalogo_tipos_gastos_14 tg ON gd.id_tipo_gasto = tg.id_tipo_gasto
                       WHERE DATE_FORMAT(c.fecha, '%Y-%m') = :mes AND c.id_sucursal_historico = :id_sucursal
                       GROUP BY tg.nombre ORDER BY total_gasto DESC";
$stmt_gastos = $conexion_bd->prepare($sql_gastos_detalle);
$stmt_gastos->bindParam(':mes', $mes_financiero);
$stmt_gastos->bindParam(':id_sucursal', $id_sucursal);
$stmt_gastos->execute();
$desglose_gastos = $stmt_gastos->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Financiero Contador - SAS Lecaroz</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/bootstrap-icons.min.css">
    <link rel="stylesheet" href="css/5_lecaroz_empleado_corte.css">
</head>

<body>

    <!-- BARRA DE NAVEGACIÓN -->
    <nav class="navbar navbar-dark barra-navegacion-lecaroz shadow-sm mb-4 pb-2 pt-2">
        <div class="container-fluid px-4">
            <span class="navbar-brand marca-navegacion mb-0 h1 d-flex align-items-center fw-bold text-white">
                <i class="bi bi-graph-up-arrow me-2"></i> Dashboard Contador - Sucursal <?= htmlspecialchars($nombre_sucursal) ?>
            </span>
            <div class="d-flex align-items-center">
                <span class="text-white me-3" style="font-size: 0.9rem;">
                    <i class="bi bi-person-circle me-1"></i> <strong style="color: var(--lecaroz-dorado);"><?= htmlspecialchars($nombre_usuario) ?></strong>
                </span>
                <a href="5_lecaroz_empleado_corte.php" class="btn btn-sm btn-outline-light rounded-pill px-3 fw-semibold">Regresar</a>
            </div>
        </div>
    </nav>

    <div class="container-fluid px-4 pb-5">

        <!-- PANEL DE FILTROS SUPERIOR -->
        <div class="card tarjeta-lecaroz rounded-3 mb-4 p-3 shadow-sm">
            <form method="GET" action="" class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label class="form-label fw-bold texto-lecaroz-cafe small mb-1">Corte a consultar (Día):</label>
                    <input type="date" name="fecha_corte" class="form-control form-control-sm entrada-compacta" value="<?= htmlspecialchars($fecha_corte) ?>" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-bold texto-lecaroz-cafe small mb-1">Turno:</label>
                    <select name="turno_corte" class="form-select form-select-sm entrada-compacta">
                        <option value="matutino" <?= $turno_corte == 'matutino' ? 'selected' : '' ?>>Matutino</option>
                        <option value="vespertino" <?= $turno_corte == 'vespertino' ? 'selected' : '' ?>>Vespertino</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-bold texto-lecaroz-cafe small mb-1">Semana Bolillos (Inicio a Fin):</label>
                    <div class="input-group input-group-sm">
                        <input type="date" name="fecha_inicio" class="form-control entrada-compacta" value="<?= htmlspecialchars($fecha_inicio_semana) ?>" required>
                        <span class="input-group-text">a</span>
                        <input type="date" name="fecha_fin" class="form-control entrada-compacta" value="<?= htmlspecialchars($fecha_fin_semana) ?>" required>
                    </div>
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-bold texto-lecaroz-cafe small mb-1">Mes Financiero:</label>
                    <input type="month" name="mes_financiero" class="form-control form-control-sm entrada-compacta" value="<?= htmlspecialchars($mes_financiero) ?>" required>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn boton-naranja btn-sm w-100 fw-bold rounded-pill shadow-sm"><i class="bi bi-funnel-fill me-1"></i> APLICAR FILTROS</button>
                </div>
            </form>
        </div>

        <div class="row g-4">

            <!-- ========================================================= -->
            <!-- 1. RESUMEN DEL CORTE (Recuadro exacto solicitado) -->
            <!-- ========================================================= -->
            <div class="col-lg-5">
                <div class="card tarjeta-lecaroz rounded-3 h-100">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center mb-1 pb-2 border-bottom">
                            <h6 class="fw-bold texto-lecaroz-cafe mb-0"><i class="bi bi-calculator me-2 texto-lecaroz-naranja"></i>RESUMEN DEL CORTE (TOTALES)</h6>
                            <a href="7_lecaroz_empleado_corte_seleccionar_corte.php" class="btn btn-sm boton-contorno-lecaroz rounded-pill px-3">
                                <i class="bi bi-clock-history me-1"></i> VER CORTES PASADOS
                            </a>
                        </div>

                        <?php if ($corte_actual): ?>
                            <div class="row g-3 mt-1">
                                <!-- COLUMNA ENTRADAS (+) -->
                                <div class="col-6 border-end">
                                    <h6 class="text-success text-center fw-bold mb-3 bg-success bg-opacity-10 rounded-pill py-1"><small><i class="bi bi-plus-circle me-1"></i>ENTRADAS</small></h6>

                                    <label class="form-label texto-lecaroz-cafe fw-semibold mb-1" style="font-size: 0.72rem;">PAN ENCONTRADO</label>
                                    <input type="number" class="form-control texto-lecaroz-naranja form-control-sm mb-2 bg-light border-0 fw-bold" readonly value="<?= $corte_actual['monto_pan_encuentro'] ?>">

                                    <label class="form-label texto-lecaroz-cafe fw-semibold mb-1" style="font-size: 0.72rem;">PAN BLANCO COMPRADO</label>
                                    <input type="number" class="form-control texto-lecaroz-naranja form-control-sm mb-2 bg-light border-0 fw-bold" readonly value="<?= $corte_actual['monto_pan_blanco'] ?>">

                                    <label class="form-label texto-lecaroz-cafe fw-semibold mb-1" style="font-size: 0.72rem;">PAN COMPRADO</label>
                                    <input type="number" class="form-control texto-lecaroz-naranja form-control-sm mb-2 bg-light border-0 fw-bold" readonly value="<?= $corte_actual['monto_pan_comprado'] ?>">

                                    <label class="form-label texto-lecaroz-cafe fw-semibold mb-1" style="font-size: 0.72rem;">FONDO INICIAL</label>
                                    <input type="number" class="form-control form-control-sm mb-2 rounded-2 entrada-compacta texto-lecaroz-naranja fw-bold" readonly value="<?= $corte_actual['fondo_inicial'] ?>">

                                    <label class="form-label texto-lecaroz-cafe fw-semibold mb-1" style="font-size: 0.72rem;">BOLSAS VENDIDAS</label>
                                    <input type="number" class="form-control texto-lecaroz-naranja form-control-sm mb-2 bg-light border-0 fw-bold" readonly value="<?= $corte_actual['monto_bolsa_vendida'] ?>">

                                    <label class="form-label texto-lecaroz-cafe fw-semibold mb-1" style="font-size: 0.72rem;">ABARROTES VENDIDOS</label>
                                    <input type="number" class="form-control texto-lecaroz-naranja form-control-sm mb-2 bg-light border-0 fw-bold" readonly value="<?= $corte_actual['monto_abarrotes_vendidos'] ?>">

                                    <label class="form-label texto-lecaroz-cafe fw-semibold mb-1" style="font-size: 0.72rem;">PAGO DE FIADOS (ABONOS)</label>
                                    <input type="number" class="form-control texto-lecaroz-naranja form-control-sm mb-2 bg-light border-0 fw-bold" readonly value="<?= $corte_actual['monto_pago_fiado'] ?>">
                                </div>

                                <!-- COLUMNA SALIDAS (-) -->
                                <div class="col-6">
                                    <h6 class="text-center text-danger fw-bold mb-3 bg-danger bg-opacity-10 rounded-pill py-1"><small><i class="bi bi-dash-circle me-1"></i>SALIDAS</small></h6>

                                    <label class="form-label texto-lecaroz-cafe fw-semibold mb-1" style="font-size: 0.72rem;">DEVOLUCIONES Y MERMAS</label>
                                    <input type="number" class="form-control texto-lecaroz-naranja form-control-sm mb-2 bg-light border-0 fw-bold" readonly value="<?= $corte_actual['monto_merma'] ?>">

                                    <label class="form-label texto-lecaroz-cafe fw-semibold mb-1" style="font-size: 0.72rem;">GASTOS</label>
                                    <input type="number" class="form-control texto-lecaroz-naranja form-control-sm mb-2 bg-light border-0 fw-bold" readonly value="<?= $corte_actual['monto_gasto'] ?>">

                                    <label class="form-label texto-lecaroz-cafe fw-semibold mb-1" style="font-size: 0.72rem;">PAN DEJADO</label>
                                    <input type="number" class="form-control texto-lecaroz-naranja form-control-sm mb-2 bg-light border-0 fw-bold" readonly value="<?= $corte_actual['monto_pan_dejo'] ?>">

                                    <label class="form-label texto-lecaroz-cafe fw-semibold mb-1" style="font-size: 0.72rem;">FONDO FINAL</label>
                                    <input type="number" class="form-control form-control-sm mb-2 rounded-2 texto-lecaroz-naranja entrada-compacta fw-bold" readonly value="<?= $corte_actual['fondo_final'] ?>">

                                    <label class="form-label texto-lecaroz-cafe fw-semibold mb-1" style="font-size: 0.72rem;">COBRO CON TARJETA</label>
                                    <input type="number" class="form-control texto-lecaroz-naranja form-control-sm mb-2 bg-light border-0 fw-bold" readonly value="<?= $corte_actual['monto_cobro_tarjeta'] ?>">

                                    <label class="form-label texto-lecaroz-cafe fw-semibold mb-1" style="font-size: 0.72rem;">PAGOS PENDIENTES (FIADOS)</label>
                                    <input type="number" class="form-control texto-lecaroz-naranja form-control-sm mb-2 bg-light border-0 fw-bold" readonly value="<?= $corte_actual['monto_fiado'] ?>">
                                </div>
                            </div>

                            <!-- CAJA DE EFECTIVO -->
                            <div class="d-flex flex-column gap-3 mt-3 p-3 rounded-3 border" style="background-color: #faf7f2;">
                                <div class="px-1">
                                    <label class="form-label text-success d-block text-center fw-bold mb-1" style="font-size: 0.7rem;"> $ EFECTIVO A ENTREGAR</label>
                                    <input type="number" class="form-control form-control-lg fw-bold text-center entrada-compacta caja-total-positiva shadow-sm" readonly value="<?= $corte_actual['efectivo'] ?>">
                                </div>
                            </div>
                        <?php else: ?>
                            <div class="alert alert-warning mt-3 text-center small fw-bold">
                                <i class="bi bi-info-circle me-1"></i> No se encontró un corte para la fecha y turno indicados.
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="col-lg-7">
                <!-- ========================================================= -->
                <!-- 2. CONTROL SEMANAL DE BOLILLOS PARA PAGO AL PROVEEDOR -->
                <!-- ========================================================= -->
                <div class="card tarjeta-lecaroz rounded-3 mb-4 shadow-sm">
                    <div class="card-body p-4">
                        <h6 class="fw-bold texto-lecaroz-cafe mb-3 pb-2 border-bottom"><i class="bi bi-truck me-2 texto-lecaroz-naranja"></i>CONTROL DE BOLILLOS (PAGO A PROVEEDORES)</h6>
                        <div class="table-responsive">
                            <table class="table table-sm table-hover text-center tabla-lecaroz" style="font-size: 0.85rem;">
                                <thead>
                                    <tr>
                                        <th>FECHA</th>
                                        <th>TURNO</th>
                                        <th>PZS RECIBIDAS</th>
                                        <th>TOTAL A PAGAR AL PROVEEDOR</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $gran_total_bolillos = 0;
                                    $gran_total_pago = 0;
                                    if (count($historial_bolillos) > 0):
                                        foreach ($historial_bolillos as $bolillo):
                                            $gran_total_bolillos += $bolillo['total_piezas'];
                                            $gran_total_pago += $bolillo['total_pagar'];
                                    ?>
                                            <tr>
                                                <td class="fw-semibold"><?= htmlspecialchars($bolillo['dia']) ?></td>
                                                <td class="text-uppercase"><?= htmlspecialchars($bolillo['turno']) ?></td>
                                                <td><?= number_format($bolillo['total_piezas']) ?> pzs</td>
                                                <td class="fw-bold texto-lecaroz-cafe">$<?= number_format($bolillo['total_pagar'], 2) ?></td>
                                            </tr>
                                        <?php endforeach;
                                    else: ?>
                                        <tr>
                                            <td colspan="4" class="text-muted py-3">No hay registros de bolillos en la semana seleccionada.</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                                <tfoot>
                                    <tr class="table-secondary fw-bold text-uppercase" style="background-color: #e9ecef; color: #495057;">
                                        <td colspan="2" class="text-end">TOTALES DEL PERIODO SELECCIONADO:</td>
                                        <td class="text-primary"><?= number_format($gran_total_bolillos) ?> pzs</td>
                                        <td class="texto-lecaroz-naranja fs-6">$<?= number_format($gran_total_pago, 2) ?></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- ========================================================= -->
                <!-- 3. CONTROL DE BOLSAS DE LOS ÚLTIMOS 7 DÍAS -->
                <!-- ========================================================= -->
                <div class="card tarjeta-lecaroz rounded-3 shadow-sm">
                    <div class="card-body p-4">
                        <h6 class="fw-bold texto-lecaroz-cafe mb-3 pb-2 border-bottom"><i class="bi bi-bag-check me-2 texto-lecaroz-naranja"></i>CONTROL DE BOLSAS (ÚLTIMOS 7 DÍAS)</h6>
                        <div class="table-responsive">
                            <table class="table table-sm table-hover text-center tabla-lecaroz" style="font-size: 0.85rem;">
                                <thead>
                                    <tr>
                                        <th>FECHA</th>
                                        <th>ENCUENTRO</th>
                                        <th>INGRESO</th>
                                        <th>DEJO</th>
                                        <th>VENDIDAS</th>
                                        <th>DINERO GENERADO</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $sum_ven = 0;
                                    $sum_din = 0;
                                    if (count($historial_bolsas) > 0):
                                        foreach ($historial_bolsas as $bolsa):
                                            $sum_ven += $bolsa['vendidas'];
                                            $sum_din += $bolsa['dinero_generado'];
                                    ?>
                                            <tr>
                                                <td class="fw-semibold"><?= htmlspecialchars($bolsa['dia']) ?></td>
                                                <td><?= number_format($bolsa['encuentro']) ?></td>
                                                <td><?= number_format($bolsa['ingreso']) ?></td>
                                                <td><?= number_format($bolsa['dejo']) ?></td>
                                                <td class="fw-bold text-primary"><?= number_format($bolsa['vendidas']) ?></td>
                                                <td class="fw-bold text-success">$<?= number_format($bolsa['dinero_generado'], 2) ?></td>
                                            </tr>
                                        <?php endforeach;
                                    else: ?>
                                        <tr>
                                            <td colspan="6" class="text-muted py-3">No hay registros de bolsas en los últimos 7 días.</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                                <tfoot>
                                    <tr class="table-secondary fw-bold text-uppercase" style="background-color: #e9ecef; color: #495057;">
                                        <td colspan="4" class="text-end">ACUMULADO 7 DÍAS:</td>
                                        <td class="text-primary"><?= number_format($sum_ven) ?> pzs</td>
                                        <td class="texto-lecaroz-naranja fs-6">$<?= number_format($sum_din, 2) ?></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ========================================================= -->
        <!-- 4. RESUMEN FINANCIERO MENSUAL DETALLADO -->
        <!-- ========================================================= -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="card tarjeta-lecaroz rounded-3 shadow-sm border-0">
                    <div class="card-body p-4">
                        <h5 class="fw-bold texto-lecaroz-cafe mb-4 pb-2 border-bottom"><i class="bi bi-bar-chart-line me-2 texto-lecaroz-naranja"></i>ANÁLISIS FINANCIERO MENSUAL (<?= htmlspecialchars($mes_financiero) ?>)</h5>

                        <?php
                        $ingresos = $totales_mes['ingresos_brutos'] ?? 0;
                        $gastos = $totales_mes['total_gastos'] ?? 0;
                        $mermas = $totales_mes['total_mermas'] ?? 0;
                        $total_egresos = $gastos + $mermas;
                        $utilidad = $ingresos - $total_egresos;
                        ?>

                        <div class="row g-4 text-center">
                            <!-- INGRESOS BRUTOS -->
                            <div class="col-md-4">
                                <div class="p-4 rounded-4 shadow-sm border" style="background-color: #f8fbfa; border-color: #d1e7dd !important;">
                                    <h6 class="fw-bold text-success mb-2">VENTAS BRUTAS GENERADAS</h6>
                                    <h3 class="fw-bold text-success mb-0">$<?= number_format($ingresos, 2) ?></h3>
                                    <small class="text-muted">Total de ventas antes de gastos</small>
                                </div>
                            </div>

                            <!-- EGRESOS / PÉRDIDAS -->
                            <div class="col-md-4">
                                <div class="p-4 rounded-4 shadow-sm border" style="background-color: #fcf0f0; border-color: #f5c6cb !important;">
                                    <h6 class="fw-bold text-danger mb-2">PÉRDIDAS Y GASTOS TOTALES</h6>
                                    <h3 class="fw-bold text-danger mb-0">$<?= number_format($total_egresos, 2) ?></h3>
                                    <small class="text-muted">Incluye mermas y salidas de caja</small>
                                </div>
                            </div>

                            <!-- UTILIDAD NETA -->
                            <div class="col-md-4">
                                <div class="p-4 rounded-4 shadow-sm border" style="background-color: #fdfbf7; border-color: var(--lecaroz-dorado) !important;">
                                    <h6 class="fw-bold texto-lecaroz-cafe mb-2">UTILIDAD OPERATIVA</h6>
                                    <h3 class="fw-bold mb-0 <?= $utilidad >= 0 ? 'texto-lecaroz-naranja' : 'text-danger' ?>">
                                        $<?= number_format($utilidad, 2) ?>
                                    </h3>
                                    <small class="text-muted">Dinero real a favor del mes</small>
                                </div>
                            </div>
                        </div>

                        <!-- DESGLOSE DETALLADO DE HACIA DÓNDE VA EL DINERO -->
                        <div class="row mt-5">
                            <div class="col-md-6">
                                <h6 class="fw-bold texto-lecaroz-cafe mb-3 pb-2 border-bottom"><i class="bi bi-zoom-in me-2 text-danger"></i>¿En qué se está gastando el dinero? (Desglose de Gastos)</h6>
                                <table class="table table-sm table-hover align-middle tabla-lecaroz" style="font-size: 0.85rem;">
                                    <thead>
                                        <tr>
                                            <th>CONCEPTO DE GASTO</th>
                                            <th class="text-end">MONTO PERDIDO</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (count($desglose_gastos) > 0):
                                            foreach ($desglose_gastos as $gasto): ?>
                                                <tr>
                                                    <td class="fw-semibold"><?= htmlspecialchars($gasto['concepto']) ?></td>
                                                    <td class="text-end fw-bold text-danger">$<?= number_format($gasto['total_gasto'], 2) ?></td>
                                                </tr>
                                            <?php endforeach;
                                        else: ?>
                                            <tr>
                                                <td colspan="2" class="text-center text-muted py-2">No se han registrado gastos en este mes.</td>
                                            </tr>
                                        <?php endif; ?>
                                        <tr class="table-secondary">
                                            <td class="fw-bold text-end">TOTAL GASTOS EFECTIVO:</td>
                                            <td class="text-end fw-bold text-danger fs-6">$<?= number_format($gastos, 2) ?></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="col-md-6">
                                <h6 class="fw-bold texto-lecaroz-cafe mb-3 pb-2 border-bottom"><i class="bi bi-trash-fill me-2 text-danger"></i>Impacto por Devoluciones y Mermas</h6>
                                <div class="d-flex align-items-center justify-content-between p-3 rounded-3 mt-2 border" style="background-color: #fdfbf7;">
                                    <div>
                                        <h6 class="mb-0 fw-bold texto-lecaroz-cafe">Total Perdido por Mermas de Pan</h6>
                                        <small class="text-muted">Valor de venta del pan que no se vendió</small>
                                    </div>
                                    <h4 class="mb-0 fw-bold text-danger">$<?= number_format($mermas, 2) ?></h4>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>

    </div>

    <script src="js/bootstrap.bundle.min.js"></script>
</body>

</html>