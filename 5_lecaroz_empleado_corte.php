<?php
//INDICA LA ZONA HORARIA DE CDMX PARA QUE LA FUNCION date() MUESTRE LA HORA CORRECTA
date_default_timezone_set('America/Mexico_City');

session_start(); // INICIA SESIÓN PARA USAR DATOS DEL USUARIO EN OTRAS PÁGINAS

require_once '1_conexion_BD.php'; // CREA LA CONEXIÓN A LA BASE DE DATOS Y VERIFICA SI ES CORRECTA O NO, SE USA UNA VEZ
require_once '2_validar_datos.php'; // VERIFICA QUE LOS DATOS SEAN CORRECTOS ANTES DE INGRESAR A LA BD USA POO

// CREANDO OBJETO PARA VALIDAR
$validador = new validador_de_datos;

// GUARDANDO LAS VARIABLES DE SESIÓN DEL USUARIO Y SUCURSAL
$id_sucursal = $_SESSION['id_sucursal_is'];
$validador->entero_pos_mayori_cero($id_sucursal, "id_sucursal"); //VALIDANDO VALOR

$id_usuario = $_SESSION['id_usuario_is'];
$validador->entero_pos_mayori_cero($id_usuario, "id_usuario");

$nombre_sucursal = $_SESSION['nombre_sucursal_is'];
$validador->texto_longmax_nvacio($nombre_sucursal, "nombre_sucursal");

$nombre_usuario = $_SESSION['nombre_usuario_is'];
$validador->texto_longmax_nvacio($nombre_usuario, "nombre_usuario");

$tipo_usuario = $_SESSION['rol_is'];
$validador->texto_longmax_nvacio($tipo_usuario, "tipo_usuario");

//VARIABLES DE AJUSTE RAPIDO
$fondo_inicial = (int) 300;
$fondo_final = (int) 300;

?>

<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
  <title>Corte de Turno - Sucursal <?php echo htmlspecialchars($nombre_sucursal); ?></title>

  <link rel="stylesheet" href="css/bootstrap.min.css">
  <link rel="stylesheet" href="css/bootstrap-icons.min.css">
  <link rel="stylesheet" href="css/5_lecaroz_empleado_corte.css?v=<?php echo time(); ?>">
</head>

<body>

  <!-- navbar ES UNA BARRA DE NAVEGACIÓN FLEXIBLE, navbar-dark UN ESTILO DE CONSTRASTE OSCURO A LA BARRA DE NAVEGACIÓN PERO USANDO EL ESTILO DE MI CSS, shadow-sm AGREGA UNA SOMBRA SUAVE A LA BARRA DE NAVEGACIÓN, padding bottom y padding top AGREGAN ESPACIO DENTRO DE LA NAV -->
  <nav class="navbar navbar-dark barra-navegacion-lecaroz shadow-sm mb-4 pb-2 pt-2">
    <!-- container-fluid ES UN CONTENEDOR QUE SE ADAPTA AL TAMAÑO DE LA PANTALLA -->
    <div class="container-fluid px-4">
      <!-- navbar-brand ES ESPECIAL PARA COLOCAR NOMBRES DE LA EMPRESA, marca-navegacion ES UNA CLASE PARA ESTILIZAR LA MARCA DE LA BARRA DE NAVEGACIÓN, h1 APLICA EL TAMAÑO VISUAL DE UN TEXTO H1 -->
      <span class="navbar-brand marca-navegacion mb-0 h1 d-flex align-items-center fw-bold text-white">
        <i class="bi bi-shop me-2"></i> Sucursal <?php echo htmlspecialchars($nombre_sucursal); ?> - Corte Actual
      </span>

      <div class="d-flex align-items-center">
        <!-- me-3 AGREGA UN MARGEN DERECHO DE 3 UNIDADES 1rem o 16px -->
        <span class="text-white me-3" style="font-size: 0.9rem;">
          <i class="bi bi-person-circle me-1"></i>
          <strong style="color: var(--lecaroz-dorado);"><?php echo htmlspecialchars($nombre_usuario); ?></strong>
        </span>
        <a href="3_iniciar_sesion.php" class="btn btn-sm btn-outline-light rounded-pill px-3 fw-semibold">Cerrar Sesión</a>
        <!-- <a href="https://rosybrown-cormorant-666911.hostingersite.com/" class="btn btn-sm btn-outline-light rounded-pill px-3 fw-semibold">Cerrar Sesión</a> -->
      </div>

    </div>
  </nav>

  <div class="container-fluid px-4 pb-5">
    <form action="5_lecaroz_empleado_corte.php" method="POST" id="formularioCorte">

      <!-- DIV DE FECHA, TURNO Y BOTONES RÁPIDOS DE CATÁLOGOS (MODALES) -->

      <!-- card ES UNA CLASE DE BOOTSTRAP PARA CREAR UNA TARJETA PERO LO PERSONALIZO CON tarjeta-lecaroz -->
      <div class="card tarjeta-lecaroz rounded-3 mb-4 p-3">
        <!-- row GENERA UNA FILA DE ELEMENTOS, g3 (gutter) GENERA UNA SEPARACIÓN ENTRE LOS ELEMENTOS, justify-content-between DISTRIBUYE LOS ELEMENTOS DE IZQ A DER -->
        <div class="row g-3 align-items-center justify-content-between">

          <!-- PRIMER CAJON DEL CORTE-->
          <!-- col-md-auto CUANDO LAS PANTALLAS SON >= QUE 768px SE ADAPTA EN AUTOMATICO A LA PANTALLA SEGUN SU CONTENIDO INTERIOR, Y CUANDO SON < 768px SE COLOCA AL 100%,flex-wrap SI LOS ITEMS NO TIENEN ESPACIO SE APILAN DEBAJO EVITANDO DESBORDAMIENTO -->
          <div class="col-md-auto d-flex align-items-center flex-wrap gap-3">
            <h5 class="texto-lecaroz-cafe mb-0 fw-bold"><i class="bi bi-receipt-cutoff me-2"></i>CORTE DE CAJA</h5>

            <!-- input-group ES UNA CLASE DE BOOTSTRAP PARA CREAR UN GRUPO DE ELEMENTOS, EN ESTE CASO UN INPUT Y UN SPAN -->
            <div class="input-group input-group-sm" style="width: 170px;">
              <span class="input-group-text texto-lecaroz-cafe fw-bold border-end-0" style="background-color: var(--lecaroz-trigo); border-color: #D6CDC4;"><i class="bi bi-calendar3"></i></span>
              <!-- ps-0 ELIMINA EL PADDING (ESPACIADO) IZQUIERDO -->
              <input type="date" name="fecha" aria-label="Fecha del corte" class="form-control border-start-0 ps-0 fw-semibold" style="border-color: #D6CDC4;" required readonly value="<?php echo date('Y-m-d'); ?>">
            </div>

            <div class="input-group input-group-sm" style="width: 170px;">
              <span class="input-group-text texto-lecaroz-cafe fw-bold border-end-0" style="background-color: var(--lecaroz-trigo); border-color: #D6CDC4;"><i class="bi bi-clock-history"></i></span>

              <?php
              // CONSULTANDO EL ULTIMO CORTE GENERADO POR EL AUTOINCREMENT, PARA AUTOMATIZAR EL TURNO DE CADA CORTE (EVITAR ERRORES)
              $sql = "SELECT turno FROM lecaroz_cortes_5 ORDER BY id_corte DESC LIMIT 1";
              $consulta_sql = $conexion_bd->prepare($sql);
              $consulta_sql->execute();
              $ultimo_corte = $consulta_sql->fetch(PDO::FETCH_ASSOC);

              //SI NO ESTA VACIO
              if ($ultimo_corte) {

                if ($ultimo_corte['turno'] === 'matutino') {
                  $turno_siguiente = 2; //VESPERTINO
                } else {
                  $turno_siguiente = 1; //MATUTINO
                }
              }
              ?>

              <!-- INPUT OCULTO QUE ENVIARÁ EL DATO AL PHP 6_lecaroz_empleado_corte.php PARA LA CONSULTA (BACKEND) -->
              <input type="hidden" name="turno" value="<?php echo $turno_siguiente === 1 ? 'matutino' : 'vespertino'; ?>">

              <!-- SELECT VISUAL (sin el atributo name), EL DISABLED EVITA QUE SE ENVIE EL DATO POR POST -->
              <select class="form-select border-start-0 ps-0 fw-semibold" disabled style="border-color: #D6CDC4;" required readonly>
                <option value="matutino" <?php echo $turno_siguiente === 1 ? 'selected' : ''; ?>>Matutino</option>
                <option value="vespertino" <?php echo $turno_siguiente === 2 ? 'selected' : ''; ?>>Vespertino</option>
              </select>
            </div>

          </div>

          <!-- BOTONES PARA AGREGAR ELEMENTOS A LOS CATÁLOGOS DE LA BD (MODALES) -->
          <!-- MODAL PARA AGREGAR UN NUEVO PRODUCTO -->
          <div class="col-md-auto d-flex flex-wrap gap-2">

            <?php if ($tipo_usuario == 'superadmin'): ?>
              <button type="button" class="btn btn-sm boton-contorno-lecaroz rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#modalNuevoProducto">
                <i class="bi bi-box-seam me-1"></i> + PRODUCTO
              </button>
            <?php endif; ?>

            <?php if ($tipo_usuario == 'superadmin'): ?>
              <!-- MODAL PARA AGREGAR UNA NUEVA CARACTERISTICA AUXILIAR DE LOS PRODUCTOS EN SUS CATALOGOS -->
              <button type="button" class="btn btn-sm boton-contorno-lecaroz rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#modalAuxiliaresCatalogo">
                <i class="bi bi-gear me-1"></i> + (CATEGORÍA / PROVEEDOR / TIPO) DE PRODUCTO
              </button>
            <?php endif; ?>

            <!-- MODAL PARA AGREGAR UN NUEVO CLIENTE -->
            <button type="button" class="btn btn-sm boton-contorno-lecaroz rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#modalNuevoCliente">
              <i class="bi bi-person-plus me-1"></i> + CLIENTE
            </button>

            <!-- MODAL PARA AGREGAR UN NUEVO GASTO -->
            <button type="button" class="btn btn-sm boton-contorno-lecaroz rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#modalNuevoGasto">
              <i class="bi bi-tags me-1"></i> + CONCEPTO GASTO
            </button>

            <!-- MODAL PARA VER EL CATÁLOGO CON FOTOGRAFIAS DE LOS PANES -->
            <button type="button" class="btn btn-sm boton-contorno-lecaroz rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#modalCatalogoVisual">
              <i class="bi bi-images me-1 text-primary"></i> VER CATÁLOGO VISUAL
            </button>

            <!-- BOTÓN PARA IR A LA PÁGINA DEL HISTORIAL DE CORTES -->
            <a href="7_lecaroz_empleado_corte_seleccionar_corte.php" class="btn btn-sm boton-contorno-lecaroz rounded-pill px-3">
              <i class="bi bi-clock-history me-1"></i> VER Y/O EDITAR CORTES PASADOS
            </a>

            <?php if ($tipo_usuario == 'superadmin'): ?>
              <!--BOTÓN PARA ABRIR MODAL DE EDICIÓN Y BAJAS -->
              <button type="button" class="btn btn-sm boton-contorno-lecaroz rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#modalEditarCatalogo">
                <i class="bi bi-pencil-square me-1"></i> EDITAR PRODUCTOS, CLIENTES Y GASTOS
              </button>
            <?php endif; ?>

          </div>
        </div>
      </div>

      <!-- TARJETA DEL FORMULARIO TIPO ACORDEON DEL CORTE -->
      <div class="card tarjeta-lecaroz rounded-3 mb-4">
        <div class="card-body p-4">

          <!-- border-bottom GENERA UNA LINEA DELAGADA PARA SEPARAR LOS ELEMENTOS -->
          <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">

            <div>
              <h6 class="fw-bold mb-0 texto-lecaroz-cafe"><i class="bi bi-journal-text me-2 texto-lecaroz-naranja"></i>DESGLOSE DETALLADO DE LAS OPERACIONES DEL CORTE</h6>
              <!-- <p class="text-muted mb-0" style="font-size: 0.8rem;">Todos los totales calculan automáticamente el resumen financiero del turno.</p> -->
            </div>

          </div>

          <!-- GENERANDO EL ACORDEON COLAPSABLE Y LIMPIANDO SU ESTILO PARA USAR EL DE MI CSS-->
          <div class="accordion accordion-flush" id="acordeonDesglose">

            <!-- PAN QUE ENCUENTRO AL INICIAR EL TURNO -->
            <div class="accordion-item">
              <h2 class="accordion-header" id="encabezadoEncuentro">
                <!-- AL DAR CLICK JS LE QUITA EL collapsed A LA ETIQUETA -->
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#colapsoEncuentro">🧺 PAN ENCONTRADO AL INICIAR EL TURNO</button>
              </h2>
              <!-- INICIA COLAPSADO (SIN CLICK) Y parent VINCULA EL ACORDEON CON EL PADRE -->
              <div id="colapsoEncuentro" class="accordion-collapse collapse" data-bs-parent="#acordeonDesglose">
                <div class="accordion-body bg-white">
                  <!-- CREA UNA TABLA USANDO EL ESTILO DE MI CSS -->
                  <table class="table table-sm table-hover align-middle mb-1 text-center tabla-lecaroz" style="font-size: 0.85rem;">

                    <thead>
                      <tr>
                        <th width="70%">TIPO DE PAN</th>
                        <th width="10%">CANTIDAD</th>
                        <th width="10%">PRECIO VENTA</th>
                        <th width="10%">SUBTOTAL</th>
                      </tr>
                    </thead>

                    <?php
                    // OBTENIENDO EL ID DEL ULTIMO CORTE
                    $sql_corte = "SELECT id_corte FROM lecaroz_cortes_5 ORDER BY id_corte DESC LIMIT 1";
                    $consulta_corte = $conexion_bd->prepare($sql_corte);
                    $consulta_corte->execute();
                    $ultimo_corte = $consulta_corte->fetch(PDO::FETCH_ASSOC);

                    //INICIALIZANDO ARREGLO
                    $panes_encuentro = [];

                    //SI HAY CORTE
                    if ($ultimo_corte) {
                      // SE PIDEN LOS PANES QUE SE DEJARON EN EL CORTE ANTERIOR
                      $id_corte_anterior = $ultimo_corte['id_corte'];
                      $validador->entero_pos_mayori_cero($id_corte_anterior, "id_corte_anterior");

                      //SE USA LEFT JOIN POR QUE PUEDE QUE SE AGREGUE UN PRODUCTO QUE NO EXISTE EN EL CORTE ANTERIOR EN UN MODAL
                      //LEFT JOIN SI NO EXISTE EN AMBAS TABLAS EN ESE PARAMETRO REGRESA NULLOS
                      $sql_panes_encuentro = "SELECT 
                      IFNULL(c.cantidad_dejo, 0) AS cantidad_dejo,
                      p.id_producto,
                      p.nombre AS nombre,
                      p.precio_venta_publico AS precio,
                      t.nombre AS nombre_tipo_producto,
                      prov.nombre AS proveedor
                      FROM lecaroz_catalogo_productos_6 p
                      LEFT JOIN lecaroz_cortes_productos_10 c ON p.id_producto = c.id_producto AND c.id_corte = :id_corte
                      JOIN lecaroz_catalogo_tipos_productos_8 t ON p.id_tipo_producto = t.id_tipo_producto
                      JOIN lecaroz_catalogo_categorias_productos_7 cat ON t.id_categoria_producto = cat.id_categoria_producto
                      JOIN lecaroz_catalogo_proveedores_productos_9 prov ON t.id_proveedor_producto = prov.id_proveedor_producto
                      WHERE (t.id_categoria_producto = 1 OR t.id_categoria_producto = 2 OR t.id_categoria_producto = 3) AND (p.estado = 'activo') AND (t.estado = 'activo') AND (prov.estado = 'activo') AND (cat.estado = 'activo')
                      ORDER BY prov.nombre ASC, t.nombre ASC, p.nombre ASC";

                      $consulta_panes = $conexion_bd->prepare($sql_panes_encuentro);
                      $consulta_panes->bindParam(':id_corte', $id_corte_anterior, PDO::PARAM_INT);
                      $consulta_panes->execute();
                      $panes_encuentro = $consulta_panes->fetchAll(PDO::FETCH_ASSOC);
                    }

                    $subtotalSuma = 0; //INICIALIZANDO VARIABLE PARA SUMAR LOS SUBTOTALES DE CADA FILA DE PAN ENCUENTRO
                    $proveedor_actual = ""; // VARIABLE PARA LLEVAR EL "RASTRO" DEL PROVEEDOR
                    ?>

                    <!-- CALCULANDO SUBTOTAL Y IMPRIMIENDO PROVEEDORES -->
                    <tbody id="cuerpo_encuentro">
                      <?php foreach ($panes_encuentro as $pan):
                        $subtotal = $pan['cantidad_dejo'] * $pan['precio']; // CALCULO DEL SUBTOTAL 

                        // VERIFICA SI EL PROVEEDOR CAMBIÓ PARA IMPRIMIR EL SEPARADOR, DADO QUE SE ORDENO POR PROVEEDOR
                        if ($proveedor_actual !== $pan['proveedor']):
                          $proveedor_actual = $pan['proveedor']; // ACTUALIZA LA VARIABLE QUE LLEVA EL RASTRO DEL PROOVEDOR
                      ?>
                          <!-- FILA SEPARADORA DE PROVEEDOR, SOLO SI CAMBIO EL PROVEEDOR-->
                          <tr class="table-secondary">
                            <td colspan="4" class="fw-bold text-uppercase py-2" style="background-color: #e9ecef; color: #495057;">
                              <i class="bi bi-box-seam me-2"></i> Proveedor: <?= htmlspecialchars($proveedor_actual) ?>
                            </td>
                          </tr>
                        <?php endif; ?>

                        <!-- FILA DEL PRODUCTO ORDENADO ALFABETICAMENTE SEGUN LA CONSULTA EN PHP-->
                        <tr>
                          <td>
                            <input type="text" name="input_producto[]" class="form-control form-control-sm border-0 fw-semibold bg-light" value="#<?= $pan['id_producto'] ?> - <?= htmlspecialchars($pan['nombre']) ?> - <?= htmlspecialchars($pan['nombre_tipo_producto']) ?>" readonly>
                          </td>

                          <td>
                            <!-- ONINPUT ESPERA QUE EL USUARIO MODIFIQUE EL INPUT PARA RECALCULAR EL SUBTOTAL-->
                            <!-- data-id SE ENVIA PARA SER USADO POR EL INVENTARIO DE ABARROTES Y PANES-->
                            <input type="number" step="1" name="encuentro_cant[]" class="form-control form-control-sm text-center rounded-2 shadow-none entrada-compacta" value="<?= $pan['cantidad_dejo'] ?>" min="0" oninput="calcularSubtotalTotal(this)" data-id="<?= $pan['id_producto'] ?>" required>
                          </td>

                          <td>
                            <input type="number" name="encuentro_precio[]" class="form-control form-control-sm text-center border-0 fw-semibold bg-light" value="<?= $pan['precio'] ?>" readonly>
                          </td>

                          <td>
                            <input type="number" name="encuentro_total[]" class="form-control form-control-sm text-center border-0 fw-bold texto-lecaroz-cafe bg-light" value="<?= $subtotal ?>" readonly>
                          </td>
                        </tr>

                        <?php $subtotalSuma += $subtotal; //SUMANDO TODOS LOS SUBTOTALES
                        ?>
                      <?php endforeach; ?>
                    </tbody>

                  </table>

                  <!-- COLOCANDO EL TOTAL DE PANES QUE ENCUENTRO -->
                  <div class="d-flex justify-content-end align-items-center mt-3 pt-2 border-top">

                    <!-- BOTÓN PARA CERRAR EL ACORDEÓN DESDE ABAJO, EVITA SCROLL HACIA ARRIBA -->
                    <button type="button" class="btn btn-sm btn-outline-secondary btn-subir-acordeon me-2" data-bs-toggle="collapse" data-bs-target="#colapsoEncuentro">
                      <i class="bi bi-chevron-up me-1"></i> CERRAR SECCIÓN
                    </button>

                    <!-- rounded-pill BORDES REDONDEADOS TIPO CAPSULA-->
                    <div class="d-flex align-items-center px-3 py-1 rounded-pill" style="background-color: var(--lecaroz-trigo);">
                      <span class="fw-bold texto-lecaroz-cafe me-2" style="font-size: 0.85rem;">$ TOTAL:</span>
                      <input type="number" id="input_directo_pan_encuentro" class="form-control form-control-sm fw-bold texto-lecaroz-naranja text-end" style="width: 110px;" min="0" placeholder="" readonly required value="<?= $subtotalSuma ?>">
                    </div>

                  </div>
                </div>
              </div>
            </div>

            <?php
            // CONSULTA PARA OBTENER LOS PANES BLANCOS COMPRADOS EN EL TURNO, ORDENADOS POR PROVEEDOR Y NOMBRE DEL PRODUCTO
            $sql_panes_blancos = "SELECT
            p.id_producto,
            p.nombre,
            p.precio_venta_publico AS precio,
            p.precio_compra_proveedor AS precio_compra,
            prov.nombre AS proveedor
            FROM lecaroz_catalogo_productos_6 p
            JOIN lecaroz_catalogo_tipos_productos_8 t ON p.id_tipo_producto = t.id_tipo_producto
            JOIN lecaroz_catalogo_categorias_productos_7 cat ON t.id_categoria_producto = cat.id_categoria_producto
            JOIN lecaroz_catalogo_proveedores_productos_9 prov ON t.id_proveedor_producto = prov.id_proveedor_producto
            WHERE (t.id_categoria_producto = 2) AND (p.estado = 'activo') AND (t.estado = 'activo') AND (prov.estado = 'activo') AND (cat.estado = 'activo')
            ORDER BY prov.nombre ASC, t.nombre ASC, p.nombre ASC";

            $consulta_blancos = $conexion_bd->prepare($sql_panes_blancos);
            $consulta_blancos->execute();
            $panes_blancos = $consulta_blancos->fetchAll(PDO::FETCH_ASSOC);

            ?>

            <!-- PAN BLANCO COMPRADO EN EL TURNO-->
            <!-- mt-2 SE USA PARA AGREGAR MARGEN SUPERIOR -->
            <div class="accordion-item mt-2">
              <h2 class="accordion-header" id="encabezadoBlanco">
                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#colapsoBlanco">🥖 PAN BLANCO COMPRADO EN EL TURNO</button>
              </h2>

              <div id="colapsoBlanco" class="accordion-collapse collapse" data-bs-parent="#acordeonDesglose">
                <div class="accordion-body bg-white">

                  <table class="table table-sm table-hover align-middle mb-1 text-center tabla-lecaroz" style="font-size: 0.85rem;">
                    <thead>
                      <tr>
                        <th width="70%">TIPO DE PAN</th>
                        <th width="10%">CANTIDAD</th>
                        <th width="10%">PRECIO VENTA</th>
                        <th width="10%">SUBTOTAL</th>
                      </tr>
                    </thead>

                    <tbody id="cuerpo_blanco">
                      <?php
                      $proveedor_actual_blanco = ""; // BUSCANDO CAMBIOS EN EL PROVEEDOR PARA IMPRIMIR LA FILA SEPARADORA
                      foreach ($panes_blancos as $pan):
                        if ($proveedor_actual_blanco !== $pan['proveedor']):
                          $proveedor_actual_blanco = $pan['proveedor'];
                      ?>
                          <!-- FILA SEPARADORA DE PROVEEDOR -->
                          <tr class="table-secondary">
                            <td colspan="4" class="fw-bold text-uppercase py-2  text-center px-3" style="background-color: #e9ecef; color: #495057;">
                              <i class="bi bi-box-seam me-2"></i> Proveedor: <?= htmlspecialchars($proveedor_actual_blanco) ?>
                            </td>
                          </tr>
                        <?php endif; ?>

                        <!-- FILA NORMAL DEL PRODUCTO -->
                        <tr>

                          <td>
                            <!-- INPUT OCULTO PARA ENVIAR EL ID DEL PRODUCTO AL GUARDAR EL FORMULARIO -->
                            <input type="hidden" name="blanco_id_producto[]" value="<?= $pan['id_producto'] ?>">
                            <!-- INPUT VISIBLE DE SOLO LECTURA -->
                            <input type="text" name="blanco_input_producto[]" class="form-control form-control-sm border-0 fw-semibold bg-light" value="#<?= $pan['id_producto'] ?> - <?= htmlspecialchars($pan['nombre']) ?>" readonly>
                          </td>

                          <td>
                            <!-- data-id SE ENVIA PARA SER USADO POR EL INVENTARIO DE ABARROTES Y PANES-->
                            <input type="number" step="1" name="blanco_pz_caja[]" class="form-control form-control-sm text-center rounded-2 shadow-none entrada-compacta" min="0" oninput="calcularSubtotalTotalBlanco(this)" data-precio-compra="<?= $pan['precio_compra'] ?>" data-id="<?= $pan['id_producto'] ?>" value="0" required>
                          </td>

                          <td>
                            <input type="number" name="blanco_precio[]" class="form-control form-control-sm text-center border-0 fw-semibold bg-light" value="<?= $pan['precio'] ?>" readonly>
                          </td>

                          <td>
                            <input type="number" name="blanco_total_dinero[]" class="form-control form-control-sm text-center border-0 fw-bold texto-lecaroz-cafe bg-light" readonly>
                          </td>
                        </tr>

                      <?php endforeach; ?>
                    </tbody>
                  </table>

                  <!-- TOTAL PAN BLANCO -->
                  <div class="d-flex justify-content-end align-items-center mt-3 pt-2 border-top">

                    <!-- BOTÓN PARA CERRAR EL ACORDEÓN DESDE ABAJO, EVITA SCROLL HACIA ARRIBA -->
                    <button type="button" class="btn btn-sm btn-outline-secondary btn-subir-acordeon me-2" data-bs-toggle="collapse" data-bs-target="#colapsoBlanco">
                      <i class="bi bi-chevron-up me-1"></i> CERRAR SECCIÓN
                    </button>

                    <div class="d-flex align-items-center px-3 py-1 rounded-pill" style="background-color: var(--lecaroz-trigo);">
                      <span class="fw-bold texto-lecaroz-cafe me-2" style="font-size: 0.85rem;">$ TOTAL:</span>
                      <input type="number" name="suma_pan_blanco" id="suma_pan_blanco" class="form-control form-control-sm fw-bold texto-lecaroz-naranja text-end" style="width: 90px;" value="" readonly required>
                    </div>
                  </div>

                </div>
              </div>
            </div>

            <?php
            //CONSULTA PARA EL PAN COMPRADO EN EL TURNO, ORDENADOS POR PROVEEDOR Y NOMBRE DEL PRODUCTO

            //INICIALIZANDO ARREGLO
            $panes_comprados = [];

            $sql_panes_comprados = "SELECT 
                      p.id_producto, 
                      p.nombre AS nombre,
                      p.precio_venta_publico AS precio,
                      t.id_tipo_producto,
                      t.nombre AS nombre_tipo_producto,
                      prov.nombre AS proveedor,
                      cat.nombre AS categoria
                      FROM lecaroz_catalogo_productos_6 p
                      JOIN lecaroz_catalogo_tipos_productos_8 t ON p.id_tipo_producto = t.id_tipo_producto
                      JOIN lecaroz_catalogo_categorias_productos_7 cat ON t.id_categoria_producto = cat.id_categoria_producto
                      JOIN lecaroz_catalogo_proveedores_productos_9 prov ON t.id_proveedor_producto = prov.id_proveedor_producto
                      WHERE (t.id_categoria_producto = 1 OR t.id_categoria_producto = 3) 
                      AND (p.estado = 'activo') AND (t.estado = 'activo') AND (prov.estado = 'activo') AND (cat.estado = 'activo')
                      ORDER BY prov.nombre ASC, t.nombre ASC, p.nombre ASC";

            $consulta_panes = $conexion_bd->prepare($sql_panes_comprados);
            $consulta_panes->execute();
            $panes_comprados = $consulta_panes->fetchAll(PDO::FETCH_ASSOC);

            ?>

            <!-- PAN COMPRADO A LECAROZ Y OTROS PROVEEDORES -->
            <div class="accordion-item mt-2">

              <h2 class="accordion-header" id="encabezadoComprado">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#colapsoComprado">🥐 PAN COMPRADO EN EL TURNO</button>
              </h2>

              <div id="colapsoComprado" class="accordion-collapse collapse" data-bs-parent="#acordeonDesglose">
                <div class="accordion-body bg-white">
                  <table class="table table-sm table-hover align-middle mb-1 text-center tabla-lecaroz" style="font-size: 0.85rem;">
                    <thead>
                      <tr>
                        <th width="70%">TIPO DE PAN</th>
                        <th width="10%">CANTIDAD</th>
                        <th width="10%">PRECIO VENTA</th>
                        <th width="10%">SUBTOTAL</th>
                      </tr>
                    </thead>
                    <tbody id="cuerpo_comprado">
                      <?php
                      $proveedor_actual_comprado = ""; //BUSCANDO CAMBIOS DE PROVEEDOR
                      foreach ($panes_comprados as $pan):

                        // VERIFICA SI EL PROVEEDOR CAMBIÓ PARA IMPRIMIR EL SEPARADOR
                        if ($proveedor_actual_comprado !== $pan['proveedor']):
                          $proveedor_actual_comprado = $pan['proveedor'];
                      ?>
                          <!-- FILA SEPARADORA DE PROVEEDOR -->
                          <tr class="table-secondary">
                            <td colspan="4" class="fw-bold text-uppercase py-2 text-center px-3" style="background-color: #e9ecef; color: #495057;">
                              <i class="bi bi-box-seam me-2"></i> Proveedor: <?= htmlspecialchars($proveedor_actual_comprado) ?>
                            </td>
                          </tr>
                        <?php endif; ?>

                        <!-- FILA DEL PRODUCTO -->
                        <tr>

                          <td>
                            <!-- INPUT OCULTO: GUARDA EL ID DEL PRODUCTO -->
                            <input type="hidden" name="comprado_prod_id[]" value="<?= $pan['id_producto'] ?>">
                            <input type="text" name="comprado_input_producto[]" class="form-control form-control-sm border-0 fw-semibold bg-light" value="#<?= $pan['id_producto'] ?> - <?= htmlspecialchars($pan['nombre']) ?> - <?= htmlspecialchars($pan['nombre_tipo_producto']) ?>" readonly>
                          </td>

                          <td>
                            <!-- data-id SE ENVIA PARA SER USADO POR EL INVENTARIO DE ABARROTES Y PANES-->
                            <input type="number" step="1" name="comprado_cant[]" class="form-control form-control-sm text-center rounded-2 shadow-none entrada-compacta" value="0" min="0" oninput="calcularSubtotalTotalComprado(this)" data-id="<?= $pan['id_producto'] ?>" required>
                          </td>

                          <td>
                            <input type="number" name="comprado_precio[]" class="form-control form-control-sm text-center border-0 fw-semibold bg-light" value="<?= $pan['precio'] ?>" readonly>
                          </td>

                          <td>
                            <input type="number" name="comprado_total[]" class="form-control form-control-sm text-center border-0 fw-bold texto-lecaroz-cafe bg-light" value="0" readonly>
                          </td>

                        </tr>

                      <?php endforeach; ?>
                    </tbody>
                  </table>

                  <!-- TOTAL PAN COMPRADO -->
                  <div class="d-flex justify-content-end align-items-center mt-3 pt-2 border-top">

                    <!-- BOTÓN PARA CERRAR EL ACORDEÓN DESDE ABAJO, EVITA SCROLL HACIA ARRIBA -->
                    <button type="button" class="btn btn-sm btn-outline-secondary btn-subir-acordeon me-2" data-bs-toggle="collapse" data-bs-target="#colapsoComprado">
                      <i class="bi bi-chevron-up me-1"></i> CERRAR SECCIÓN
                    </button>

                    <div class="d-flex align-items-center px-3 py-1 rounded-pill" style="background-color: var(--lecaroz-trigo);">
                      <span class="fw-bold texto-lecaroz-cafe me-2" style="font-size: 0.85rem;">$ TOTAL:</span>
                      <input type="number" name="suma_pan_comprado" id="suma_pan_comprado" class="form-control form-control-sm fw-bold texto-lecaroz-naranja text-end" style="width: 90px;" value="0" readonly required>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <?php
            // CONSULTA PARA PAN DEJADO AL CIERRE
            $sql_panes_dejo = "SELECT 
              p.id_producto, 
              p.nombre AS nombre,
              p.precio_venta_publico AS precio,
              t.nombre AS nombre_tipo_producto,
              prov.nombre AS proveedor
              FROM lecaroz_catalogo_productos_6 p
              JOIN lecaroz_catalogo_tipos_productos_8 t ON p.id_tipo_producto = t.id_tipo_producto
              JOIN lecaroz_catalogo_categorias_productos_7 cat ON t.id_categoria_producto = cat.id_categoria_producto
              JOIN lecaroz_catalogo_proveedores_productos_9 prov ON t.id_proveedor_producto = prov.id_proveedor_producto
              WHERE (t.id_categoria_producto = 1 OR t.id_categoria_producto = 2 OR t.id_categoria_producto = 3) 
              AND (p.estado = 'activo') AND (t.estado = 'activo') AND (prov.estado = 'activo') AND (cat.estado = 'activo')
              ORDER BY prov.nombre ASC, t.nombre ASC, p.nombre ASC";

            $consulta_dejo = $conexion_bd->prepare($sql_panes_dejo);
            $consulta_dejo->execute();
            $panes_dejo = $consulta_dejo->fetchAll(PDO::FETCH_ASSOC);

            $proveedor_actual_dejo = "";
            ?>

            <!-- PAN QUE DEJO AL CIERRE DEL TURNO -->
            <div class="accordion-item mt-2">

              <h2 class="accordion-header" id="encabezadoDejo">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#colapsoDejo">🍞 PAN DEJADO AL CIERRE DEL TURNO</button>
              </h2>

              <div id="colapsoDejo" class="accordion-collapse collapse" data-bs-parent="#acordeonDesglose">
                <div class="accordion-body bg-white">
                  <table class="table table-sm table-hover align-middle mb-1 text-center tabla-lecaroz" style="font-size: 0.85rem;">

                    <thead>
                      <tr>
                        <th width="70%" class="text-center px-3">TIPO DE PAN</th>
                        <th width="10%">CANTIDAD</th>
                        <th width="10%">PRECIO VENTA</th>
                        <th width="10%">SUBTOTAL</th>
                      </tr>
                    </thead>

                    <tbody id="cuerpo_dejo">
                      <?php foreach ($panes_dejo as $pan):

                        // VERIFICA SI EL PROVEEDOR CAMBIÓ PARA IMPRIMIR EL SEPARADOR
                        if ($proveedor_actual_dejo !== $pan['proveedor']):
                          $proveedor_actual_dejo = $pan['proveedor'];
                      ?>
                          <!-- FILA SEPARADORA DE PROVEEDOR -->
                          <tr class="table-secondary">
                            <td colspan="4" class="fw-bold text-uppercase py-2 text-center px-3" style="background-color: #e9ecef; color: #495057;">
                              <i class="bi bi-box-seam me-2"></i> Proveedor: <?= htmlspecialchars($proveedor_actual_dejo) ?>
                            </td>
                          </tr>
                        <?php endif; ?>

                        <!-- FILA DEL PRODUCTO -->
                        <tr>

                          <td class="text-start px-3">
                            <!-- INPUT OCULTO PARA EL GUARDADO EN POST -->
                            <input type="hidden" name="dejo_id_producto[]" value="<?= $pan['id_producto'] ?>">
                            <input type="text" name="dejo_input_producto[]" class="form-control form-control-sm border-0 fw-semibold bg-light" value="#<?= $pan['id_producto'] ?> - <?= htmlspecialchars($pan['nombre']) ?> - <?= htmlspecialchars($pan['nombre_tipo_producto']) ?>" readonly>
                          </td>

                          <td>
                            <!-- data-id SE ENVIA PARA SER USADO POR EL INVENTARIO DE ABARROTES Y PANES-->
                            <input type="number" step="1" name="dejo_cant[]" class="form-control form-control-sm text-center rounded-2 shadow-none entrada-compacta" value="" min="0" oninput="calcularSubtotalTotalDejo(this)" data-id="<?= $pan['id_producto'] ?>" required>
                          </td>

                          <td>
                            <input type="number" name="dejo_precio[]" class="form-control form-control-sm text-center border-0 fw-semibold bg-light" value="<?= $pan['precio'] ?>" readonly>
                          </td>

                          <td>
                            <input type="number" name="dejo_total[]" class="form-control form-control-sm text-center border-0 fw-bold texto-lecaroz-cafe bg-light" value="" readonly>
                          </td>

                        </tr>
                      <?php endforeach; ?>
                    </tbody>
                  </table>

                  <!-- TOTAL PAN QUE DEJO -->
                  <div class="d-flex justify-content-end align-items-center mt-3 pt-2 border-top">
                    <button type="button" class="btn btn-sm btn-outline-secondary btn-subir-acordeon me-2" data-bs-toggle="collapse" data-bs-target="#colapsoDejo">
                      <i class="bi bi-chevron-up me-1"></i> CERRAR SECCIÓN
                    </button>

                    <div class="d-flex align-items-center px-3 py-1 rounded-pill" style="background-color: var(--lecaroz-trigo);">
                      <span class="fw-bold texto-lecaroz-cafe me-2" style="font-size: 0.85rem;">$ TOTAL:</span>
                      <input type="number" name="suma_pan_dejo" id="input_directo_pan_dejo" class="form-control form-control-sm fw-bold texto-lecaroz-naranja text-end" style="width: 110px;" min="0" readonly required value="">
                    </div>

                  </div>

                </div>
              </div>
            </div>

            <?php
            // CONSULTA PARA LAS BOLSAS, EL "DEJO" DEL CORTE ANTERIOR COMO LO QUE "ENCUENTRO" EN ESTE CORTE
            $bolsas = [];

            if ($ultimo_corte) { // YA FUE CALCULADO ARRIBA EN PAN QUE ENCUENTRO
              $id_corte_anterior = $ultimo_corte['id_corte'];
              $validador->entero_pos_mayori_cero($id_corte_anterior, "id_corte_anterior");

              $sql_bolsas = "SELECT 
                        c.id_producto AS id_bolsa, 
                        c.cantidad_dejo AS encuentro,
                        p.nombre AS nombre_bolsa,
                        p.precio_venta_publico AS precio_venta,
                        prov.nombre AS proveedor
                        FROM lecaroz_cortes_productos_10 c
                        JOIN lecaroz_catalogo_productos_6 p ON c.id_producto = p.id_producto
                        JOIN lecaroz_catalogo_tipos_productos_8 t ON p.id_tipo_producto = t.id_tipo_producto
                        JOIN lecaroz_catalogo_categorias_productos_7 cat ON t.id_categoria_producto = cat.id_categoria_producto
                        JOIN lecaroz_catalogo_proveedores_productos_9 prov ON t.id_proveedor_producto = prov.id_proveedor_producto
                        WHERE (c.id_corte = :id_corte) AND (t.id_categoria_producto = 5) AND (p.estado = 'activo') AND (t.estado = 'activo') AND (prov.estado = 'activo') AND (cat.estado = 'activo')
                        ORDER BY prov.nombre ASC, t.nombre ASC, p.nombre ASC";

              $consulta_bolsas = $conexion_bd->prepare($sql_bolsas);
              $consulta_bolsas->bindParam(':id_corte', $id_corte_anterior, PDO::PARAM_INT);
              $consulta_bolsas->execute();
              $bolsas = $consulta_bolsas->fetchAll(PDO::FETCH_ASSOC);
            }

            $proveedor_actual_bolsa = "";
            ?>

            <!-- BOLSAS (ENCUENTRO, INGRESO, DEJO, VENDIDA) -->
            <div class="accordion-item mt-2">

              <h2 class="accordion-header" id="encabezadoBolsas">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#colapsoBolsas">🛍️ CONTROL DE BOLSAS</button>
              </h2>

              <div id="colapsoBolsas" class="accordion-collapse collapse" data-bs-parent="#acordeonDesglose">
                <div class="accordion-body bg-white">
                  <table class="table table-sm table-hover align-middle mb-1 text-center tabla-lecaroz" style="font-size: 0.85rem;">
                    <thead>
                      <tr>
                        <th width="58%" class="text-center px-3">TIPO DE BOLSA</th>
                        <th width="7%">ENCUENTRO</th>
                        <th width="7%">INGRESO</th>
                        <th width="7%">DEJO</th>
                        <th width="7%">VENDIDAS</th>
                        <th width="7%">PRECIO</th>
                        <th width="7%">SUBTOTAL</th>
                      </tr>
                    </thead>

                    <tbody id="cuerpo_bolsas">

                      <?php foreach ($bolsas as $bolsa):

                        // SEPARADOR POR PROVEEDOR
                        if ($proveedor_actual_bolsa !== $bolsa['proveedor']):
                          $proveedor_actual_bolsa = $bolsa['proveedor'];
                      ?>
                          <tr class="table-secondary">
                            <td colspan="7" class="fw-bold text-uppercase py-2 text-center px-3" style="background-color: #e9ecef; color: #495057;">
                              <i class="bi bi-box-seam me-2"></i> Proveedor: <?= htmlspecialchars($proveedor_actual_bolsa) ?>
                            </td>
                          </tr>
                        <?php endif; ?>

                        <tr class="fila-bolsa">

                          <td class="text-start px-3">
                            <input type="hidden" name="bolsa_id_producto[]" value="<?= $bolsa['id_bolsa'] ?>">
                            <input type="text" name="bolsa_input_producto[]" class="form-control form-control-sm border-0 fw-semibold bg-light" value="#<?= $bolsa['id_bolsa'] ?> - <?= htmlspecialchars($bolsa['nombre_bolsa']) ?>" readonly>
                          </td>

                          <td><input type="number" step="1" name="bolsa_encuentro[]" class="form-control form-control-sm text-center entrada-compacta" value="<?= $bolsa['encuentro'] ?>" min="0" oninput="calcularSubtotalTotalBolsas(this)" required></td>

                          <td><input type="number" step="1" name="bolsa_ingreso[]" class="form-control form-control-sm text-center entrada-compacta" value="0" min="0" oninput="calcularSubtotalTotalBolsas(this)" required></td>

                          <td><input type="number" step="1" name="bolsa_dejo[]" class="form-control form-control-sm text-center entrada-compacta" value="" min="0" oninput="calcularSubtotalTotalBolsas(this)" required></td>

                          <!-- CAMPOS DE SOLO LECTURA (CALUCLOS MATEMÁTICOS) -->
                          <td><input type="number" name="bolsa_vendida[]" class="form-control form-control-sm text-center bg-light border-0 fw-bold" value="" readonly></td>

                          <td><input type="number" name="bolsa_precio[]" class="form-control form-control-sm text-center bg-light border-0" value="<?= $bolsa['precio_venta'] ?>" readonly></td>

                          <td><input type="number" name="bolsa_subtotal[]" class="form-control form-control-sm text-center bg-light border-0 fw-bold texto-lecaroz-cafe" value="" readonly></td>

                        </tr>

                      <?php endforeach; ?>
                    </tbody>
                  </table>

                  <div class="d-flex justify-content-end align-items-center mt-3 pt-2 border-top">
                    <!-- BOTÓN PARA CERRAR EL ACORDEÓN DESDE ABAJO -->
                    <button type="button" class="btn btn-sm btn-outline-secondary btn-subir-acordeon me-2" data-bs-toggle="collapse" data-bs-target="#colapsoBolsas">
                      <i class="bi bi-chevron-up me-1"></i> CERRAR SECCIÓN
                    </button>

                    <div class="d-flex align-items-center px-3 py-1 rounded-pill" style="background-color: var(--lecaroz-trigo);">
                      <span class="fw-bold texto-lecaroz-cafe me-2" style="font-size: 0.85rem;">$ TOTAL:</span>
                      <input type="number" id="suma_bolsas" name="suma_bolsas" class="form-control form-control-sm fw-bold texto-lecaroz-naranja text-end" style="width: 90px;" value="" readonly required>
                    </div>

                  </div>

                </div>
              </div>
            </div>

            <?php
            // CONSULTA PARA OBTENER LOS PRODUCTOS QUE PUEDEN CADUCARSE, ORDENADOS POR PROVEEDOR Y NOMBRE DEL PRODUCTO
            $sql_productos_merma = "SELECT 
              p.id_producto, 
              p.nombre, 
              p.precio_venta_publico AS precio,
              t.nombre AS nombre_tipo_producto,
              prov.nombre AS proveedor
              FROM lecaroz_catalogo_productos_6 p
              JOIN lecaroz_catalogo_tipos_productos_8 t ON p.id_tipo_producto = t.id_tipo_producto
              JOIN lecaroz_catalogo_categorias_productos_7 cat ON t.id_categoria_producto = cat.id_categoria_producto
              JOIN lecaroz_catalogo_proveedores_productos_9 prov ON t.id_proveedor_producto = prov.id_proveedor_producto
              WHERE (t.id_categoria_producto= 1 OR t.id_categoria_producto= 2 OR t.id_categoria_producto= 3 OR t.id_categoria_producto= 4 OR t.id_categoria_producto= 5) AND (p.estado = 'activo') AND (t.estado = 'activo') AND (prov.estado = 'activo') AND (cat.estado = 'activo')
              ORDER BY prov.nombre ASC, t.nombre ASC, p.nombre ASC";

            $consulta_mermas = $conexion_bd->prepare($sql_productos_merma);
            $consulta_mermas->execute();
            $productos_merma = $consulta_mermas->fetchAll(PDO::FETCH_ASSOC);
            ?>

            <!-- BUSCADOR DE HTML, SOLO APARECE AL DAR CLICK SOBRE EL INPUT INDICADO-->
            <datalist id="lista_productos_merma">
              <?php foreach ($productos_merma as $producto): ?>
                <option value="#<?= $producto['id_producto'] ?> - <?= htmlspecialchars($producto['nombre']) ?> (<?= htmlspecialchars($producto['proveedor']) ?>)" data-id="<?= $producto['id_producto'] ?>" data-precio="<?= $producto['precio'] ?>">
                </option>
              <?php endforeach; ?>
            </datalist>

            <!-- SECCIÓN DE MERMAS -->
            <div class="accordion-item mt-2">

              <h2 class="accordion-header" id="encabezadoDevolucion">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#colapsoDevolucion">📉 DEVOLUCIONES Y MERMAS</button>
              </h2>

              <div id="colapsoDevolucion" class="accordion-collapse collapse" data-bs-parent="#acordeonDesglose">
                <div class="accordion-body bg-white">

                  <table class="table table-sm table-hover align-middle mb-1 text-center tabla-lecaroz" id="tabla_mermas" style="font-size: 0.85rem;">
                    <thead>
                      <tr>
                        <th width="45%" class="fw-semibold text-center px-2">TIPO DE PRODUCTO</th>
                        <th width="15%" class="fw-semibold">CANTIDAD</th>
                        <th width="15%" class="fw-semibold">PRECIO</th>
                        <th width="15%" class="fw-semibold">SUBTOTAL</th>
                        <th width="5%"></th>
                      </tr>
                    </thead>

                    <tbody id="cuerpo_devolucion">

                      <!-- FILA, d-none, OCULTA LA FILA CUANDO ESTA VACIA, SERA LA PLANTILLA A COPIAR -->
                      <tr id="fila_plantilla_merma" class="d-none">

                        <td class="text-start px-2">
                          <!-- BUSCADOR VISIBLE, VINCULADO AL DATALIST DE ARRIBA, ACTIVADO CUANDO CAMBIA EL INPUT-->
                          <input type="text" name="merma_input_producto[]" class="form-control form-control-sm shadow-none rounded-2 entrada-compacta" list="lista_productos_merma" placeholder="Escribe para buscar producto..." onchange="seleccionarBuscadorMerma(this)" disabled required>
                          <!-- ID OCULTO PARA GUARDAR EN BASE DE DATOS, VER PHP DE INSERT -->
                          <input type="hidden" name="merma_id_producto[]" class="input-id-merma" disabled>
                        </td>

                        <td><input type="number" step="1" name="merma_piezas[]" class="form-control form-control-sm text-center rounded-2 shadow-none entrada-compacta input-piezas-merma" min="0" oninput="calcularSubtotalTotalMerma(this)" disabled required></td>

                        <td><input type="number" name="merma_precio_unitario[]" class="form-control form-control-sm text-center bg-light border-0 input-precio-merma" value="" readonly disabled></td>

                        <td><input type="number" name="merma_monto_perdida[]" class="form-control form-control-sm text-center bg-light border-0 input-total-merma" readonly disabled></td>

                        <td><button type="button" class="btn btn-sm btn-outline-danger border-0" onclick="eliminarFilaMerma(this)"><i class="bi bi-trash3-fill"></i></button></td>

                      </tr>

                    </tbody>
                  </table>

                  <!-- CUANDO SE DA CLICK AL BOTON EL EVENTO ONCLICK HABILITA LA CREACION DE UNA NUEVA FILA POR LA PLANTILLA -->
                  <div class="d-flex justify-content-between align-items-center mt-3 pt-2 border-top">
                    <button type="button" class="btn btn-sm boton-contorno-lecaroz rounded-pill px-3 me-1" onclick="agregarFilaMerma()"><i class="bi bi-plus-lg me-1"></i> AÑADIR MERMA</button>

                    <div class="d-flex align-items-center px-3 py-1 rounded-pill" style="background-color: var(--lecaroz-trigo);">
                      <span class="fw-bold texto-lecaroz-cafe me-2" style="font-size: 0.85rem;">$ TOTAL:</span>
                      <input type="number" name="monto_merma" id="suma_monto_merma" class="form-control form-control-sm fw-bold texto-lecaroz-naranja text-end" style="width: 90px;" value="0" readonly required>
                    </div>
                  </div>

                </div>
              </div>
            </div>

            <?php
            // CONSULTA PARA GASTOS EN EFECTIVO
            $sql_tipos_gasto = "SELECT
            id_tipo_gasto, 
            nombre
            FROM lecaroz_catalogo_tipos_gastos_14
            WHERE estado = 'activo' 
            ORDER BY nombre ASC";
            $consulta_tg = $conexion_bd->prepare($sql_tipos_gasto);
            $consulta_tg->execute();
            $tipos_gasto = $consulta_tg->fetchAll(PDO::FETCH_ASSOC);

            // CONSULTA PARA LOS PRODUCTOS QUE PUEDEN PRESTARSE
            $sql_prod_gasto = "SELECT 
                p.id_producto, 
                p.nombre, 
                p.precio_venta_publico AS precio_producto,
                prov.nombre AS proveedor
                FROM lecaroz_catalogo_productos_6 p
                JOIN lecaroz_catalogo_tipos_productos_8 t ON p.id_tipo_producto = t.id_tipo_producto
                JOIN lecaroz_catalogo_categorias_productos_7 cat ON t.id_categoria_producto = cat.id_categoria_producto
                JOIN lecaroz_catalogo_proveedores_productos_9 prov ON t.id_proveedor_producto = prov.id_proveedor_producto
                WHERE (t.id_categoria_producto= 1 OR t.id_categoria_producto= 2 OR t.id_categoria_producto= 3 OR t.id_categoria_producto= 4 OR t.id_categoria_producto= 5) AND (p.estado = 'activo') AND (t.estado = 'activo') AND (prov.estado = 'activo') AND (cat.estado = 'activo')
                ORDER BY prov.nombre ASC, t.nombre ASC, p.nombre ASC";

            $consulta_pg = $conexion_bd->prepare($sql_prod_gasto);
            $consulta_pg->execute();
            $productos_gasto = $consulta_pg->fetchAll(PDO::FETCH_ASSOC);
            ?>

            <!-- LISTA PARA EL BUSCADOR CONCEPTOS DE GASTO CUANDO ES EFECTIVO O PRODUCTO-->
            <datalist id="lista_tipos_gasto">
              <?php foreach ($tipos_gasto as $gasto): ?>
                <option value="#<?= $gasto['id_tipo_gasto'] ?> - <?= htmlspecialchars($gasto['nombre']) ?>" data-id="<?= $gasto['id_tipo_gasto'] ?>"></option>
              <?php endforeach; ?>
            </datalist>

            <!-- LISTA PARA EL BUSCADOR PRODUCTOS QUE SALEN POR GASTO-->
            <datalist id="lista_productos_gasto">
              <?php foreach ($productos_gasto as $prod): ?>
                <option value="#<?= $prod['id_producto'] ?> - <?= htmlspecialchars($prod['nombre']) ?> (<?= htmlspecialchars($prod['proveedor']) ?>)" data-id="<?= $prod['id_producto'] ?>" data-precio="<?= $prod['precio_producto'] ?>"></option>
              <?php endforeach; ?>
            </datalist>

            <!-- GASTOS DEL TURNO -->
            <div class="accordion-item mt-2">

              <h2 class="accordion-header" id="encabezadoGastos">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#colapsoGastos">💸 GASTOS</button>
              </h2>

              <div id="colapsoGastos" class="accordion-collapse collapse" data-bs-parent="#acordeonDesglose">
                <div class="accordion-body bg-white">

                  <!-- TABLA 1 GASTOS EN EFECTIVO -->
                  <h6 class="fw-bold texto-lecaroz-cafe small mb-2">GASTOS EN EFECTIVO</h6>

                  <table class="table table-sm table-hover align-middle mb-2 text-center tabla-lecaroz" id="tabla_gastos_dinero" style="font-size: 0.85rem;">
                    <thead>
                      <tr>
                        <th width="70%" class="text-center px-2">CONCEPTO DE GASTO</th>
                        <th width="25%">$ MONTO</th>
                        <th width="5%"></th><!-- BOTE DE BASURA -->
                      </tr>
                    </thead>

                    <tbody id="cuerpo_gastos">
                      <!-- PLANTILLA GASTOS EFECTIVO -->
                      <tr id="fila_plantilla_gasto_dinero" class="d-none">

                        <td class="text-start px-2">
                          <input type="text" name="gasto_concepto[]" class="form-control form-control-sm shadow-none rounded-2 entrada-compacta" list="lista_tipos_gasto" placeholder="Escribe para buscar concepto..." onchange="seleccionarBuscadorGastoDinero(this)" disabled required>
                          <input type="hidden" name="gasto_id_tipo[]" class="input-id-gasto" disabled>
                        </td>

                        <td><input type="number" step="1" name="gasto_monto_total[]" class="form-control form-control-sm text-end fw-bold rounded-2 shadow-none entrada-compacta input-monto-gasto" min="0" oninput="calcularTotalGastosDineroEfectivo()" disabled required></td>

                        <td><button type="button" class="btn btn-sm btn-outline-danger border-0" onclick="eliminarFilaGastoDinero(this)"><i class="bi bi-trash3-fill"></i></button></td>

                      </tr>
                    </tbody>

                  </table>

                  <div class="d-flex justify-content-between align-items-center mt-3 pt-2 border-top">
                    <button type="button" class="btn btn-sm boton-contorno-lecaroz rounded-pill px-3 me-1" onclick="agregarFilaGastoDinero()"><i class="bi bi-plus-lg me-1"></i>AÑADIR GASTO EN EFECTIVO</button>

                    <div class="d-flex align-items-center px-3 py-1 rounded-pill" style="background-color: var(--lecaroz-trigo);">
                      <span class="fw-bold texto-lecaroz-cafe me-2" style="font-size: 0.85rem;">$ TOTAL GASTOS EN EFECTIVO:</span>
                      <input type="number" name="monto_gasto" id="suma_monto_gasto_efectivo" class="form-control form-control-sm fw-bold texto-lecaroz-naranja text-end" style="width: 90px;" value="0" readonly required>
                    </div>

                  </div>

                  <!-- TABLA GASTO POR SALIDA DE PRODUCTOS -->
                  <h6 class="fw-bold texto-lecaroz-cafe small mb-2 pt-2 mt-4 py-1">GASTOS POR SALIDA DE PRODUCTOS</h6>

                  <table class="table table-sm table-hover align-middle mb-1 text-center tabla-lecaroz" id="tabla_gastos_producto" style="font-size: 0.85rem;">

                    <thead>
                      <tr>
                        <th width="25%" class="text-center px-2">CONCEPTO DE GASTO</th>
                        <th width="30%">PRODUCTO</th>
                        <th width="15%">CANTIDAD</th>
                        <th width="12%">PRECIO</th>
                        <th width="13%">SUBTOTAL</th>
                        <th width="5%"></th>
                      </tr>
                    </thead>

                    <tbody id="cuerpo_gastos_producto">
                      <!-- PLANTILLA SALIDA PRODUCTOS -->
                      <tr id="fila_plantilla_gasto_producto" class="d-none">

                        <!-- CONCEPTO DE GASTO -->
                        <td class="text-start px-2">
                          <input type="text" name="gasto_concepto[]_dos" class="form-control form-control-sm shadow-none rounded-2 entrada-compacta" list="lista_tipos_gasto" placeholder="Concepto..." onchange="seleccionarBuscadorConceptoProducto(this)" disabled required>
                          <input type="hidden" name="gasto_prod_id_tipo[]" class="input-id-concepto-prod" disabled>
                        </td>

                        <!-- PRODUCTO -->
                        <td class="text-center px-2">
                          <input type="text" name="gasto_prod_nombre[]" class="form-control form-control-sm shadow-none rounded-2 entrada-compacta" list="lista_productos_gasto" placeholder="Buscar producto..." onchange="seleccionarBuscadorGastoProducto(this)" disabled required>
                          <input type="hidden" name="gasto_prod_id_producto[]" class="input-id-prod-gasto" disabled>
                        </td>

                        <td><input type="number" step="1" name="gasto_prod_cantidad[]" class="form-control form-control-sm text-center rounded-2 shadow-none entrada-compacta input_cantidad_gasto_producto" min="0" disabled required oninput="calcularTotalGastosDineroProducto(this)"></td>

                        <td><input type="number" step="1" name="gasto_prod_precio[]" class="form-control form-control-sm text-center rounded-2 shadow-none input_precio_gasto_producto" min="0" readonly disabled></td>

                        <td><input type="number" step="1" name="gasto_prod_subtotal[]" class="form-control form-control-sm text-end fw-bold texto-lecaroz-cafe rounded-2 shadow-none input_subtotal_gasto_producto" min="0" readonly disabled oninput="calcularTotalGastosDineroProducto(this)"></td>

                        <td><button type="button" class="btn btn-sm btn-outline-danger border-0" onclick="eliminarFilaGastoProducto(this)"><i class="bi bi-trash3-fill"></i></button></td>

                      </tr>
                    </tbody>
                  </table>

                  <!-- TOTAL GASTO PRODUCTO Y BOTON PARA OTRO GASTO DE PRODUCTO -->
                  <div class="d-flex justify-content-between align-items-center mt-3 pt-2 border-top">

                    <div>
                      <button type="button" class="btn btn-sm boton-contorno-lecaroz rounded-pill px-3" onclick="agregarFilaGastoProducto()"><i class="bi bi-plus-lg me-1"></i> AÑADIR SALIDA DE PRODUCTO</button>
                    </div>

                    <div class="d-flex align-items-center px-3 py-1 rounded-pill" style="background-color: var(--lecaroz-trigo);">
                      <span class="fw-bold texto-lecaroz-cafe me-2" style="font-size: 0.85rem;">$ TOTAL GASTOS POR SALIDA DE PRODUCTOS:</span>
                      <input type="number" name="suma_gastos_producto" id="suma_gastos_producto" class="form-control form-control-sm fw-bold texto-lecaroz-naranja text-end" style="width: 90px;" value="0" readonly required>
                    </div>

                  </div>

                  <div class="d-flex justify-content-end align-items-center mt-5 pt-2 border-top">

                    <div class="d-flex align-items-center px-3 py-1 rounded-pill" style="background-color: var(--lecaroz-trigo);">
                      <span class="fw-bold texto-lecaroz-cafe me-2" style="font-size: 0.85rem;">$ TOTAL:</span>
                      <input type="number" name="suma_gastos" id="suma_gastos" class="form-control form-control-sm fw-bold texto-lecaroz-naranja text-end" style="width: 90px;" value="0" readonly required>
                    </div>

                  </div>

                </div>
              </div>
            </div>

            <?php
            // CONSULTA PARA OBTENER LOS PRODUCTOS PARA PAGO CON TARJETA
            $sql_productos_tarjeta = "SELECT 
              p.id_producto, 
              p.nombre, 
              p.precio_venta_publico AS precio,
              prov.nombre AS proveedor
              FROM lecaroz_catalogo_productos_6 p
              JOIN lecaroz_catalogo_tipos_productos_8 t ON p.id_tipo_producto = t.id_tipo_producto
              JOIN lecaroz_catalogo_categorias_productos_7 cat ON t.id_categoria_producto = cat.id_categoria_producto
              JOIN lecaroz_catalogo_proveedores_productos_9 prov ON t.id_proveedor_producto = prov.id_proveedor_producto
              WHERE (t.id_categoria_producto= 1 OR t.id_categoria_producto= 2 OR t.id_categoria_producto= 3 OR t.id_categoria_producto= 4 OR t.id_categoria_producto= 5) 
              AND (p.estado = 'activo') AND (t.estado = 'activo') AND (prov.estado = 'activo') AND (cat.estado = 'activo')
              ORDER BY prov.nombre ASC, t.nombre ASC, p.nombre ASC";

            $consulta_tarjetas = $conexion_bd->prepare($sql_productos_tarjeta);
            $consulta_tarjetas->execute();
            $productos_tarjeta = $consulta_tarjetas->fetchAll(PDO::FETCH_ASSOC);
            ?>

            <!-- BUSCADOR DE HTML PARA TARJETAS -->
            <datalist id="lista_productos_tarjeta">
              <?php foreach ($productos_tarjeta as $producto): ?>
                <option value="#<?= $producto['id_producto'] ?> - <?= htmlspecialchars($producto['nombre']) ?> (<?= htmlspecialchars($producto['proveedor']) ?>)" data-id="<?= $producto['id_producto'] ?>" data-precio="<?= $producto['precio'] ?>">
                </option>
              <?php endforeach; ?>
            </datalist>

            <!-- SECCIÓN DE PAGO CON TARJETA -->
            <div class="accordion-item mt-2">
              <h2 class="accordion-header" id="encabezadoTarjeta">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#colapsoTarjeta">💳 COBRO CON TARJETA (TERMINAL BANCARIA)</button>
              </h2>

              <div id="colapsoTarjeta" class="accordion-collapse collapse" data-bs-parent="#acordeonDesglose">
                <div class="accordion-body bg-white">

                  <table class="table table-sm table-hover align-middle mb-1 text-center tabla-lecaroz" id="tabla_tarjetas" style="font-size: 0.85rem;">
                    <thead>
                      <tr>
                        <th width="45%" class="fw-semibold text-center px-2">TIPO DE PRODUCTO</th>
                        <th width="15%" class="fw-semibold">CANTIDAD</th>
                        <th width="15%" class="fw-semibold">PRECIO</th>
                        <th width="15%" class="fw-semibold">SUBTOTAL</th>
                        <th width="5%"></th>
                      </tr>
                    </thead>

                    <tbody id="cuerpo_tarjeta">
                      <!-- FILA PLANTILLA OCULTA -->
                      <tr id="fila_plantilla_tarjeta" class="d-none">

                        <td class="text-start px-2">
                          <input type="text" name="input_tarjeta[]" class="form-control form-control-sm shadow-none rounded-2 entrada-compacta" list="lista_productos_tarjeta" placeholder="Escribe para buscar producto..." onchange="seleccionarBuscadorTarjeta(this)" disabled required>
                          <!-- ID OCULTO PARA POST-->
                          <input type="hidden" name="tarjeta_id_producto[]" class="input-id-tarjeta" disabled>
                        </td>

                        <td><input type="number" step="1" name="tarjeta_piezas[]" class="form-control form-control-sm text-center rounded-2 shadow-none entrada-compacta input-piezas-tarjeta" min="0" oninput="calcularSubtotalTotalTarjeta(this)" disabled required></td>

                        <td><input type="number" name="tarjeta_precio_unitario[]" class="form-control form-control-sm text-center bg-light border-0 input-precio-tarjeta" value="" readonly disabled></td>

                        <td><input type="number" name="tarjeta_subtotal[]" class="form-control form-control-sm text-center bg-light border-0 input-total-tarjeta fw-bold texto-lecaroz-cafe" readonly disabled></td>

                        <td><button type="button" class="btn btn-sm btn-outline-danger border-0" onclick="eliminarFilaTarjeta(this)"><i class="bi bi-trash3-fill"></i></button></td>
                      </tr>
                    </tbody>
                  </table>

                  <div class="d-flex justify-content-between align-items-center mt-3 pt-2 border-top">
                    <button type="button" class="btn btn-sm boton-contorno-lecaroz rounded-pill px-3 me-1" onclick="agregarFilaTarjeta()"><i class="bi bi-plus-lg me-1"></i> AÑADIR COBRO CON TARJETA</button>

                    <div class="d-flex align-items-center px-3 py-1 rounded-pill" style="background-color: var(--lecaroz-trigo);">
                      <span class="fw-bold texto-lecaroz-cafe me-2" style="font-size: 0.85rem;">$ TOTAL:</span>
                      <input type="number" name="monto_cobro_tarjeta" id="suma_monto_tarjeta" class="form-control form-control-sm fw-bold texto-lecaroz-naranja text-end " style="width: 90px;" value="0" readonly required>
                    </div>
                  </div>

                </div>
              </div>
            </div>

            <?php
            // CONSULTAS PARA PAGOS PENDIENTES

            //CONSULTA DE LA TABLA DE CLIENTES
            $sql_clientes = "SELECT 
            id_cliente, 
            nombre 
            FROM lecaroz_catalogo_clientes_13 
            WHERE estado = 'activo' 
            ORDER BY nombre ASC";
            $consulta_cli = $conexion_bd->prepare($sql_clientes);
            $consulta_cli->execute();
            $clientes = $consulta_cli->fetchAll(PDO::FETCH_KEY_PAIR); //ARREGLO ASOCIACTIVO CON LLAVE AL INICIO

            // CONSULTA DE PRODUCTOS QUE SE PUEDEN FIAR
            $sql_productos_fiado = "SELECT 
              p.id_producto, 
              p.nombre, 
              p.precio_venta_publico AS precio, 
              prov.nombre AS proveedor
              FROM lecaroz_catalogo_productos_6 p
              JOIN lecaroz_catalogo_tipos_productos_8 t ON p.id_tipo_producto = t.id_tipo_producto
              JOIN lecaroz_catalogo_categorias_productos_7 cat ON t.id_categoria_producto = cat.id_categoria_producto
              JOIN lecaroz_catalogo_proveedores_productos_9 prov ON t.id_proveedor_producto = prov.id_proveedor_producto
              WHERE (t.id_categoria_producto= 1 OR t.id_categoria_producto= 2 OR t.id_categoria_producto= 3 OR t.id_categoria_producto= 4 OR t.id_categoria_producto= 5) 
              AND (p.estado = 'activo') AND (t.estado = 'activo') AND (prov.estado = 'activo') AND (cat.estado = 'activo')
              ORDER BY prov.nombre ASC, t.nombre ASC, p.nombre ASC";
            $consulta_pf = $conexion_bd->prepare($sql_productos_fiado);
            $consulta_pf->execute();
            $productos_fiado = $consulta_pf->fetchAll(PDO::FETCH_ASSOC);

            // CONSULTA PARA DEDUDAS PENDIENTES DE CORTES ANTERIORES
            $sql_pendientes = "SELECT 
              cp.id_cobro_pendiente, 
              cp.monto, 
              cp.id_corte AS id_corte_origen, 
              c.nombre AS nombre_cliente,
              cor.fecha AS fecha_corte_origen
              FROM lecaroz_cobros_pendientes_12 cp
              JOIN lecaroz_catalogo_clientes_13 c ON cp.id_cliente = c.id_cliente
              JOIN lecaroz_cortes_5 cor ON cp.id_corte = cor.id_corte
              WHERE (c.estado = 'activo') AND (cp.estado = 'pendiente') 
              ORDER BY cor.fecha ASC";
            $consulta_pend = $conexion_bd->prepare($sql_pendientes);
            $consulta_pend->execute();
            $cobros_pendientes = $consulta_pend->fetchAll(PDO::FETCH_ASSOC);
            ?>

            <!-- BUSCADOR HTML PARA PRODUCTOS FIADOS -->
            <datalist id="lista_productos_fiado">
              <?php foreach ($productos_fiado as $prod): ?>
                <option value="#<?= $prod['id_producto'] ?> - <?= htmlspecialchars($prod['nombre']) ?> (<?= htmlspecialchars($prod['proveedor']) ?>)" data-id="<?= $prod['id_producto'] ?>" data-precio="<?= $prod['precio'] ?>">
                </option>
              <?php endforeach; ?>
            </datalist>

            <!-- DIV PARA PAGOS PENDIENTES -->
            <div class="accordion-item mt-2">
              <h2 class="accordion-header" id="encabezadoPendientes">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#colapsoPendientes">📝 PAGOS PENDIENTES (FIADOS Y ABONOS DE CLIENTES)</button>
              </h2>
              <div id="colapsoPendientes" class="accordion-collapse collapse" data-bs-parent="#acordeonDesglose">
                <div class="accordion-body bg-white">

                  <!-- TABLA 1 NUEVOS FIADOS -->
                  <h6 class="fw-bold texto-lecaroz-cafe small mb-2">Registrar Nuevo Fiado</h6>
                  <table class="table table-sm table-hover align-middle mb-2 text-center tabla-lecaroz" id="tabla_fiados" style="font-size: 0.85rem;">
                    <thead>
                      <tr>
                        <th width="30%">CLIENTE</th>
                        <th width="35%">PRODUCTO A FIAR</th>
                        <th width="10%">CANTIDAD</th>
                        <th width="10%">PRECIO</th>
                        <th width="10%">SUBTOTAL</th>
                        <th width="5%"></th>
                      </tr>
                    </thead>
                    <tbody id="cuerpo_pendientes">

                      <!-- FILA PLANTILLA OCULTA -->
                      <tr id="fila_plantilla_fiado" class="d-none">

                        <td>
                          <select name="pendiente_id_cliente[]" class="form-select form-select-sm rounded-2 shadow-none entrada-compacta" disabled required>
                            <option value="" selected>Seleccione al cliente...</option>
                            <?php foreach ($clientes as $id_cli => $nom_cli): ?>
                              <option value="<?= $id_cli ?>"><?= htmlspecialchars($nom_cli) ?></option>
                            <?php endforeach; ?>
                          </select>
                        </td>

                        <td class="text-start px-2">
                          <input type="text" name="input_fiado[]" class="form-control form-control-sm shadow-none rounded-2 entrada-compacta" list="lista_productos_fiado" placeholder="Escribe para buscar producto..." onchange="seleccionarBuscadorFiado(this)" disabled>
                          <input type="hidden" name="pendiente_id_producto[]" class="input-id-fiado" disabled required>
                        </td>

                        <td><input type="number" step="1" name="pendiente_cant[]" class="form-control form-control-sm text-center rounded-2 shadow-none entrada-compacta input-piezas-fiado" min="0" oninput="calcularSubtotalFiado(this)" disabled required></td>

                        <td><input type="number" name="pendiente_precio[]" class="form-control form-control-sm text-center border-0 fw-semibold bg-light input-precio-fiado" readonly disabled></td>

                        <td><input type="number" name="pendiente_monto[]" class="form-control form-control-sm text-center border-0 fw-bold bg-light input-total-fiado" readonly disabled></td>

                        <td><button type="button" class="btn btn-sm btn-outline-danger border-0" onclick="eliminarFilaFiado(this)"><i class="bi bi-trash3-fill"></i></button></td>
                      </tr>

                    </tbody>
                  </table>

                  <div class="d-flex justify-content-between align-items-center mb-4 pt-2 border-top">

                    <div>
                      <button type="button" class="btn btn-sm boton-contorno-lecaroz rounded-pill px-3 me-1" onclick="agregarFilaFiado()"><i class="bi bi-plus-lg me-1"></i> AÑADIR FIADO</button>
                    </div>

                    <div class="d-flex align-items-center px-3 py-1 rounded-pill" style="background-color: var(--lecaroz-trigo);">
                      <span class="fw-bold texto-lecaroz-cafe me-2" style="font-size: 0.85rem;">$ TOTAL:</span>
                      <input type="number" name="monto_fiado" id="suma_fiados" class="form-control form-control-sm fw-bold texto-lecaroz-naranja text-end" style="width: 90px;" value="0" readonly required>
                    </div>

                  </div>

                  <!-- TABLA 2 COBRAR DEUDAS ANTERIORES -->
                  <h6 class="fw-bold text-success small mb-2 pt-2 border-top text-danger">Deudas Pendientes</h6>

                  <?php if (empty($cobros_pendientes)): ?>
                    <p class="text-muted small mb-0">No existen cobros pendientes registrados.</p>
                    <input type="hidden" name="monto_pago_fiado" value="0">
                  <?php else: ?>

                    <!-- table-responsive ES UNA TABLA RESPONSIVA DE BOOTSTRAP CON UNA BARRA DE DESPLAZAMIENTO HORIZONTAL-->
                    <div class="table-responsive" style="max-height: 200px;">
                      <table class="table table-sm table-hover align-middle text-center tabla-lecaroz" style="font-size: 0.85rem;">

                        <thead>
                          <tr>
                            <th>PAGADO</th>
                            <th>CLIENTE</th>
                            <th>FECHA</th>
                            <th>$ MONTO</th>
                          </tr>
                        </thead>

                        <tbody>
                          <?php foreach ($cobros_pendientes as $deuda): ?>
                            <tr>
                              <td>
                                <!-- Checkbox PARA INDICAR QUE EL COBRO ESTA PAGADO -->
                                <input type="checkbox" class="form-check-input check-cobro-pendiente" name="cobros_pagados_ids[]" value="<?= $deuda['id_cobro_pendiente'] ?>" data-monto="<?= $deuda['monto'] ?>" onchange="calcularTotalCobrosRecuperados()">
                              </td>

                              <td class="fw-semibold"><?= htmlspecialchars($deuda['nombre_cliente']) ?></td>

                              <td><?= htmlspecialchars($deuda['fecha_corte_origen']) ?></td>

                              <td class="fw-bold text-danger"><?= $deuda['monto'] ?></td>

                            </tr>

                          <?php endforeach; ?>
                        </tbody>

                      </table>

                    </div>

                    <div class="d-flex justify-content-end mt-2">

                      <div class="d-flex align-items-center px-3 py-1 rounded-pill" style="background-color: var(--lecaroz-trigo);">
                        <span class="fw-bold texto-lecaroz-cafe me-2" style="font-size: 0.85rem;">$ TOTAL ABONADO:</span>
                        <input type="number" name="monto_pago_fiado" id="suma_cobros_recuperados" class="form-control form-control-sm fw-bold texto-lecaroz-naranja text-end " style="width: 90px;" value="0" readonly required>
                      </div>

                    </div>

                  <?php endif; ?>

                </div>
              </div>
            </div>

          </div>
        </div>
      </div>

      <!-- RESUMEN FINANCIERO E INVENTARIOS -->
      <div class="row g-4">

        <?php
        // ==========================================
        // CONSULTAS PARA INVENTARIO DE PAN Y ABARROTES
        // ==========================================
        $id_corte_anterior = $ultimo_corte['id_corte']; // OBTENIENDO EL ID DEL CORTE ANTERIOR
        $validador->entero_pos_mayori_cero($id_corte_anterior, "id_corte_anterior");

        $cantidades_dejo_anterior = []; // ARREGLO PARA GUARDAR UN ARREGLO DE TIPO LLAVE ASOCIATIVO PARA LA CANTIDAD QUE SE DEJO DEL CORTE ANTERIOR: [id_producto => cantidad]

        if ($id_corte_anterior > 0) {
          $sql_dejo_ant = "SELECT 
          id_producto, 
          cantidad_dejo 
          FROM lecaroz_cortes_productos_10 
          WHERE id_corte = :id_corte";
          $consulta_dejo_ant = $conexion_bd->prepare($sql_dejo_ant);
          $consulta_dejo_ant->bindParam(':id_corte', $id_corte_anterior, PDO::PARAM_INT);
          $consulta_dejo_ant->execute();

          // CREANDO EL ARREGLO ASOCIATIVO DE LLAVE, OBTENIENDO UNO POR UNO HASTA QUE DEJE DE SER TRUE
          while ($fila = $consulta_dejo_ant->fetch(PDO::FETCH_ASSOC)) {
            $cantidades_dejo_anterior[$fila['id_producto']] = $fila['cantidad_dejo'];
          }
        }

        // ==========================================
        // CONSULTA PARA INVENTARIO DE PANES (CATEGORIAS 1, 2, 3), IN (1,2,3) ES OTRA FORMA DE INDICAR EL OR QUE USE EN LAS CONSULTAS SUPERIORES
        // ==========================================

        $sql_panes_inv = "SELECT 
              p.id_producto, 
              p.nombre, 
              p.precio_venta_publico AS precio, 
              prov.nombre AS proveedor
              FROM lecaroz_catalogo_productos_6 p
              JOIN lecaroz_catalogo_tipos_productos_8 t ON p.id_tipo_producto = t.id_tipo_producto
              JOIN lecaroz_catalogo_categorias_productos_7 cat ON t.id_categoria_producto = cat.id_categoria_producto
              JOIN lecaroz_catalogo_proveedores_productos_9 prov ON t.id_proveedor_producto = prov.id_proveedor_producto
              WHERE (t.id_categoria_producto IN (1, 2, 3)) 
              AND (p.estado = 'activo') AND (t.estado = 'activo') AND (prov.estado = 'activo') AND (cat.estado = 'activo')
              ORDER BY prov.nombre ASC, t.nombre ASC, p.nombre ASC";

        $consulta_panes = $conexion_bd->prepare($sql_panes_inv);
        $consulta_panes->execute();
        $panes_inventario = $consulta_panes->fetchAll(PDO::FETCH_ASSOC);

        // ==========================================
        // CONSULTA PARA INVENTARIO DE ABARROTES (CAT 4)
        // ==========================================
        $sql_abarrotes_inv = "SELECT 
              p.id_producto, 
              p.nombre, 
              p.precio_venta_publico AS precio, 
              prov.nombre AS proveedor
              FROM lecaroz_catalogo_productos_6 p
              JOIN lecaroz_catalogo_tipos_productos_8 t ON p.id_tipo_producto = t.id_tipo_producto
              JOIN lecaroz_catalogo_categorias_productos_7 cat ON t.id_categoria_producto = cat.id_categoria_producto
              JOIN lecaroz_catalogo_proveedores_productos_9 prov ON t.id_proveedor_producto = prov.id_proveedor_producto
              WHERE (t.id_categoria_producto = 4) 
              AND (p.estado = 'activo') AND (t.estado = 'activo') AND (prov.estado = 'activo') AND (cat.estado = 'activo')
              ORDER BY prov.nombre ASC, t.nombre ASC, p.nombre ASC";

        $consulta_aba = $conexion_bd->prepare($sql_abarrotes_inv);
        $consulta_aba->execute();
        $abarrotes_inventario = $consulta_aba->fetchAll(PDO::FETCH_ASSOC);
        ?>

        <!-- INVENTARIOS QUE ESTAN A LA DERECHA (ABARROTES Y PANES) -->
        <div class="col-lg-7">
          <div class="card tarjeta-lecaroz rounded-3 h-100">
            <div class="card-body p-4">
              <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-3 pb-2 border-bottom">

                <h6 class="fw-bold texto-lecaroz-cafe mb-3 mb-md-0" id="titulo_inventario_derecho"><i class="bi bi-shop me-2 texto-lecaroz-naranja"></i>INVENTARIO DE ABARROTES</h6>

                <div class="d-flex align-items-center gap-3">
                  <div class="form-check form-switch m-0 d-flex align-items-center">

                    <input class="form-check-input shadow-none mt-0 cursor-pointer" type="checkbox" role="switch" id="switchVistaInv" onchange="alternarVistaInventario()">

                    <label for="switchVistaInv" class="form-check-label fw-bold texto-lecaroz-cafe ms-2 small cursor-pointer" id="label_switch">Ver Panes</label>

                  </div>

                  <div class="input-group input-group-sm" style="width: 200px;">
                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" name="buscador_abarrotes" id="buscadorAbarrotes" class="form-control border-start-0 shadow-none bg-light entrada-compacta" placeholder="Buscar producto..." oninput="buscarProductoInventario()">
                  </div>

                </div>
              </div>

              <!-- ENCABEZADO GENERAL DE COLUMNAS DEL INVENTARIO -->
              <div class="row g-2 mb-2 text-center fw-bold texto-lecaroz-cafe" style="font-size: 0.72rem;">
                <div class="col-2">ENCUENTRO</div>
                <div class="col-2">INGRESO</div>
                <div class="col-3">PRODUCTO</div>
                <div class="col-1">PRECIO</div>
                <div class="col-2">DEJO</div>
                <div class="col-2">VENDIDO</div>
              </div>

              <!-- VISTA ABARROTES, DEBE SER EDITABLE POR EL USUARIO -->
              <div id="vista_abarrotes">
                <div class="px-2 pe-3" id="listaAbarrotes" style="max-height: 520px; overflow-y: auto; overflow-x: hidden;">

                  <?php
                  $proveedor_actual_ab = "";
                  foreach ($abarrotes_inventario as $articulo):
                    $id = $articulo['id_producto'];
                    // OBTENIENDO LA CANTIDAD QUE SE DEJO PARA ESE ID DEL ARREGLO ASOCIATIVO CON LLAVE
                    //SI NO EXISTE EL ID EN EL ARREGLO, SE ASIGNA 0
                    $encuentro_actual = isset($cantidades_dejo_anterior[$id]) ? $cantidades_dejo_anterior[$id] : 0;

                    // VERIFICANDO SI EL PROVEEDOR CAMBIÓ PARA IMPRIMIR EL SEPARADOR
                    if ($proveedor_actual_ab !== $articulo['proveedor']):
                      $proveedor_actual_ab = $articulo['proveedor'];
                  ?>
                      <div class="row mt-3 mb-2 fila-categoria">
                        <div class="col-12">
                          <div class="badge w-100 text-center py-2 fs-6 rounded-2 shadow-sm" style="background-color: var(--lecaroz-cafe); color: var(--lecaroz-crema);">
                            <i class="bi bi-box-seam me-2"></i> PROVEEDOR: <?= mb_strtoupper($proveedor_actual_ab) ?>
                          </div>
                        </div>
                      </div>
                    <?php endif; ?>

                    <div class="row g-2 mb-2 align-items-center fila-producto fila-abarrote">

                      <div class="col-2">
                        <input type="number" id="ab_enc_<?= $id ?>" name="inv_encuentro[<?= $id ?>]" class="form-control form-control-sm text-center shadow-none rounded-2 fw-bold text-success inp-ab-enc" style="background-color: #f4faeb; border: 1px solid #d1e7dd;" value="<?= $encuentro_actual ?>" min="0" step="1" oninput="calcularVentaAbarrotes(<?= $id ?>)">
                      </div>

                      <div class="col-2">
                        <input type="number" id="ab_ing_<?= $id ?>" name="inv_ingreso[<?= $id ?>]" class="form-control form-control-sm text-center shadow-none rounded-2 fw-bold texto-lecaroz-naranja entrada-compacta text-primary inp-ab-ing" min="0" step="1" value="0" oninput="calcularVentaAbarrotes(<?= $id ?>)" required>
                      </div>

                      <div class="col-3 nombre-producto text-start" style="font-size: 0.78rem;">
                        <input type="hidden" name="inv_id_producto[<?= $id ?>]" value="<?= $id ?>">
                        <span class="fw-bold id-producto">#<?= $id ?></span> - <?= htmlspecialchars($articulo['nombre']) ?>
                      </div>

                      <div class="col-1">
                        <input type="number" id="ab_pre_<?= $id ?>" name="inv_precio_historico[<?= $id ?>]" class="form-control form-control-sm text-center bg-light border-0 fw-semibold px-0 inp-ab-pre" value="<?= $articulo['precio'] ?>" readonly>
                      </div>

                      <div class="col-2">
                        <input type="number" id="ab_dej_<?= $id ?>" name="inv_dejo[<?= $id ?>]" class="form-control form-control-sm text-center shadow-none rounded-2 fw-bold text-danger inp-ab-dej" style="background-color: #fcf0f0; border: 1px solid #f8d7da;" value="<?= $encuentro_actual ?>" min="0" step="1" oninput="calcularVentaAbarrotes(<?= $id ?>)" required>
                      </div>

                      <div class="col-2">
                        <input type="number" id="ab_ven_<?= $id ?>" name="inv_vendida[<?= $id ?>]" class="form-control form-control-sm text-center texto-lecaroz-naranja bg-light border-0 fw-bold inp-ab-ven" value="0" readonly>
                      </div>

                    </div>

                  <?php endforeach; ?>
                </div>

                <!-- INPUT QUE MUESTRA EL TOTAL DE DINERO VENDIDO POR LOS ABARROTES -->
                <div class="d-flex justify-content-end align-items-center mt-3 pt-2 border-top">

                  <div class="d-flex align-items-center px-3 py-1 rounded-pill" style="background-color: var(--lecaroz-trigo);">
                    <span class="fw-bold texto-lecaroz-cafe me-2" style="font-size: 0.85rem;">$ TOTAL DE VENTA POR ABARROTES:</span>
                    <input type="number" name="suma_dinero_abarrotes" id="suma_dinero_abarrotes" class="form-control form-control-sm fw-bold texto-lecaroz-naranja text-end" style="width: 100px;" value="0" readonly required>
                  </div>

                </div>

              </div>

              <!-- VISTA PANES -->
              <div id="vista_panes" class="d-none">
                <div class="px-2 pe-3" id="listaPanesEncontrados" style="max-height: 520px; overflow-y: auto; overflow-x: hidden;">

                  <?php
                  $proveedor_actual_pan = "";

                  foreach ($panes_inventario as $articulo):
                    $id = $articulo['id_producto'];
                    // OBTENIENDO LA CANTIDAD DEL ARREGLO ASOCIATIVO
                    $encuentro_actual = $cantidades_dejo_anterior[$id];

                    // VERIFICANDO SI EL PROVEEDOR CAMBIÓ PARA IMPRIMIR EL SEPARADOR
                    if ($proveedor_actual_pan !== $articulo['proveedor']):
                      $proveedor_actual_pan = $articulo['proveedor'];
                  ?>
                      <div class="row mt-3 mb-2 fila-categoria">
                        <div class="col-12">
                          <div class="badge w-100 text-start py-2 fs-6 rounded-2 shadow-sm text-center" style="background-color: var(--lecaroz-naranja); color: white;">
                            <i class="bi bi-box-seam me-2"></i> PROVEEDOR: <?= mb_strtoupper($proveedor_actual_pan) ?>
                          </div>
                        </div>
                      </div>
                    <?php endif; ?>

                    <div class="row g-2 mb-2 align-items-center fila-producto fila-pan-inv">
                      <div class="col-2">

                        <input type="number" id="pan_enc_<?= $id ?>" name="pan_detallado_encuentro[<?= $id ?>]" class="form-control form-control-sm text-center shadow-none rounded-2 fw-bold text-success inp-pan-enc" style="background-color: #f4faeb; border: 1px solid #d1e7dd;" value="<?= $encuentro_actual >= 0 ? $encuentro_actual : '' ?>" min="0" readonly>
                      </div>

                      <div class="col-2"><!-- REALMENTE EL QUE INGRESO EN LOS PANES SON LOS COMPRADOS -->
                        <input type="number" id="pan_ing_<?= $id ?>" name="pan_detallado_ingreso[<?= $id ?>]" class="form-control form-control-sm text-center entrada-compacta texto-lecaroz-naranja shadow-none rounded-2 fw-bold text-primary inp-pan-ing" min="0" readonly>
                      </div>

                      <div class="col-3 nombre-producto text-start" style="font-size: 0.78rem;">
                        <input type="hidden" name="pan_detallado_id_producto[<?= $id ?>]" value="<?= $id ?>">
                        <span class="fw-bold id-producto">#<?= $id ?></span> - <?= htmlspecialchars($articulo['nombre']) ?>
                      </div>

                      <div class="col-1">
                        <input type="number" id="pan_pre_<?= $id ?>" name="pan_precio_historico[<?= $id ?>]" class="form-control form-control-sm text-center bg-light border-0 fw-semibold px-0 inp-pan-pre" value="<?= $articulo['precio'] ?>" readonly>
                      </div>

                      <div class="col-2">
                        <input type="number" id="pan_dej_<?= $id ?>" name="pan_detallado_dejo[<?= $id ?>]" class="form-control form-control-sm text-center shadow-none rounded-2 fw-bold text-danger inp-pan-dej" style="background-color: #fcf0f0; border: 1px solid #f8d7da;" min="0" readonly>
                      </div>

                      <div class="col-2">
                        <input type="number" id="pan_ven_<?= $id ?>" name="pan_detallado_vendida[<?= $id ?>]" class="form-control form-control-sm text-center bg-light border-0 fw-bold inp-pan-ven" readonly>
                      </div>

                    </div>

                  <?php endforeach; ?>
                </div>
              </div>

            </div>
          </div>
        </div><!-- AQUI TERMINA EL INVENTARIO -->

        <!-- ============ -->
        <!-- RESUMEN DEL CORTE (TOTALES) -->
        <div class="col-lg-5">
          <div class="card tarjeta-lecaroz rounded-3 mb-4">
            <div class="card-body p-4">

              <h6 class="fw-bold texto-lecaroz-cafe mb-1 pb-2 border-bottom"><i class="bi bi-calculator me-2 texto-lecaroz-naranja"></i>RESUMEN DEL CORTE (TOTALES)</h6>

              <div class="row g-3 mt-1">
                <!-- COLUMNA ENTRADAS (+) -->
                <div class="col-6 border-end">

                  <h6 class="text-success text-center fw-bold mb-3 bg-success bg-opacity-10 rounded-pill py-1"><small><i class="bi bi-plus-circle me-1"></i>ENTRADAS</small></h6>

                  <label for="res_pan_encuentro" class="form-label texto-lecaroz-cafe fw-semibold mb-1" style="font-size: 0.72rem;">PAN ENCONTRADO</label>

                  <input type="number" name="pan_encuentro" id="res_pan_encuentro" class="form-control texto-lecaroz-naranja  form-control-sm mb-2 bg-light border-0 fw-bold" readonly value="<?= $subtotalSuma ?>" required><!-- PROVIENE DE PAN QUE ENCUENTRO PARTE SUPERIOR  -->

                  <label for="res_pan_blanco" class="form-label texto-lecaroz-cafe fw-semibold mb-1" style="font-size: 0.72rem;">PAN BLANCO COMPRADO</label>

                  <input type="number" name="pan_blanco_resumen" id="res_pan_blanco" class="form-control texto-lecaroz-naranja form-control-sm mb-2 bg-light border-0 fw-bold" readonly required>

                  <label for="res_pan_comprado" class="form-label texto-lecaroz-cafe fw-semibold mb-1" style="font-size: 0.72rem;">PAN COMPRADO</label>

                  <input type="number" name="pan_comprado_resumen" id="res_pan_comprado" class="form-control texto-lecaroz-naranja form-control-sm mb-2 bg-light border-0 fw-bold" readonly value="0" required>

                  <label for="res_fondo_inicial" class="form-label texto-lecaroz-cafe fw-semibold mb-1" style="font-size: 0.72rem;">FONDO INICIAL</label>

                  <input type="number" step="1" name="fondo_inicial" id="res_fondo_inicial" class="form-control form-control-sm mb-2 rounded-2 entrada-compacta texto-lecaroz-naranja fw-bold" value="<?= $fondo_inicial ?>" min="0" required onchange="sumarTotales()">

                  <label for="res_bolsa_vendida" class="form-label texto-lecaroz-cafe fw-semibold mb-1" style="font-size: 0.72rem;">BOLSAS VENDIDAS</label>

                  <input type="number" name="bolsa_vendida_resumen" id="res_bolsa_vendida" class="form-control texto-lecaroz-naranja form-control-sm mb-2 bg-light border-0 fw-bold" readonly required>

                  <label for="res_abarrotes_vendidos" class="form-label texto-lecaroz-cafe fw-semibold mb-1" style="font-size: 0.72rem;">ABARROTES VENDIDOS</label>

                  <input type="number" name="abarrotes_vendidos_resumen" id="res_abarrotes_vendidos" class="form-control texto-lecaroz-naranja form-control-sm mb-2 bg-light border-0 fw-bold" value="0" readonly required>

                  <label for="res_pago_fiado" class="form-label texto-lecaroz-cafe fw-semibold mb-1" style="font-size: 0.72rem;">PAGO DE FIADOS (ABONOS)</label>

                  <input type="number" name="pago_fiado_resumen" id="res_pago_fiado" class="form-control texto-lecaroz-naranja form-control-sm mb-2 bg-light border-0 fw-bold" readonly value="0" required>
                </div>

                <!-- COLUMNA SALIDAS (-) -->
                <div class="col-6">

                  <h6 class="text-center text-danger fw-bold mb-3 bg-danger bg-opacity-10 rounded-pill py-1"><small><i class="bi bi-dash-circle me-1"></i>SALIDAS</small></h6>

                  <label for="res_devolucion" class="form-label texto-lecaroz-cafe fw-semibold mb-1" style="font-size: 0.72rem;">DEVOLUCIONES Y MERMAS</label>

                  <input type="number" name="devolucion_resumen" id="res_devolucion" class="form-control texto-lecaroz-naranja form-control-sm mb-2 bg-light border-0 fw-bold" readonly value="0" required>

                  <label for="res_gastos" class="form-label texto-lecaroz-cafe fw-semibold mb-1" style="font-size: 0.72rem;">GASTOS</label>

                  <input type="number" name="gastos_resumen" id="res_gastos" class="form-control texto-lecaroz-naranja form-control-sm mb-2 bg-light border-0 fw-bold" value="0" readonly required>

                  <label for="res_pan_dejo" class="form-label texto-lecaroz-cafe fw-semibold mb-1" style="font-size: 0.72rem;">PAN DEJADO</label>

                  <input type="number" name="pan_dejo_resumen" id="res_pan_dejo" class="form-control texto-lecaroz-naranja form-control-sm mb-2 bg-light border-0 fw-bold" readonly required>

                  <label for="res_fondo_final" class="form-label texto-lecaroz-cafe fw-semibold mb-1" style="font-size: 0.72rem;">FONDO FINAL</label>

                  <input type="number" name="fondo_retiro" id="res_fondo_final" class="form-control form-control-sm mb-2 rounded-2 texto-lecaroz-naranja entrada-compacta fw-bold" value="<?= $fondo_final ?>" min="0" onchange="sumarTotales()" required>

                  <label for="res_tarjeta" class="form-label texto-lecaroz-cafe fw-semibold mb-1" style="font-size: 0.72rem;">COBRO CON TARJETA</label>

                  <input type="number" name="pago_tarjeta_resumen" id="res_tarjeta" class="form-control texto-lecaroz-naranja form-control-sm mb-2 bg-light border-0 fw-bold" readonly value="0" required>

                  <label for="res_fiado" class="form-label texto-lecaroz-cafe fw-semibold mb-1" style="font-size: 0.72rem;">PAGOS PENDIENTES (FIADOS)</label>

                  <input type="number" name="fiado_resumen" id="res_fiado" class="form-control texto-lecaroz-naranja form-control-sm mb-2 bg-light border-0 fw-bold" value="0" readonly required>
                </div>
              </div>

              <!-- CAJA DE EFECTIVO Y SOBRA/FALTA -->
              <div class="d-flex flex-column gap-3 mt-3 p-3 rounded-3 border" style="background-color: #faf7f2;">

                <div class="px-1">
                  <label for="res_efectivo_entregar" class="form-label text-success d-block text-center fw-bold mb-1" style="font-size: 0.7rem;"> $ EFECTIVO A ENTREGAR</label>

                  <input type="number" name="efectivo_a_entregar" id="res_efectivo_entregar" class="form-control form-control-lg fw-bold text-center entrada-compacta caja-total-positiva shadow-sm" required readonly>
                </div>

                <!-- SOLO APARECE PARA LOS ADMINISTRADORES-->
                <?php if ($tipo_usuario !== 'empleado'): ?>

                  <div class="px-1">
                    <label for="res_para_pagar_bolillos" class="form-label texto-lecaroz-cafe d-block text-center fw-bold mb-1" style="font-size: 0.7rem;">$ DINERO PARA PAGAR BOLILLOS</label>

                    <input type="number" name="sobra" id="res_para_pagar_bolillos" class="form-control form-control-lg texto-lecaroz-cafe fw-bold text-center border-0 shadow-sm" style="background-color: #ffffffe4;" readonly>
                  </div>
                <?php endif; ?>

              </div>

            </div>
          </div>
        </div><!-- AQUI TERMINA RESUMEN -->

      </div>

      <div class="mt-4 text-center pb-3">

        <!-- INPUT OCULTO PARA EL ENVÍO DE LA PETICIÓN AJAX -->
        <input type="hidden" name="accion_principal" value="guardar_corte_ajax">

        <!-- AHORA TODO SE ENVIARA POR AJAX PARA EVITAR LA RECARGA DE LA PAGINA-->
        <button type="button" id="btnGuardarCorte" class="btn boton-naranja btn-lg px-5 py-3 shadow rounded-pill fw-bold" style="letter-spacing: 1px;">
          <i class="bi bi-floppy-fill me-2"></i>GUARDAR CORTE DE TURNO
        </button>

      </div>

    </form>

  </div>

  <?php
  // ==========================================
  // CONSULTAS PARA LOS MODALES DE CATÁLOGOS
  // ==========================================

  // CONSULTA PARA TIPOS DE PRODUCTOS EN LA BD
  $sql_tipos = "SELECT 
  t.id_tipo_producto, 
  t.nombre AS nombre_tipo, 
  c.nombre AS nombre_categoria,
  p.nombre AS nombre_proveedor
  FROM lecaroz_catalogo_tipos_productos_8 t
  JOIN lecaroz_catalogo_categorias_productos_7 c ON t.id_categoria_producto = c.id_categoria_producto
  JOIN lecaroz_catalogo_proveedores_productos_9 p ON t.id_proveedor_producto = p.id_proveedor_producto
  WHERE (t.estado = 'activo') AND (c.estado = 'activo') AND (p.estado = 'activo')
  ORDER BY c.nombre ASC, t.nombre ASC";
  $consulta_tipos = $conexion_bd->prepare($sql_tipos);
  $consulta_tipos->execute();
  $tipos_productos = $consulta_tipos->fetchAll(PDO::FETCH_ASSOC);

  // CONSULTA PARA OBTENER LAS CATEGORIAS DE LOS PRODUCTOS
  $sql_cat = "SELECT 
  id_categoria_producto, 
  nombre 
  FROM lecaroz_catalogo_categorias_productos_7 
  WHERE estado = 'activo' 
  ORDER BY nombre ASC";
  $consulta_cat = $conexion_bd->prepare($sql_cat);
  $consulta_cat->execute();
  $categorias = $consulta_cat->fetchAll(PDO::FETCH_ASSOC);

  // CONSULTA PARA OBTENER LOS PROVEEDORES
  $sql_prov = "SELECT 
  id_proveedor_producto, 
  nombre 
  FROM lecaroz_catalogo_proveedores_productos_9 
  WHERE estado = 'activo' 
  ORDER BY nombre ASC";
  $consulta_prov = $conexion_bd->prepare($sql_prov);
  $consulta_prov->execute();
  $proveedores = $consulta_prov->fetchAll(PDO::FETCH_ASSOC);

  // CONSULTA DEL CATALOGO DE CLIENTES PARA ANALIZAR SI EL CLIENTE YA EXISTE
  $sql_cli = "SELECT 
  nombre 
  FROM lecaroz_catalogo_clientes_13 
  WHERE estado = 'activo'
  ORDER BY nombre ASC";
  $consulta_cli = $conexion_bd->prepare($sql_cli);
  $consulta_cli->execute();
  $lista_clientes = $consulta_cli->fetchAll(PDO::FETCH_ASSOC);

  // CONSULTA DEL CATALOGO DE GASTOS PARA ANALIZAR SI EL GASTO YA EXISTE
  $sql_gas = "SELECT 
  nombre 
  FROM lecaroz_catalogo_tipos_gastos_14
  WHERE estado = 'activo'
  ORDER BY nombre ASC";
  $consulta_gas = $conexion_bd->prepare($sql_gas);
  $consulta_gas->execute();
  $lista_gastos = $consulta_gas->fetchAll(PDO::FETCH_ASSOC);

  // LISTA DE PRODUCTOS QUE EXISTEN PARA CUANDO EL USUARIO ESCRIBA EL NUEVO NOMBRE DEL PRODUCTO A AGREGAR
  $sql_prod = "SELECT 
    p.nombre AS nombre
    FROM lecaroz_catalogo_productos_6 p
    JOIN lecaroz_catalogo_tipos_productos_8 t ON p.id_tipo_producto = t.id_tipo_producto
    JOIN lecaroz_catalogo_categorias_productos_7 cat ON t.id_categoria_producto = cat.id_categoria_producto
    JOIN lecaroz_catalogo_proveedores_productos_9 prov ON t.id_proveedor_producto = prov.id_proveedor_producto
    WHERE (t.id_categoria_producto= 1 OR t.id_categoria_producto= 2 OR t.id_categoria_producto= 3 OR t.id_categoria_producto= 4 OR t.id_categoria_producto= 5) AND (p.estado = 'activo') AND (t.estado = 'activo') AND (prov.estado = 'activo') AND (cat.estado = 'activo')
    ORDER BY prov.nombre ASC, t.nombre ASC, p.nombre ASC";
  $consulta_prod = $conexion_bd->prepare($sql_prod);
  $consulta_prod->execute();
  $lista_productos = $consulta_prod->fetchAll(PDO::FETCH_ASSOC);

  ?>

  <!-- ========================================================================= -->
  <!-- LOGICA DE LOS MODALES SUPERIORES PARA AGREGAR NUEVOS ELEMENTOS A LOS CATÁLOGOS DE LA BD -->
  <!-- ========================================================================= -->

  <!-- MODAL 1 NUEVO CLIENTE BOTON 3 -->
  <div class="modal fade" id="modalNuevoCliente" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <form action="5_lecaroz_empleado_corte.php" method="POST" class="modal-content formulario-catalogo-ajax">
        <input type="hidden" name="accion_catalogo" value="nuevo_cliente">

        <div class="modal-header barra-navegacion-lecaroz text-white">
          <h5 class="modal-title"><i class="bi bi-person-plus-fill me-2"></i>AGREGAR NUEVO CLIENTE</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body">

          <datalist id="dl_clientes">
            <?php foreach ($lista_clientes as $c): ?><option value="<?= htmlspecialchars($c['nombre']) ?>"></option><?php endforeach; ?>
          </datalist>

          <label for="input_nombre_cliente" class="form-label fw-semibold">NOMBRE DEL CLIENTE</label>

          <input type="text" id="input_nombre_cliente" name="nombre_nuevo_cliente" list="dl_clientes" class="form-control entrada-compacta" maxlength="50" autocomplete="off" oninput="validarDuplicado(this, 'dl_clientes', 'aviso_cliente')">
          <small id="aviso_cliente" class="text-danger fw-bold d-none mt-1"><i class="bi bi-exclamation-triangle-fill"></i> Cliente ya registrado.</small>

        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary rounded-pill" data-bs-dismiss="modal">CANCELAR</button>
          <button type="submit" class="btn boton-naranja rounded-pill px-4 btn-guardar">GUARDAR CLIENTE</button>
        </div>

      </form>
    </div>
  </div>

  <!-- MODAL 2 NUEVO CONCEPTO DE GASTO BOTON 4 -->
  <div class="modal fade" id="modalNuevoGasto" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <form action="5_lecaroz_empleado_corte.php" method="POST" class="modal-content formulario-catalogo-ajax">
        <input type="hidden" name="accion_catalogo" value="nuevo_tipo_gasto">

        <div class="modal-header barra-navegacion-lecaroz text-white">
          <h5 class="modal-title"><i class="bi bi-tags-fill me-2"></i>AGREGAR NUEVO CONCEPTO DE GASTO</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body">

          <datalist id="dl_gastos">
            <?php foreach ($lista_gastos as $g): ?><option value="<?= htmlspecialchars($g['nombre']) ?>"></option><?php endforeach; ?>
          </datalist>

          <label class="form-label fw-semibold">NOMBRE DEL CONCEPTO DE GASTO</label>

          <input type="text" name="nombre_nuevo_tipo_gasto" list="dl_gastos" class="form-control entrada-compacta" maxlength="50" autocomplete="off" oninput="validarDuplicado(this, 'dl_gastos', 'aviso_gasto')" required>
          <small id="aviso_gasto" class="text-danger fw-bold d-none mt-1"><i class="bi bi-exclamation-triangle-fill"></i> Concepto ya registrado.</small>

        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary rounded-pill" data-bs-dismiss="modal">CANCELAR</button>
          <button type="submit" class="btn boton-naranja rounded-pill px-4 btn-guardar">GUARDAR CONCEPTO</button>
        </div>

      </form>
    </div>
  </div>

  <!-- MODAL 3 - NUEVO PRODUCTO - BOTON 1 -->
  <!-- modal fade INDICA QUE SERA UN MODAL CON CARACTERISTICAS PARTICULARES Y DESVANECIDO, tabindex="-1" SE UTILIZA PARA QUE EL FOCUS DEL RATON Y TECLADO PASE AL MODAL, aria-hidden="true" INDICA QUE EL MODAL NO ESTA VISIBLE PARA LECTORES DE PANTALLA DE ACCESIBILIDAD-->
  <div class="modal fade" id="modalNuevoProducto" tabindex="-1" aria-hidden="true">
    <!-- SE LE DA UN TAMAÑO Y POSICION DEFINIDOS PARA APARECER EN MEDIO DE LA PANTALLA-->
    <div class="modal-dialog modal-dialog-centered">
      <form action="5_lecaroz_empleado_corte.php" method="POST" class="modal-content formulario-catalogo-ajax">
        <!-- INPUT OCULTO -->
        <input type="hidden" name="accion_catalogo" value="nuevo_producto">

        <div class="modal-header barra-navegacion-lecaroz text-white">
          <h5 class="modal-title"><i class="bi bi-box-seam me-2"></i>AGREGAR NUEVO PRODUCTO</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body">

          <div class="mb-3">

            <datalist id="dl_productos">
              <?php foreach ($lista_productos as $p): ?><option value="<?= htmlspecialchars($p['nombre']) ?>"></option><?php endforeach; ?>
            </datalist>

            <label class="form-label fw-semibold">NOMBRE DEL PRODUCTO</label>

            <input type="text" name="nombre_nuevo_producto" list="dl_productos" class="form-control entrada-compacta" maxlength="50" autocomplete="off" oninput="validarDuplicado(this, 'dl_productos', 'aviso_producto')" required>

            <small id="aviso_producto" class="text-danger fw-bold d-none mt-1"><i class="bi bi-exclamation-triangle-fill"></i> Producto ya registrado.</small>

          </div>

          <div class="mb-3">

            <label class="form-label fw-semibold">TIPO DE PRODUCTO</label>
            <select name="id_tipo_nuevo_producto" class="form-select" required>
              <option value="" disabled selected>Seleccione tipo...</option>
              <?php foreach ($tipos_productos as $tp): ?>
                <option value="<?= $tp['id_tipo_producto'] ?>"><?= htmlspecialchars($tp['nombre_tipo'] . ' (' . $tp['nombre_proveedor'] . ')') ?></option>
              <?php endforeach; ?>
            </select>

          </div>

          <div class="row g-2">
            <div class="col-6">
              <label class="form-label fw-semibold">$ PRECIO DE VENTA AL PUBLICO</label>
              <input type="number" step="1" name="precio_venta_nuevo_producto" class="form-control entrada-compacta" min="0" required>
            </div>

            <div class="col-6">
              <label class="form-label fw-semibold">$ PRECIO DE COMPRA AL PROVEEDOR</label>
              <input type="number" step="0.1" name="precio_compra_nuevo_producto" class="form-control entrada-compacta" min="0" required>
            </div>
          </div>

        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary rounded-pill" data-bs-dismiss="modal">CANCELAR</button>
          <button type="submit" class="btn boton-naranja rounded-pill px-4 btn-guardar">GUARDAR PRODUCTO</button>
        </div>
      </form>
    </div>
  </div>

  <!-- MODAL 4 CATÁLOGO (CATEGORÍA, PROVEEDOR, TIPO DE PRODUCTO) BOTON 2-->
  <div class="modal fade" id="modalAuxiliaresCatalogo" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content">

        <div class="modal-header barra-navegacion-lecaroz text-white">
          <h5 class="modal-title"><i class="bi bi-gear-fill me-2"></i>AGREGAR NUEVA CLASIFICACIÓN DE PRODUCTOS</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body">
          <div class="row g-4">

            <!-- NUEVA CATEGORIA-->
            <div class="col-md-6">

              <datalist id="dl_categorias">
                <?php foreach ($categorias as $c): ?><option value="<?= htmlspecialchars($c['nombre']) ?>"></option><?php endforeach; ?>
              </datalist>

              <form action="5_lecaroz_empleado_corte.php" method="POST" class="formulario-catalogo-ajax">
                <input type="hidden" name="accion_catalogo" value="nueva_categoria_producto">
                <h6 class="fw-bold texto-lecaroz-cafe mb-2">NUEVA CATEGORÍA</h6>

                <div class="input-group input-group-sm">
                  <input type="text" name="nombre_nueva_categoria" list="dl_categorias" class="form-control entrada-compacta" maxlength="50" placeholder="Nombre categoría..." autocomplete="off" oninput="validarDuplicado(this, 'dl_categorias', 'aviso_categoria')" required>
                  <button type="submit" class="btn boton-naranja btn-guardar">GUARDAR</button>
                </div>

                <small id="aviso_categoria" class="text-danger fw-bold d-none mt-1"><i class="bi bi-exclamation-triangle-fill"></i> Categoría ya registrada.</small>

              </form>
            </div>

            <!-- NUEVO PROVEEDOR -->
            <div class="col-md-6">

              <datalist id="dl_proveedores">
                <?php foreach ($proveedores as $p): ?><option value="<?= htmlspecialchars($p['nombre']) ?>"></option><?php endforeach; ?>
              </datalist>

              <form action="5_lecaroz_empleado_corte.php" method="POST" class="formulario-catalogo-ajax">
                <input type="hidden" name="accion_catalogo" value="nuevo_proveedor_producto">
                <h6 class="fw-bold texto-lecaroz-cafe mb-2">NUEVO PROVEEDOR</h6>

                <div class="input-group input-group-sm">
                  <input type="text" name="nombre_nuevo_proveedor" list="dl_proveedores" class="form-control entrada-compacta" maxlength="50" placeholder="Nombre proveedor..." autocomplete="off" oninput="validarDuplicado(this, 'dl_proveedores', 'aviso_proveedor')" required>
                  <button type="submit" class="btn boton-naranja btn-guardar">GUARDAR</button>
                </div>

                <small id="aviso_proveedor" class="text-danger fw-bold d-none mt-1"><i class="bi bi-exclamation-triangle-fill"></i> Proveedor ya registrado.</small>

              </form>
            </div>

            <!-- NUEVO TIPO DE PRODUCTO -->
            <div class="col-md-12 border-bottom pb-3 mt-4">
              <form action="5_lecaroz_empleado_corte.php" method="POST" class="row g-2 align-items-end formulario-catalogo-ajax">
                <input type="hidden" name="accion_catalogo" value="nuevo_tipo_producto">

                <div class="col-12">
                  <h6 class="fw-bold texto-lecaroz-cafe mb-1">NUEVO TIPO DE PRODUCTO</h6>
                </div>

                <div class="col-md-4">

                  <datalist id="dl_tipos">
                    <?php foreach ($tipos_productos as $t): ?><option value="<?= htmlspecialchars($t['nombre_tipo']) ?>"></option><?php endforeach; ?>
                  </datalist>

                  <label class="form-label small">NOMBRE TIPO</label>
                  <input type="text" name="nombre_nuevo_tipo_producto" list="dl_tipos" class="form-control form-control-sm entrada-compacta" maxlength="50" autocomplete="off" oninput="validarDuplicado(this, 'dl_tipos', 'aviso_tipo')" required>

                </div>

                <div class="col-md-3">
                  <label class="form-label small">CATEGORÍA</label>
                  <select name="id_categoria_nuevo_tipo" class="form-select form-select-sm" required>
                    <option value="" disabled selected>Seleccione...</option>
                    <?php foreach ($categorias as $cat): ?>
                      <option value="<?= $cat['id_categoria_producto'] ?>"><?= htmlspecialchars($cat['nombre']) ?></option>
                    <?php endforeach; ?>
                  </select>
                </div>

                <div class="col-md-3">
                  <label class="form-label small">PROVEEDOR</label>
                  <select name="id_proveedor_nuevo_tipo" class="form-select form-select-sm" required>
                    <option value="" disabled selected>Seleccione...</option>
                    <?php foreach ($proveedores as $prov): ?>
                      <option value="<?= $prov['id_proveedor_producto'] ?>"><?= htmlspecialchars($prov['nombre']) ?></option>
                    <?php endforeach; ?>
                  </select>
                </div>

                <div class="col-md-2">
                  <button type="submit" class="btn btn-sm boton-naranja w-100 btn-guardar">AGREGAR</button>
                </div>

                <div class="col-12 mt-1">
                  <small id="aviso_tipo" class="text-danger fw-bold d-none"><i class="bi bi-exclamation-triangle-fill"></i> Tipo de producto ya registrado.</small>
                </div>

              </form>
            </div>

          </div>
        </div>
      </div>
    </div>
  </div>

  <?php

  // ==========================================
  // CONSULTA PARA CATALOGO FOTOGRAFICO DE PANES (CATEGORIAS 1, 2, 3), IN (1,2,3) ES OTRA FORMA DE INDICAR EL OR QUE USE EN LAS CONSULTAS SUPERIORES
  // ==========================================

  $sql_panes_inv = "SELECT 
              p.id_producto, 
              p.nombre, 
              p.precio_venta_publico AS precio, 
              prov.nombre AS proveedor,
              t.nombre AS tipo_producto
              FROM lecaroz_catalogo_productos_6 p
              JOIN lecaroz_catalogo_tipos_productos_8 t ON p.id_tipo_producto = t.id_tipo_producto
              JOIN lecaroz_catalogo_categorias_productos_7 cat ON t.id_categoria_producto = cat.id_categoria_producto
              JOIN lecaroz_catalogo_proveedores_productos_9 prov ON t.id_proveedor_producto = prov.id_proveedor_producto
              WHERE (t.id_categoria_producto IN (1, 2, 3)) 
              AND (p.estado = 'activo') AND (t.estado = 'activo') AND (prov.estado = 'activo') AND (cat.estado = 'activo')
              ORDER BY prov.nombre ASC, t.nombre ASC, p.nombre ASC";

  $consulta_panes = $conexion_bd->prepare($sql_panes_inv);
  $consulta_panes->execute();
  $panes_inventario = $consulta_panes->fetchAll(PDO::FETCH_ASSOC);



  ?>

  <!-- ========================================================================= -->
  <!-- MODAL 5 CATÁLOGO VISUAL DE PANES (FOTOGRAFIAS) -->
  <!-- ========================================================================= -->
  <!-- modal fade ANIMACION AL ABRIR Y CERRAR -->
  <div class="modal fade" id="modalCatalogoVisual" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
      <div class="modal-content" style="background-color: #f4f6f8;">

        <div class="modal-header barra-navegacion-lecaroz text-white">
          <h5 class="modal-title fw-bold"><i class="bi bi-images me-2"></i>CATÁLOGO DE PANES</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body p-4">

          <!-- BUSCADOR FIJO SUPERIOR, position-sticky SIRVE PARA QUE EL BUSCADOR SE MANTENGA EN LA PARTE SUPERIOR AL HACER SCROLL -->
          <div class="position-sticky top-0 pb-3" style="z-index: 10; background-color: #f4f6f8;">
            <div class="input-group input-group-lg shadow-sm rounded-pill overflow-hidden">
              <span class="input-group-text bg-white border-0 text-muted"><i class="bi bi-search"></i></span>
              <input type="text" id="buscador_visual" class="form-control border-0 shadow-none bg-white" placeholder="Buscar pan por nombre...">
            </div>
          </div>

          <!-- GRID O CONTENEDOR DE TARJETAS PARA LAS FOTOGRAFIAS DE LOS PANES -->
          <div class="row g-4" id="contenedor_tarjetas_visuales">

            <?php foreach ($panes_inventario as $pan_visual): // OTRA FORMA DE ESCRIBIR UN FOREACH MAS VISUAL 
            ?>

              <!-- data-nombre SE ENVIA EN MINUSCULAS PARA FACILITAR LA BÚSQUEDA EN JS, SE EVITA INYECCION SQL, tarjeta-visual-item SE UTILIZA PARA IDENTIFICAR CADA TARJETA EN EL JAVASCRIPT -->
              <div class="col-12 col-sm-6 col-md-4 col-xl-3 tarjeta-visual-item" data-nombre="<?= strtolower(htmlspecialchars($pan_visual['nombre'])) ?>">
                <div class="card h-100 shadow-sm border-0 rounded-4 overflow-hidden tarjeta-lecaroz">

                  <!-- IMAGEN DEL PAN -->
                  <div class="bg-white text-center p-2" style="height: 220px;">

                    <!-- SI EXISTE UN ERROR AL CARGAR LA IMAGEN SE CREA EN AUTOMATICO UN EVENTO DE ERROR, onerror SIRVE PARA MANEJAR EL ERROR Y MOSTRAR UNA IMAGEN POR DEFECTO, COMO SE INDICA COMO NULL SE EVITA QUE EL PROGRAMA SE BUCLE EN LA CARGA DE LA IMAGEN SECUNDARIA -->
                    <img src="img/5_catalogo_panes/<?= $pan_visual['id_producto'] ?>.jpg"
                      alt="Foto del pan <?= htmlspecialchars($pan_visual['nombre']) ?>"
                      style="width: 100%; height: 100%; object-fit: contain;"
                      class="imagen-pan-catalogo"
                      onerror="this.onerror=null; this.src='img/5_catalogo_panes/img_defecto.png';"> <!-- SI EXISTIO ERROR INYECTA ESTA IMAGEN POR DEFECTO-->

                  </div>

                  <!-- DATOS DEL PAN DE CADA FOTOGRAFIA -->
                  <div class="card-body text-center p-2 border-top" style="background-color: #faf7f2;">
                    <p class="text-muted small mb-0 fw-bold">#<?= $pan_visual['id_producto'] ?></p>

                    <h6 class="card-title fw-bold texto-lecaroz-naranja mb-1" style="font-size: 0.90rem; line-height: 1.1;">
                      <?= htmlspecialchars($pan_visual['nombre']) ?>
                    </h6>

                    <h6 class="card-title fw-bold texto-lecaroz-cafe mb-1" style="font-size: 0.70rem; line-height: 1.1;">
                      <?= htmlspecialchars($pan_visual['tipo_producto']) ?>
                    </h6>

                    <h6 class="card-title fw-bold mb-1" style="font-size: 0.40rem; line-height: 1.1;">
                      <?= htmlspecialchars($pan_visual['proveedor']) ?>
                    </h6>

                    <p class="card-text fw-black texto-lecaroz-naranja fs-5 mb-0">
                      $<?= $pan_visual['precio'] ?>
                    </p>

                  </div>

                </div>
              </div>
            <?php endforeach; ?>
          </div>

        </div>
      </div>
    </div>
  </div>

  <?php
  //==========================================
  //MODAL 6 EDITAR ELEMENTOS YA GUARDADOS, MODAL DE EDICION DE CATALOGOS
  //==========================================

  // AQUI NO FILTRO POR ACTIVO O INACTIVO, POR SI EL EMPLEADO QUIERE REACTIVARLOS

  // OBTENIENDO CATALOGO DE PRODUCTOS, SOLO ELEMENTOS EDITABLES
  $sql_edit_prod = "SELECT 
  id_producto, 
  nombre, 
  precio_venta_publico, 
  precio_compra_proveedor, 
  id_tipo_producto, 
  estado FROM lecaroz_catalogo_productos_6 ORDER BY nombre ASC";
  $consulta_ep = $conexion_bd->prepare($sql_edit_prod);
  $consulta_ep->execute();
  $edit_productos = $consulta_ep->fetchAll(PDO::FETCH_ASSOC);

  // CATALOGO DE CLIENTES
  $sql_edit_cli = "SELECT 
  id_cliente, 
  nombre, 
  estado FROM lecaroz_catalogo_clientes_13 ORDER BY nombre ASC";
  $consulta_ec = $conexion_bd->prepare($sql_edit_cli);
  $consulta_ec->execute();
  $edit_clientes = $consulta_ec->fetchAll(PDO::FETCH_ASSOC);

  // CATALOGO GASTOS
  $sql_edit_gas = "SELECT 
  id_tipo_gasto, 
  nombre, 
  estado FROM lecaroz_catalogo_tipos_gastos_14 ORDER BY nombre ASC";
  $consulta_eg = $conexion_bd->prepare($sql_edit_gas);
  $consulta_eg->execute();
  $edit_gastos = $consulta_eg->fetchAll(PDO::FETCH_ASSOC);

  // TIPOS DE PRODUCTO
  $sql_edit_tipo = "SELECT 
  id_tipo_producto,
  nombre, 
  id_categoria_producto, 
  id_proveedor_producto, 
  estado FROM lecaroz_catalogo_tipos_productos_8 ORDER BY nombre ASC";
  $consulta_et = $conexion_bd->prepare($sql_edit_tipo);
  $consulta_et->execute();
  $edit_tipos = $consulta_et->fetchAll(PDO::FETCH_ASSOC);

  // CATEGORÍAS
  $sql_edit_cat = "SELECT 
  id_categoria_producto, 
  nombre, 
  estado 
  FROM lecaroz_catalogo_categorias_productos_7 ORDER BY nombre ASC";
  $consulta_ecat = $conexion_bd->prepare($sql_edit_cat);
  $consulta_ecat->execute();
  $edit_categorias = $consulta_ecat->fetchAll(PDO::FETCH_ASSOC);

  // PROVEEDORES
  $sql_edit_prov = "SELECT 
  id_proveedor_producto, 
  nombre, 
  estado 
  FROM lecaroz_catalogo_proveedores_productos_9 ORDER BY nombre ASC";
  $consulta_eprov = $conexion_bd->prepare($sql_edit_prov);
  $consulta_eprov->execute();
  $edit_proveedores = $consulta_eprov->fetchAll(PDO::FETCH_ASSOC);

  ?>

  <!-- ========================================================================= -->
  <!-- MODAL 6 DE EDICIÓN DE ELEMENTOS DE LOS CATALOGOS DEL SISTEMA -->
  <!-- ========================================================================= -->
  <div class="modal fade" id="modalEditarCatalogo" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
      <div class="modal-content" style="background-color: var(--lecaroz-crema);">

        <!-- ENCABEZADO -->
        <div class="modal-header barra-navegacion-lecaroz text-white">
          <h5 class="modal-title fw-bold"><i class="bi bi-pencil-square me-2"></i>EDITAR PRODUCTOS, CLIENTES Y GASTOS</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body p-4">
          <div class="row g-4">

            <!-- ========================================== -->
            <!-- EDITAR CATALOGO DE PRODUCTOS TODA LA PANTALLA -->
            <!-- ========================================== -->
            <div class="col-12 border-bottom pb-4">
              <datalist id="dl_edit_producto"> <!-- DATA LIST DE PRODUCTOS PARA QUE EL EMPLEADO SELECCIONE -->
                <?php foreach ($edit_productos as $p): ?>
                  <option value="#<?= $p['id_producto'] ?> - <?= htmlspecialchars($p['nombre']) ?>"
                    data-id="<?= $p['id_producto'] ?>" data-pv="<?= $p['precio_venta_publico'] ?>" data-pc="<?= $p['precio_compra_proveedor'] ?>" data-tipo="<?= $p['id_tipo_producto'] ?>" data-estado="<?= $p['estado'] ?>"></option>
                <?php endforeach; ?>
              </datalist>

              <form action="6_lecaroz_empleado_corte_BD.php" method="POST" class="formulario-catalogo-ajax row g-3 align-items-end">
                <input type="hidden" name="accion_catalogo" value="editar_producto"><!-- INPUT OCULTO PARA LA ACCIÓN DE EDICIÓN EN LA BASE DE DATOS, ESTE SERA USADO EN EL SWITCH DEL BACKEND -->
                <input type="hidden" name="edit_id_elemento" id="id_prod_edicion" required>

                <div class="col-12">
                  <h6 class="fw-bold texto-lecaroz-cafe m-0"><i class="bi bi-box-seam me-1"></i> EDITAR PRODUCTO</h6>
                </div>

                <div class="col-md-2">
                  <label class="form-label small fw-semibold texto-lecaroz-cafe">BUSCAR PRODUCTO</label>
                  <input type="text" id="buscador_prod_edicion" list="dl_edit_producto" class="form-control form-control-sm entrada-compacta" placeholder="Buscar..." onchange="cargarDatosEdicion(this, 'prod')" autocomplete="off">
                </div>

                <!-- LO DEMAS SE LLEGA GRACIAS A LO SELECCIONADO CON JS -->

                <div class="col-md-2">
                  <label class="form-label small fw-semibold texto-lecaroz-cafe">NOMBRE</label>
                  <input type="text" name="edit_nombre" id="nombre_prod_edicion" class="form-control form-control-sm entrada-compacta" required>
                </div>

                <div class="col-md-2"><!-- SELECT PARA QUE EL EMPLEADO SELECCIONE EL TIPO DE PRODUCTO -->
                  <label class="form-label small fw-semibold texto-lecaroz-cafe">TIPO</label>
                  <select name="edit_tipo" id="tipo_prod_edicion" class="form-select form-select-sm entrada-compacta" required>
                    <?php foreach ($edit_tipos as $t): ?><option value="<?= $t['id_tipo_producto'] ?>"><?= htmlspecialchars($t['nombre']) ?></option><?php endforeach; ?>
                  </select>
                </div>

                <div class="col-md-2">
                  <label class="form-label small fw-semibold texto-lecaroz-cafe">$ VENTA PUBLICO</label>
                  <input type="number" step="1" name="edit_precio_v" id="pv_prod_edicion" class="form-control form-control-sm entrada-compacta" min="0" required>
                </div>

                <div class="col-md-2">
                  <label class="form-label small fw-semibold texto-lecaroz-cafe">$ COMPRA PROVEEDOR</label>
                  <input type="number" step="0.1" name="edit_precio_c" id="pc_prod_edicion" class="form-control form-control-sm entrada-compacta" min="0" required>
                </div>

                <div class="col-md-1">
                  <label class="form-label small fw-semibold texto-lecaroz-cafe">ESTADO</label>
                  <select name="edit_estado" id="estado_prod_edicion" class="form-select form-select-sm entrada-compacta fw-bold" required>
                    <option value="activo" class="text-success">ACTIVO</option>
                    <option value="inactivo" class="text-danger">BAJA</option>
                  </select>
                </div>

                <div class="col-md-1 text-end">
                  <button type="submit" id="btn_guardar_prod" class="btn btn-sm boton-naranja w-100 btn-guardar" disabled>GUARDAR</button>
                </div>

              </form>
            </div>

            <!-- ========================================== -->
            <!-- EDITAR EL CATALOGO DE TIPOS DE PRODUCTOS, TODA LA PANTALLA -->
            <!-- ========================================== -->
            <div class="col-12 border-bottom pb-4">
              <datalist id="dl_edit_tipo">
                <?php foreach ($edit_tipos as $t): ?>
                  <option value="#<?= $t['id_tipo_producto'] ?> - <?= htmlspecialchars($t['nombre']) ?>"
                    data-id="<?= $t['id_tipo_producto'] ?>" data-cat="<?= $t['id_categoria_producto'] ?>" data-prov="<?= $t['id_proveedor_producto'] ?>" data-estado="<?= $t['estado'] ?>"></option>
                <?php endforeach; ?>
              </datalist>

              <form action="6_lecaroz_empleado_corte_BD.php" method="POST" class="formulario-catalogo-ajax row g-3 align-items-end">
                <input type="hidden" name="accion_catalogo" value="editar_tipo">
                <input type="hidden" name="edit_id_elemento" id="id_tipo_edicion" required>

                <div class="col-12">
                  <h6 class="fw-bold texto-lecaroz-cafe m-0"><i class="bi bi-diagram-3 me-1"></i> EDITAR TIPO DE PRODUCTO</h6>
                </div>

                <div class="col-md-3">
                  <label class="form-label small fw-semibold texto-lecaroz-cafe">BUSCAR TIPO</label>
                  <input type="text" id="buscador_tipo_edicion" list="dl_edit_tipo" class="form-control form-control-sm entrada-compacta" placeholder="Buscar..." onchange="cargarDatosEdicion(this, 'tipo')" autocomplete="off">
                </div>

                <div class="col-md-2">
                  <label class="form-label small fw-semibold texto-lecaroz-cafe">NOMBRE</label>
                  <input type="text" name="edit_nombre" id="nombre_tipo_edicion" class="form-control form-control-sm entrada-compacta" required>
                </div>

                <div class="col-md-2">
                  <label class="form-label small fw-semibold texto-lecaroz-cafe">CATEGORÍA</label>
                  <select name="edit_categoria" id="cat_tipo_edicion" class="form-select form-select-sm entrada-compacta" required>
                    <?php foreach ($edit_categorias as $c): ?><option value="<?= $c['id_categoria_producto'] ?>"><?= htmlspecialchars($c['nombre']) ?></option><?php endforeach; ?>
                  </select>
                </div>

                <div class="col-md-2">
                  <label class="form-label small fw-semibold texto-lecaroz-cafe">PROVEEDOR</label>
                  <select name="edit_proveedor" id="prov_tipo_edicion" class="form-select form-select-sm entrada-compacta" required>
                    <?php foreach ($edit_proveedores as $p): ?><option value="<?= $p['id_proveedor_producto'] ?>"><?= htmlspecialchars($p['nombre']) ?></option><?php endforeach; ?>
                  </select>
                </div>

                <div class="col-md-2">
                  <label class="form-label small fw-semibold texto-lecaroz-cafe">ESTADO</label>
                  <select name="edit_estado" id="estado_tipo_edicion" class="form-select form-select-sm entrada-compacta fw-bold" required>
                    <option value="activo" class="text-success">ACTIVO</option>
                    <option value="inactivo" class="text-danger">BAJA</option>
                  </select>
                </div>

                <div class="col-md-1 text-end">
                  <button type="submit" id="btn_guardar_tipo" class="btn btn-sm boton-naranja w-100 btn-guardar" disabled>GUARDAR</button>
                </div>
              </form>
            </div>

            <!-- ========================================== -->
            <!-- EDITAR CATALOGO DE CATEGORIA -->
            <!-- ========================================== -->
            <div class="col-md-6 border-end pe-4 border-bottom pb-4">
              <datalist id="dl_edit_categoria">
                <?php foreach ($edit_categorias as $c): ?>
                  <option value="#<?= $c['id_categoria_producto'] ?> - <?= htmlspecialchars($c['nombre']) ?>" data-id="<?= $c['id_categoria_producto'] ?>" data-estado="<?= $c['estado'] ?>"></option>
                <?php endforeach; ?>
              </datalist>

              <form action="6_lecaroz_empleado_corte_BD.php" method="POST" class="formulario-catalogo-ajax row g-2 align-items-end">
                <input type="hidden" name="accion_catalogo" value="editar_categoria">
                <input type="hidden" name="edit_id_elemento" id="id_cat_edicion" required>

                <div class="col-12">
                  <h6 class="fw-bold texto-lecaroz-cafe m-0"><i class="bi bi-collection me-1"></i> EDITAR CATEGORÍA</h6>
                </div>

                <div class="col-md-4">
                  <label class="form-label small fw-semibold texto-lecaroz-cafe">BUSCAR</label>
                  <input type="text" list="dl_edit_categoria" class="form-control form-control-sm entrada-compacta" onchange="cargarDatosEdicion(this, 'cat')" autocomplete="off">
                </div>

                <div class="col-md-4">
                  <label class="form-label small fw-semibold texto-lecaroz-cafe">NOMBRE</label>
                  <input type="text" name="edit_nombre" id="nombre_cat_edicion" class="form-control form-control-sm entrada-compacta" required>
                </div>

                <div class="col-md-2">
                  <label class="form-label small fw-semibold texto-lecaroz-cafe">ESTADO</label>
                  <select name="edit_estado" id="estado_cat_edicion" class="form-select form-select-sm entrada-compacta" required>
                    <option value="activo">ACTIVO</option>
                    <option value="inactivo">BAJA</option>
                  </select>
                </div>

                <div class="col-md-2 text-end">
                  <button type="submit" id="btn_guardar_cat" class="btn btn-sm boton-naranja w-100 btn-guardar" disabled>GUARDAR</button>
                </div>
              </form>
            </div>

            <!-- ========================================== -->
            <!-- EDITAR PROVEEDOR -->
            <!-- ========================================== -->
            <div class="col-md-6 ps-4 border-bottom pb-4">
              <datalist id="dl_edit_proveedor">
                <?php foreach ($edit_proveedores as $p): ?>
                  <option value="#<?= $p['id_proveedor_producto'] ?> - <?= htmlspecialchars($p['nombre']) ?>" data-id="<?= $p['id_proveedor_producto'] ?>" data-estado="<?= $p['estado'] ?>"></option>
                <?php endforeach; ?>
              </datalist>

              <form action="6_lecaroz_empleado_corte_BD.php" method="POST" class="formulario-catalogo-ajax row g-2 align-items-end">
                <input type="hidden" name="accion_catalogo" value="editar_proveedor">
                <input type="hidden" name="edit_id_elemento" id="id_prov_edicion" required>

                <div class="col-12">
                  <h6 class="fw-bold texto-lecaroz-cafe m-0"><i class="bi bi-truck me-1"></i> EDITAR PROVEEDOR</h6>
                </div>

                <div class="col-md-4">
                  <label class="form-label small fw-semibold texto-lecaroz-cafe">BUSCAR</label>
                  <input type="text" list="dl_edit_proveedor" class="form-control form-control-sm entrada-compacta" onchange="cargarDatosEdicion(this, 'prov')" autocomplete="off">
                </div>

                <div class="col-md-4">
                  <label class="form-label small fw-semibold texto-lecaroz-cafe">NOMBRE</label>
                  <input type="text" name="edit_nombre" id="nombre_prov_edicion" class="form-control form-control-sm entrada-compacta" required>
                </div>

                <div class="col-md-2">
                  <label class="form-label small fw-semibold texto-lecaroz-cafe">ESTADO</label>
                  <select name="edit_estado" id="estado_prov_edicion" class="form-select form-select-sm entrada-compacta" required>
                    <option value="activo">ACTIVO</option>
                    <option value="inactivo">BAJA</option>
                  </select>
                </div>

                <div class="col-md-2 text-end">
                  <button type="submit" id="btn_guardar_prov" class="btn btn-sm boton-naranja w-100 btn-guardar" disabled>GUARDAR</button>
                </div>
              </form>
            </div>

            <!-- ========================================== -->
            <!-- EDITAR CATALOGO DE CLIENTES -->
            <!-- ========================================== -->
            <div class="col-md-6 border-end pe-4">
              <datalist id="dl_edit_cliente">
                <?php foreach ($edit_clientes as $c): ?>
                  <option value="#<?= $c['id_cliente'] ?> - <?= htmlspecialchars($c['nombre']) ?>" data-id="<?= $c['id_cliente'] ?>" data-estado="<?= $c['estado'] ?>"></option>
                <?php endforeach; ?>
              </datalist>

              <form action="6_lecaroz_empleado_corte_BD.php" method="POST" class="formulario-catalogo-ajax row g-2 align-items-end">
                <input type="hidden" name="accion_catalogo" value="editar_cliente">
                <input type="hidden" name="edit_id_elemento" id="id_cli_edicion" required>

                <div class="col-12">
                  <h6 class="fw-bold texto-lecaroz-cafe m-0"><i class="bi bi-person-badge me-1"></i> EDITAR CLIENTE</h6>
                </div>

                <div class="col-md-4">
                  <label class="form-label small fw-semibold texto-lecaroz-cafe">BUSCAR</label>
                  <input type="text" list="dl_edit_cliente" class="form-control form-control-sm entrada-compacta" onchange="cargarDatosEdicion(this, 'cli')" autocomplete="off">
                </div>

                <div class="col-md-4">
                  <label class="form-label small fw-semibold texto-lecaroz-cafe">NOMBRE</label>
                  <input type="text" name="edit_nombre" id="nombre_cli_edicion" class="form-control form-control-sm entrada-compacta" required>
                </div>

                <div class="col-md-2">
                  <label class="form-label small fw-semibold texto-lecaroz-cafe">ESTADO</label>
                  <select name="edit_estado" id="estado_cli_edicion" class="form-select form-select-sm entrada-compacta" required>
                    <option value="activo">ACTIVO</option>
                    <option value="inactivo">BAJA</option>
                  </select>
                </div>

                <div class="col-md-2 text-end">
                  <button type="submit" id="btn_guardar_cli" class="btn btn-sm boton-naranja w-100 btn-guardar" disabled>GUARDAR</button>
                </div>

              </form>
            </div>

            <!-- ========================================== -->
            <!-- EDITAR CATALOGO DE GASTOS -->
            <!-- ========================================== -->
            <div class="col-md-6 ps-4">
              <datalist id="dl_edit_gasto">
                <?php foreach ($edit_gastos as $g): ?>
                  <option value="#<?= $g['id_tipo_gasto'] ?> - <?= htmlspecialchars($g['nombre']) ?>" data-id="<?= $g['id_tipo_gasto'] ?>" data-estado="<?= $g['estado'] ?>"></option>
                <?php endforeach; ?>
              </datalist>

              <form action="6_lecaroz_empleado_corte_BD.php" method="POST" class="formulario-catalogo-ajax row g-2 align-items-end">
                <input type="hidden" name="accion_catalogo" value="editar_gasto">
                <input type="hidden" name="edit_id_elemento" id="id_gas_edicion" required>

                <div class="col-12">
                  <h6 class="fw-bold texto-lecaroz-cafe m-0"><i class="bi bi-tags me-1"></i> EDITAR GASTO</h6>
                </div>

                <div class="col-md-4">
                  <label class="form-label small fw-semibold texto-lecaroz-cafe">BUSCAR</label>
                  <input type="text" list="dl_edit_gasto" class="form-control form-control-sm entrada-compacta" onchange="cargarDatosEdicion(this, 'gas')" autocomplete="off">
                </div>

                <div class="col-md-4">
                  <label class="form-label small fw-semibold texto-lecaroz-cafe">NOMBRE</label>
                  <input type="text" name="edit_nombre" id="nombre_gas_edicion" class="form-control form-control-sm entrada-compacta" required>
                </div>

                <div class="col-md-2">
                  <label class="form-label small fw-semibold texto-lecaroz-cafe">ESTADO</label>
                  <select name="edit_estado" id="estado_gas_edicion" class="form-select form-select-sm entrada-compacta" required>
                    <option value="activo">ACTIVO</option>
                    <option value="inactivo">BAJA</option>
                  </select>
                </div>

                <div class="col-md-2 text-end">
                  <button type="submit" id="btn_guardar_gas" class="btn btn-sm boton-naranja w-100 btn-guardar" disabled>GUARDAR</button>
                </div>
              </form>
            </div>

          </div> <!-- FIN ROW PRINCIPAL -->
        </div> <!-- FIN MODAL BODY -->
      </div>
    </div>
  </div>

  <script src="js/sweetalert2.all.min.js?v=<?php echo time(); ?>"></script>
  <script src="js/bootstrap.bundle.min.js?v=<?php echo time(); ?>"></script>
  <script src="js/5_lecaroz_empleado_corte.js?v=<?php echo time(); ?>"></script>

</body>

</html>