<?php
date_default_timezone_set('America/Mexico_City');

session_start();

require_once '1_conexion_BD.php';
require_once '2_validar_datos.php';

$validador = new validador_de_datos;

$id_sucursal = $_SESSION['id_sucursal_is'];
$validador->entero_pos_mayori_cero($id_sucursal, "id_sucursal");

$nombre_sucursal = $_SESSION['nombre_sucursal_is'];
$validador->texto_longmax_nvacio($nombre_sucursal, "nombre_sucursal");

$nombre_usuario = $_SESSION['nombre_usuario_is'];
$validador->texto_longmax_nvacio($nombre_usuario, "nombre_usuario");

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Buscar Corte - Sucursal <?php echo htmlspecialchars($nombre_sucursal); ?></title>

    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/bootstrap-icons.min.css">
    <link rel="stylesheet" href="css/5_lecaroz_empleado_corte.css?v=<?php echo time(); ?>">
</head>

<body>
    <!-- REPITIENDO LA BARRA DE NAVEGACION DE EMPLEADO CORTE-->
    <nav class="navbar navbar-dark barra-navegacion-lecaroz shadow-sm mb-4 pb-2 pt-2">
        <div class="container-fluid px-4">
            <span class="navbar-brand marca-navegacion mb-0 h1 d-flex align-items-center fw-bold text-white">
                <i class="bi bi-shop me-2"></i> Sucursal <?php echo htmlspecialchars($nombre_sucursal); ?>
            </span>
            <div class="d-flex align-items-center">
                <span class="text-white me-3" style="font-size: 0.9rem;">
                    <i class="bi bi-person-circle me-1"></i>
                    <strong style="color: var(--lecaroz-dorado);"><?php echo htmlspecialchars($nombre_usuario); ?></strong>
                </span>
                <!-- SE AGREGA ESTE BOTON PARA VOLVER A LA PAGINA DEL CORTE, EN LUGAR DEL BOTON DE CERRAR SESION DE LA PAGINA DE EMPLEADO -->
                <a href="5_lecaroz_empleado_corte.php" class="btn btn-sm btn-outline-light rounded-pill px-3 fw-semibold me-2">
                    <i class="bi bi-arrow-left-circle me-1"></i> Volver al Corte Actual
                </a>
            </div>
        </div>
    </nav>

    <div class="container px-4 pb-5">
        <!-- mx-auto SE UTILIZA PARA CENTRAR EL CONTENIDO EN X Y EN Y -->
        <div class="card tarjeta-lecaroz rounded-3 mb-4 p-4 shadow-sm mx-auto" style="max-width: 600px; margin-top: 50px;">
            <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom">
                <h5 class="fw-bold texto-lecaroz-cafe mb-0"><i class="bi bi-search me-2 texto-lecaroz-naranja"></i>BUSCAR CORTE ESPECÍFICO</h5>
            </div>

            <p class="text-muted small mb-4">Selecciona el día, mes, año y el turno exacto del corte que deseas visualizar o editar.</p>

            <!-- ENVIANDO LOS DATOS DEL FORMULARIO POR POST -->
            <form action="8_lecaroz_empleado_corte_pasado.php" method="POST">
                <div class="mb-3">
                    <label class="form-label fw-bold texto-lecaroz-cafe small">FECHA DEL CORTE:</label>
                    <input type="date" name="fecha_buscar" class="form-control form-control-lg entrada-compacta" required value="<?= date('Y-m-d') ?>"><!-- ENVIANDO LA FECHA DEL CORTE SEGUN AL FORMATO DE LA BD -->
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold texto-lecaroz-cafe small">TURNO:</label>
                    <select name="turno_buscar" class="form-select form-select-lg entrada-compacta" required>
                        <option value="matutino">Matutino</option>
                        <option value="vespertino">Vespertino</option>
                    </select>
                </div>

                <button type="submit" class="btn boton-naranja w-100 btn-lg rounded-pill shadow-sm fw-bold">
                    <i class="bi bi-pencil-square me-2"></i> CARGAR CORTE
                </button>
            </form>
        </div>
    </div>

    <script src="js/bootstrap.bundle.min.js"></script>

</body>

</html>