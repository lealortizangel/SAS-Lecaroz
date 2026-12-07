<?php

session_start();

//INDICANDO QUE SE USARA PARA ENVIO DE RESPUESTA A JS PARA AJAX
header('Content-Type: application/json');

require_once '1_conexion_BD.php'; // CREA LA CONEXIÓN A LA BASE DE DATOS Y VERIFICA SI ES CORRECTA O NO, SE USA UNA VEZ
require_once '2_validar_datos.php'; // VERIFICA QUE LOS DATOS SEAN CORRECTOS ANTES DE INGRESAR A LA BD USA POO

// CREANDO OBJETO PARA VALIDAR
$validador = new validador_de_datos;

// =========================================================================
// LOGICA PARA GUARDAR MODALES DE CATÁLOGOS POR AJAX
// =========================================================================
// VERIFICA SI LA PETICION ES POST Y SI EXISTE EL CAMPO accion_catalogo (EL name DE LOS MODALES), SI NO EXISTE SE IGNORA TODO EL BLOQUE DE CODIGO
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accion_catalogo'])) {

    $accion = $_POST['accion_catalogo']; //INDICA SOBRE QUE MODAL SE ESTA TRABAJANDO, RECIBE SU VALUE DEL NAME
    $respuesta = ['estatus' => 'error', 'mensaje' => 'Acción no válida.']; //INICIALIZANDO RESPUESTA POR DEFECTO

    try {
        switch ($accion) {

            // GUARDAR NUEVO PRODUCTO
            case 'nuevo_producto':
                $nombre = $_POST['nombre_nuevo_producto'];
                $validador->texto_longmax_nvacio($nombre, 'nombre_nuevo_producto');

                $id_tipo = $_POST['id_tipo_nuevo_producto'];
                $validador->entero_pos_mayori_cero($id_tipo, 'id_tipo_nuevo_producto');

                $precio_v = $_POST['precio_venta_nuevo_producto'];
                $validador->entero_pos_mayori_cero($precio_v, 'precio_venta_nuevo_producto');

                $precio_c = $_POST['precio_compra_nuevo_producto'];
                $validador->decimal_pos_mayori_cero($precio_c, 'precio_compra_nuevo_producto');

                $sql = "INSERT INTO lecaroz_catalogo_productos_6 (
                nombre, 
                id_tipo_producto, 
                precio_venta_publico, 
                precio_compra_proveedor
                ) VALUES (
                :nombre, :id_tipo, :precio_v, :precio_c)";
                $consulta = $conexion_bd->prepare($sql);
                $consulta->bindParam(':nombre', $nombre, PDO::PARAM_STR);
                $consulta->bindParam(':id_tipo', $id_tipo, PDO::PARAM_INT);
                $consulta->bindParam(':precio_v', $precio_v, PDO::PARAM_INT);
                $consulta->bindParam(':precio_c', $precio_c, PDO::PARAM_STR);
                $consulta->execute();
                $respuesta = ['estatus' => 'ok', 'mensaje' => 'Producto guardado en el catálogo exitosamente.'];
                break;

            // GUARDANDO NUEVA CATEGORÍA DE PRODUCTO
            case 'nueva_categoria_producto':
                $nombre = $_POST['nombre_nueva_categoria'];
                $validador->texto_longmax_nvacio($nombre, 'nombre_nueva_categoria');

                $sql = "INSERT INTO lecaroz_catalogo_categorias_productos_7 (nombre) VALUES (:nombre)";
                $consulta = $conexion_bd->prepare($sql);
                $consulta->bindParam(':nombre', $nombre, PDO::PARAM_STR);
                $consulta->execute();
                $respuesta = ['estatus' => 'ok', 'mensaje' => 'Categoría registrada exitosamente.'];
                break;

            // GUARDANDO NUEVO PROVEEDOR DE PRODUCTO
            case 'nuevo_proveedor_producto':
                $nombre = $_POST['nombre_nuevo_proveedor'];
                $validador->texto_longmax_nvacio($nombre, 'nombre_nuevo_proveedor');

                $sql = "INSERT INTO lecaroz_catalogo_proveedores_productos_9 (nombre) VALUES (:nombre)";
                $stmt = $conexion_bd->prepare($sql);
                $stmt->bindParam(':nombre', $nombre, PDO::PARAM_STR);
                $stmt->execute();
                $respuesta = ['estatus' => 'ok', 'mensaje' => 'Proveedor registrado exitosamente.'];
                break;

            // GUARDANDO NUEVO TIPO DE PRODUCTO
            case 'nuevo_tipo_producto':
                $nombre = $_POST['nombre_nuevo_tipo_producto'];
                $validador->texto_longmax_nvacio($nombre, 'nombre_nuevo_tipo_producto');

                $id_cat = $_POST['id_categoria_nuevo_tipo'];
                $validador->entero_pos_mayori_cero($id_cat, 'id_categoria_nuevo_tipo');

                $id_prov = $_POST['id_proveedor_nuevo_tipo'];
                $validador->entero_pos_mayori_cero($id_prov, 'id_proveedor_nuevo_tipo');

                $sql = "INSERT INTO lecaroz_catalogo_tipos_productos_8 (
                nombre, 
                id_categoria_producto, 
                id_proveedor_producto
                ) VALUES (:nombre, :id_cat, :id_prov)";
                $consulta = $conexion_bd->prepare($sql);
                $consulta->bindParam(':nombre', $nombre, PDO::PARAM_STR);
                $consulta->bindParam(':id_cat', $id_cat, PDO::PARAM_INT);
                $consulta->bindParam(':id_prov', $id_prov, PDO::PARAM_INT);
                $consulta->execute();
                $respuesta = ['estatus' => 'ok', 'mensaje' => 'Tipo de producto registrado exitosamente.'];
                break;

            // GUARDANDO NUEVO CLIENTE
            case 'nuevo_cliente':
                $nombre = $_POST['nombre_nuevo_cliente'];
                $validador->texto_longmax_nvacio($nombre, 'nombre_nuevo_cliente');

                $sql = "INSERT INTO lecaroz_catalogo_clientes_13 (nombre) VALUES (:nombre)";
                $stmt = $conexion_bd->prepare($sql);
                $stmt->bindParam(':nombre', $nombre, PDO::PARAM_STR);
                $stmt->execute();
                $respuesta = ['estatus' => 'ok', 'mensaje' => 'El cliente ha sido registrado exitosamente.'];
                break;

            // GUARDANDO NUEVO CONCEPTO DE GASTO
            case 'nuevo_tipo_gasto':
                $nombre = $_POST['nombre_nuevo_tipo_gasto'];
                $validador->texto_longmax_nvacio($nombre, 'nombre_nuevo_tipo_gasto');

                $sql = "INSERT INTO lecaroz_catalogo_tipos_gastos_14 (nombre) VALUES (:nombre)";
                $stmt = $conexion_bd->prepare($sql);
                $stmt->bindParam(':nombre', $nombre, PDO::PARAM_STR);
                $stmt->execute();
                $respuesta = ['estatus' => 'ok', 'mensaje' => 'Concepto de gasto registrado exitosamente.'];
                break;

            // ========================================================
            // CASOS DE EDICIÓN DEL MODAL EDITAR PRODUCTOS, CLIENTES Y GASTOS
            // ========================================================

            case 'editar_producto':

                $id = $_POST['edit_id_elemento'];
                $validador->entero_pos_mayori_cero($id, 'edit_id_elemento');

                $nom = $_POST['edit_nombre'];
                $validador->texto_longmax_nvacio($nom, 'edit_nombre');

                $pv = $_POST['edit_precio_v'];
                $validador->entero_pos_mayori_cero($pv, 'edit_precio_v');

                $pc = $_POST['edit_precio_c'];
                $validador->decimal_pos_mayori_cero($pc, 'edit_precio_c');

                $tipo = $_POST['edit_tipo'];
                $validador->entero_pos_mayori_cero($tipo, 'edit_tipo');

                $est = $_POST['edit_estado'];
                $validador->texto_longmax_nvacio($est, 'edit_estado');

                $sql = "UPDATE lecaroz_catalogo_productos_6 
                        SET nombre = :nom, 
                        id_tipo_producto = :tipo, 
                        precio_venta_publico = :pv, 
                        precio_compra_proveedor = :pc, 
                        estado = :est 
                        WHERE id_producto = :id";

                $consulta = $conexion_bd->prepare($sql);
                $consulta->bindParam(':nom', $nom, PDO::PARAM_STR);
                $consulta->bindParam(':tipo', $tipo, PDO::PARAM_INT);
                $consulta->bindParam(':pv', $pv, PDO::PARAM_INT);
                $consulta->bindParam(':pc', $pc, PDO::PARAM_STR); //DECIMAL
                $consulta->bindParam(':est', $est, PDO::PARAM_STR);
                $consulta->bindParam(':id', $id, PDO::PARAM_INT);
                $consulta->execute();

                $respuesta = ['estatus' => 'ok', 'mensaje' => 'Producto actualizado correctamente.'];
                break;

            case 'editar_tipo':

                $id = $_POST['edit_id_elemento'];
                $validador->entero_pos_mayori_cero($id, 'edit_id_elemento');

                $nom = $_POST['edit_nombre'];
                $validador->texto_longmax_nvacio($nom, 'edit_nombre');

                $cat = $_POST['edit_categoria'];
                $validador->entero_pos_mayori_cero($cat, 'edit_categoria');

                $prov = $_POST['edit_proveedor'];
                $validador->entero_pos_mayori_cero($prov, 'edit_proveedor');

                $est = $_POST['edit_estado'];
                $validador->texto_longmax_nvacio($est, 'edit_estado');

                $sql = "UPDATE lecaroz_catalogo_tipos_productos_8 
                        SET nombre = :nom, 
                        id_categoria_producto = :cat, 
                        id_proveedor_producto = :prov, 
                        estado = :est 
                        WHERE id_tipo_producto = :id";

                $consulta = $conexion_bd->prepare($sql);
                $consulta->bindParam(':nom', $nom, PDO::PARAM_STR);
                $consulta->bindParam(':cat', $cat, PDO::PARAM_INT);
                $consulta->bindParam(':prov', $prov, PDO::PARAM_INT);
                $consulta->bindParam(':est', $est, PDO::PARAM_STR);
                $consulta->bindParam(':id', $id, PDO::PARAM_INT);
                $consulta->execute();

                $respuesta = ['estatus' => 'ok', 'mensaje' => 'Tipo de producto actualizado correctamente.'];
                break;

            case 'editar_categoria':

                $id = $_POST['edit_id_elemento'];
                $validador->entero_pos_mayori_cero($id, 'edit_id_elemento');

                $nom = $_POST['edit_nombre'];
                $validador->texto_longmax_nvacio($nom, 'edit_nombre');

                $est = $_POST['edit_estado'];
                $validador->texto_longmax_nvacio($est, 'edit_estado');

                $sql = "UPDATE lecaroz_catalogo_categorias_productos_7 
                        SET nombre = :nom, estado = :est 
                        WHERE id_categoria_producto = :id";

                $consulta = $conexion_bd->prepare($sql);
                $consulta->bindParam(':nom', $nom, PDO::PARAM_STR);
                $consulta->bindParam(':est', $est, PDO::PARAM_STR);
                $consulta->bindParam(':id', $id, PDO::PARAM_INT);
                $consulta->execute();

                $respuesta = ['estatus' => 'ok', 'mensaje' => 'Categoría actualizada correctamente.'];
                break;

            case 'editar_proveedor':

                $id = $_POST['edit_id_elemento'];
                $validador->entero_pos_mayori_cero($id, 'edit_id_elemento');

                $nom = $_POST['edit_nombre'];
                $validador->texto_longmax_nvacio($nom, 'edit_nombre');

                $est = $_POST['edit_estado'];
                $validador->texto_longmax_nvacio($est, 'edit_estado');

                $sql = "UPDATE lecaroz_catalogo_proveedores_productos_9 
                        SET nombre = :nom, estado = :est 
                        WHERE id_proveedor_producto = :id";

                $consulta = $conexion_bd->prepare($sql);
                $consulta->bindParam(':nom', $nom, PDO::PARAM_STR);
                $consulta->bindParam(':est', $est, PDO::PARAM_STR);
                $consulta->bindParam(':id', $id, PDO::PARAM_INT);
                $consulta->execute();

                $respuesta = ['estatus' => 'ok', 'mensaje' => 'Proveedor actualizado correctamente.'];
                break;

            case 'editar_cliente':

                $id = $_POST['edit_id_elemento'];
                $validador->entero_pos_mayori_cero($id, 'edit_id_elemento');

                $nom = $_POST['edit_nombre'];
                $validador->texto_longmax_nvacio($nom, 'edit_nombre');

                $est = $_POST['edit_estado'];
                $validador->texto_longmax_nvacio($est, 'edit_estado');

                $sql = "UPDATE lecaroz_catalogo_clientes_13 
                        SET nombre = :nom, estado = :est 
                        WHERE id_cliente = :id";

                $consulta = $conexion_bd->prepare($sql);
                $consulta->bindParam(':nom', $nom, PDO::PARAM_STR);
                $consulta->bindParam(':est', $est, PDO::PARAM_STR);
                $consulta->bindParam(':id', $id, PDO::PARAM_INT);
                $consulta->execute();

                $respuesta = ['estatus' => 'ok', 'mensaje' => 'Cliente actualizado correctamente.'];
                break;

            case 'editar_gasto':

                $id = $_POST['edit_id_elemento'];
                $validador->entero_pos_mayori_cero($id, 'edit_id_elemento');

                $nom = $_POST['edit_nombre'];
                $validador->texto_longmax_nvacio($nom, 'edit_nombre');

                $est = $_POST['edit_estado'];
                $validador->texto_longmax_nvacio($est, 'edit_estado');

                $sql = "UPDATE lecaroz_catalogo_tipos_gastos_14 
                        SET nombre = :nom, estado = :est 
                        WHERE id_tipo_gasto = :id";

                $consulta = $conexion_bd->prepare($sql);
                $consulta->bindParam(':nom', $nom, PDO::PARAM_STR);
                $consulta->bindParam(':est', $est, PDO::PARAM_STR);
                $consulta->bindParam(':id', $id, PDO::PARAM_INT);
                $consulta->execute();

                $respuesta = ['estatus' => 'ok', 'mensaje' => 'Concepto de gasto actualizado correctamente.'];
                break;
        }
    } catch (PDOException $e) {
        $respuesta = ['estatus' => 'error', 'mensaje' => 'Error de BD . "' . $e->getMessage() . '": Talvez el registro ya existe.'];
    }

    // CONVERTIR LA RESPUESTA A JSON Y ENVIARLA AL CLIENTE (AJAX)
    echo json_encode($respuesta);
    exit;
}

// =========================================================================
// LÓGICA PARA GUARDAR CORTE DE CAJA
// =========================================================================

// VERIFICANDO QUE LA PETICION SEA VALIDA, VENGA DEL FORMULARIO Y QUE EL BOTON DE GUARDAR CORTE HAYA SIDO PRESIONADO
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['accion_principal']) || $_POST['accion_principal'] !== 'guardar_corte_ajax') {
    echo json_encode(['estatus' => 'error', 'mensaje' => 'Petición no válida.']);
    exit; //NO EJECUTA NADA MAS SI NO ES UNA PETICION VALIDA
}

//tri POR SI EXISTE ERROR EN LA BD, SE HACE UN ROLLBACK Y NO SE GUARDA NADA, PARA EVITAR DATOS INCOMPLETOS O ERRONEOS
try {

    // GUARDANDO LAS VARIABLES DE SESION EN VARIABLES LOCALES PARA USO POSTERIOR, TODAS SON VALIDADAS POR EL OBJETO $validador
    $id_usuario = $_SESSION['id_usuario_is'];
    $validador->entero_pos_mayori_cero($id_usuario, 'id_usuario');

    $id_sucursal = $_SESSION['id_sucursal_is'];
    $validador->entero_pos_mayori_cero($id_sucursal, 'id_sucursal');

    //GUARDANDO LA TABLA DE lecaroz_cortes_5, QUE ES EL REGISTRO DEL CORTE, CON LOS TOTALES DEL RESUMEN
    $turno = $_POST['turno'];
    $validador->texto_longmax_nvacio($turno, 'turno');

    $monto_pan_encuentro = $_POST['pan_encuentro'];
    $validador->entero_pos_mayori_cero($monto_pan_encuentro, 'monto_pan_encuentro');

    $monto_pan_blanco = $_POST['pan_blanco_resumen'];
    $validador->entero_pos_mayori_cero($monto_pan_blanco, 'monto_pan_blanco');

    $monto_pan_comprado = $_POST['pan_comprado_resumen'];
    $validador->entero_pos_mayori_cero($monto_pan_comprado, 'monto_pan_comprado');

    $fondo_inicial = $_POST['fondo_inicial'];
    $validador->entero_pos_mayori_cero($fondo_inicial, 'fondo_inicial');

    $monto_merma = $_POST['devolucion_resumen'];
    $validador->entero_pos_mayori_cero($monto_merma, 'monto_merma');

    $monto_gasto = $_POST['gastos_resumen'];
    $validador->entero_pos_mayori_cero($monto_gasto, 'monto_gasto');

    $monto_pan_dejo = $_POST['pan_dejo_resumen'];
    $validador->entero_pos_mayori_cero($monto_pan_dejo, 'monto_pan_dejo');

    $fondo_final = $_POST['fondo_retiro'];
    $validador->entero_pos_mayori_cero($fondo_final, 'fondo_final');

    $efectivo_a_entregar = $_POST['efectivo_a_entregar'];
    $validador->entero_pos_mayori_cero($efectivo_a_entregar, 'efectivo_a_entregar');

    $monto_bolsa_vendida = $_POST['bolsa_vendida_resumen'];
    $validador->entero_pos_mayori_cero($monto_bolsa_vendida, 'monto_bolsa_vendida');

    $monto_abarrotes = $_POST['abarrotes_vendidos_resumen'];
    $validador->entero_pos_mayori_cero($monto_abarrotes, 'monto_abarrotes');

    $monto_tarjeta = $_POST['pago_tarjeta_resumen'];
    $validador->entero_pos_mayori_cero($monto_tarjeta, 'monto_tarjeta');

    $monto_fiado = $_POST['fiado_resumen'];
    $validador->entero_pos_mayori_cero($monto_fiado, 'monto_fiado');

    $monto_pago_fiado = $_POST['pago_fiado_resumen'];
    $validador->entero_pos_mayori_cero($monto_pago_fiado, 'monto_pago_fiado');

    // INICIA TRANSACTION PARA QUE TODAS LAS CONSULTAS SEAN ATOMICAS, SI ALGUNA FALLA SE HACE UN ROLLBACK Y NO SE GUARDA NADA
    //TODAS LAS CONSULTAS COMO INSERT, UPDATE o DELETE, ETC, SE EJECUTAN EN ESTADO TEMPORAL, SI ALGUNA CONSULTA FALLA SE PUEDE EJECUTAR UN rollback() Y NADA SE GUARDA, SI TODO SALE BIEN SE EJECUTA UN commit() Y SE GUARDA TODO EN LA BD
    $conexion_bd->beginTransaction();

    // INSERTANDO EL CORTE EN LA TABLA PRINCIPAL lecaroz_cortes_5, QUE ES EL REGISTRO DEL CORTE, CON LOS TOTALES DEL RESUMEN
    $sql_corte = "INSERT INTO lecaroz_cortes_5 (
        id_usuario, 
        id_sucursal_historico, 
        turno, 
        monto_pan_encuentro, 
        monto_pan_blanco,
        monto_pan_comprado, 
        fondo_inicial, 
        monto_merma, 
        monto_gasto, 
        monto_pan_dejo, 
        fondo_final, 
        efectivo, 
        monto_bolsa_vendida, 
        monto_abarrotes_vendidos, 
        monto_cobro_tarjeta,
        monto_fiado, 
        monto_pago_fiado
    ) VALUES (
        :idus, :idsuc, :tur, :me, :mb, :mc, :fi, :mm, :mg, :md, :ff, :ef, :mbv, :ma, :mt, :mf, :mpf
    )";

    $consulta_corte = $conexion_bd->prepare($sql_corte);

    $consulta_corte->bindParam(':idus', $id_usuario, PDO::PARAM_INT);
    $consulta_corte->bindParam(':idsuc', $id_sucursal, PDO::PARAM_INT);
    $consulta_corte->bindParam(':tur', $turno, PDO::PARAM_STR);
    $consulta_corte->bindParam(':me', $monto_pan_encuentro, PDO::PARAM_INT);
    $consulta_corte->bindParam(':mb', $monto_pan_blanco, PDO::PARAM_INT);
    $consulta_corte->bindParam(':mc', $monto_pan_comprado, PDO::PARAM_INT);
    $consulta_corte->bindParam(':fi', $fondo_inicial, PDO::PARAM_INT);
    $consulta_corte->bindParam(':mm', $monto_merma, PDO::PARAM_INT);
    $consulta_corte->bindParam(':mg', $monto_gasto, PDO::PARAM_INT);
    $consulta_corte->bindParam(':md', $monto_pan_dejo, PDO::PARAM_INT);
    $consulta_corte->bindParam(':ff', $fondo_final, PDO::PARAM_INT);
    $consulta_corte->bindParam(':ef', $efectivo_a_entregar, PDO::PARAM_INT);
    $consulta_corte->bindParam(':mbv', $monto_bolsa_vendida, PDO::PARAM_INT);
    $consulta_corte->bindParam(':ma', $monto_abarrotes, PDO::PARAM_INT);
    $consulta_corte->bindParam(':mt', $monto_tarjeta, PDO::PARAM_INT);
    $consulta_corte->bindParam(':mf', $monto_fiado, PDO::PARAM_INT);
    $consulta_corte->bindParam(':mpf', $monto_pago_fiado, PDO::PARAM_INT);

    $consulta_corte->execute();

    //===============================================
    //ULTIMO ID DEL CORTE GENERADO PARA USARLO EN LOS DETALLES DE PRODUCTOS, GASTOS Y COBROS PENDIENTES
    $id_ultimo_corte_generado = $conexion_bd->lastInsertId();
    //COMO SE LLENO PRIMERO LECAROZ CORTES EL ULTIMO CORTE GENERADO ES JUSTAMENTE DEL CORTE ACTUAL A GUARDAR
    //===============================================

    //===============================================
    // INICIALIZANDO EL MAPA DE PRODUCTOS (ARREGLO ASOCIATIVO) PARA GUARDAR LOS DETALLES DE CADA PRODUCTO, SE USA PARA INSERTAR EN la tabla lecaroz_cortes_productos_10, GUARDA CANTIDADES DE ENCUENTRO, COMPRADO, INGRESO, VENDIDA, DEJO, MERMA, GASTO, TARJETA Y FIADO
    // ESTRUCTURA: $mapa_productos[id_producto] = [encuentro, comprado, ingreso, vendida, dejo, merma, gasto, tarjeta, fiado]
    //===============================================
    $mapa_productos = [];

    //LLENANDO EL MAPA DE PRODUCTOS CON LOS DATOS DEL FORMULARIO IGUALADOS A CERO, SE USA UNA FUNCION ANONIMA PARA INICIALIZAR EL ARREGLO DE CADA PRODUCTO SI NO EXISTE MAPA DE PRODUCTOS[id_producto]
    //UNA FUNCION ANONIMA ES UNA FUNCION QUE SE PUEDE DEFINIR DENTRO DE OTRA FUNCION, SE USA PARA NO REPETIR CODIGO Y PARA TENER ACCESO A VARIABLES EXTERNAS (EN ESTE CASO $mapa_productos), SE ELIMINA AL FINALIZAR EL BLOQUE DE CODIGO DONDE SE USA, NO SE PUEDE LLAMAR DESDE FUERA DE ESE BLOQUE, SE PUEDE GUARDAR EN UNA VARIABLE
    $inicializar_producto = function ($id) use (&$mapa_productos) {
        //SI EXISTE DEVUELVE TRUE -> AQUI ES SI NO EXISTE, AYUDA A INICIALIZAR LOS VALORES DE CADA PRODUCTO EN CERO, PARA LUEGO SUMAR LOS VALORES DEL FORMULARIO
        if (!isset($mapa_productos[$id])) {
            $mapa_productos[$id] = [
                'encuentro' => 0,
                'comprado' => 0,
                'ingreso' => 0,
                'vendida' => 0,
                'dejo' => 0,
                'merma' => 0,
                'gasto' => 0,
                'tarjeta' => 0,
                'fiado' => 0
            ];
        }
    }; //CON ESTO SE RELLENARA lecaroz_cortes_productos_10, ESTO SE HACE PARA GUARDAR ESTOS DATOS DE CADA PRODUCTO, YA QUE DE LA PAGINA DEL CORTE VIENEN EN FORMA DE ARREGLO

    //===========================================
    //GUARDANDO EN EL ARREGLO LOS VALORES DE INVENTARIO DETALLADO DE PANES
    //===========================================

    //COMO DESDE EL HTML SE ENVIAN LOS IDS EN FORMA DE ARREGLO ASOCIATIVO Y CADA POSICION DEL ARREGLO SE NOMBRA CON EL ID DE CADA PRODUCTO CON UN INPUT OCULTO CON UN NAME EN FORMA DE ARREGLO[ID] , SE USA UN FOREACH PARA RECORRER CADA PRODUCTO Y SE USA LA POSICION NOMBRADA CON EL ID DEL PRODUCTO, CON ESTO EN mapa_productos[id_producto] SE GUARDA CADA CANTIDAD DE PRODUCTO EN ESPECIFICO
    //GUARDANDO INVENTARIO DETALLADO DE PANES, AQUI SE COLOCARON COMO INGRESO LOS PANES COMPRADOS
    if (!empty($_POST['pan_detallado_id_producto'])) { //SI NO ESTA VACIO
        foreach ($_POST['pan_detallado_id_producto'] as $id) { //GUARDANDO CANTIDADES
            $inicializar_producto($id); //AQUI EL USE DE LA FUNCION ANONIMA PERMITE NO VOLVER A ESCRIBIR EL ARREGLO UTILIZADO
            $mapa_productos[$id]['encuentro'] = (int)($_POST['pan_detallado_encuentro'][$id]); //LO QUE NO SE ENVIA SE QUEDA COMO CERO
            $mapa_productos[$id]['comprado'] = (int)($_POST['pan_detallado_ingreso'][$id]); //REALMENTE ES LO COMPRADO
            $mapa_productos[$id]['dejo'] = (int)($_POST['pan_detallado_dejo'][$id]);
            $mapa_productos[$id]['vendida'] = (int)($_POST['pan_detallado_vendida'][$id]);
        }
    }

    // OBTENIENDO DATOS DEL INVENTARIO DE ABARROTES
    if (!empty($_POST['inv_id_producto'])) {
        foreach ($_POST['inv_id_producto'] as $id) {
            $inicializar_producto($id);
            $mapa_productos[$id]['encuentro'] = (int)($_POST['inv_encuentro'][$id]);
            $mapa_productos[$id]['ingreso'] = (int)($_POST['inv_ingreso'][$id]);
            $mapa_productos[$id]['dejo'] = (int)($_POST['inv_dejo'][$id]);
            $mapa_productos[$id]['vendida'] = (int)($_POST['inv_vendida'][$id]);
        }
    }

    // AQUI SE ENVIO EN FORMA DE ARREGLO SECUENCIAL Y NO ASOCIATIVO COMO EN LOS CASOS ANTERIORES
    if (!empty($_POST['bolsa_id_producto'])) {
        //EL INDEX ES LA POSICION DEL ARREGLO QUE TIENE EL ID DEL PRODUCTO, COMO VIENE DE UN FOREACH EL INDEX EN bolsa_encuentro ME DARA LA CANTIDAD PARA ESE PRODUCTO, PUES EL ID SE ASIGNO EN LA MISMA POSICION QUE ESA CANTIDAD
        foreach ($_POST['bolsa_id_producto'] as $index => $id) {
            $inicializar_producto($id);
            $mapa_productos[$id]['encuentro'] = (int)($_POST['bolsa_encuentro'][$index]);
            $mapa_productos[$id]['ingreso'] = (int)($_POST['bolsa_ingreso'][$index]);
            $mapa_productos[$id]['dejo'] = (int)($_POST['bolsa_dejo'][$index]);
            $mapa_productos[$id]['vendida'] = (int)($_POST['bolsa_vendida'][$index]);
        }
    }

    // PAN BLANCO COMPRADO YA ESTA CONTEMPLADO ARRIBA*********
    // if (!empty($_POST['blanco_id_producto'])) {
    //     foreach ($_POST['blanco_id_producto'] as $index => $id) {
    //         $inicializar_producto($id);
    //         $mapa_productos[$id]['comprado'] += (int)($_POST['blanco_pz_caja'][$index] ?? 0);
    //     }
    // }

    // MERMAS, SU LOGICA ES IGUAL QUE LA DE BOLSAS DE ARRIBA, SI NO SE AGREGO NADA EL ARREGLO DE MAPA DE PRODUCTOS MANTIENE EL CERO QUE SE INICIALIZO EN LA FUNCION ANONIMA PARA ESE ID O PRODUCTO, AQUI EL ID ES ASIGNADO POR EL JS GRACIAS AL USO DEL DATALIST
    if (!empty($_POST['merma_id_producto'])) { //AQUI EL USUARIO PUEDE AGREGAR O NO UNA FILA DE MERMA, EXISTE O NO
        foreach ($_POST['merma_id_producto'] as $index => $id) { //SI EXISTE
            $inicializar_producto($id); //NO ES NECESEARIO VERIFICAR SI EL ID EXISTE EN EL ARREGLO, AL USUARIO SE LE FORZA CON JS INGRESARLO
            //+= POR SI EL USUARIO INGRESA LA MISMA FILA DOS VECES, EN AUTOMATICO SE SUMAN LAS DOS CANTIDADES 
            $mapa_productos[$id]['merma'] += (int)($_POST['merma_piezas'][$index]);
        }
    }

    // CUANDO ES UN GASTO POR SALIDA DE PRODUCTO, ARREGLO SECUENCIAL, SE USA JS PARA ASIGNAR EL ID, GUARDA CUANTA CANTIDAD DE PRODUCTO SE GASTO
    if (!empty($_POST['gasto_prod_id_producto'])) {
        foreach ($_POST['gasto_prod_id_producto'] as $index => $id) {
            $inicializar_producto($id);
            $mapa_productos[$id]['gasto'] += (int)($_POST['gasto_prod_cantidad'][$index]);
        }
    }

    // EL ID SE OBTIENE CON JS, GUARDA CUANTA CANTIDAD DE PRODUCTO SE COBRO CON TARJETA, ARREGLO SECUENCIAL
    if (!empty($_POST['tarjeta_id_producto'])) {
        foreach ($_POST['tarjeta_id_producto'] as $index => $id) {
            $inicializar_producto($id);
            $mapa_productos[$id]['tarjeta'] += (int)($_POST['tarjeta_piezas'][$index]);
        }
    }

    // SE OBTIENE DE JS, GUARDA CUANTA CANTIDAD DE PRODUCTO SE FIO
    if (!empty($_POST['pendiente_id_producto'])) {
        foreach ($_POST['pendiente_id_producto'] as $index => $id) {
            $inicializar_producto($id);
            $mapa_productos[$id]['fiado'] += (int)($_POST['pendiente_cant'][$index]);
        }
    }

    // CONSULTANDO PRECIOS DE LOS PRODUCTOS, SI SE OBTIENEN DEL HTML PUEDE EXISTIR CAMBIOS INTENSIONADOS
    if (!empty($mapa_productos)) { //SI ALMENOS HAY UN PRODUCTO REGISTRADO
        //count OBTIENE CUANTOS ELEMENTOS TIENE EL ARREGLO (CUANTOS PRODUCTOS), array_fill CREA UN ARREGLO FILA SEPARADO POR COMAS DE LA POSICION CERO HASTA EL NUMERO DE PRODUCTOS, CADA ELEMENTO SERAN SIGNOS DE INTERROGACION, implode CONVIERTE ESE ARREGLO EN UNA CADENA DE TEXTO SEPARADA POR COMAS, TENDRA A LOS SIGNOS DE INTERROGACION PARA USAR EN LA CONSULTA SQL
        $ids_temporales = implode(',', array_fill(0, count($mapa_productos), '?'));
        $sql_precios = "SELECT 
        id_producto, 
        precio_venta_publico, 
        precio_compra_proveedor 
        FROM lecaroz_catalogo_productos_6 
        WHERE id_producto IN ($ids_temporales)"; //CUANDO EL ID SEA IGUAL A CUALQUIERA DE LOS VALORES DENTRO DEL IN, ES COMO USAR OR'S

        //OBTIENE CADA ID DEL ARREGLO DE PRODUCTOS, DADO QUE ES UN ARREGLO ASOCIATIVO EN EL CUAL SE INGRESA A LOS OTROS PARAMETROS GRACIAS AL ID, ESOS ID SON COLOCADOS EN ORDEN DE COMO ESTAN EN EL ARREGLO EN LOS SIGNOS DE INTERROGACION DE LA CONSULTA SQL, SE OBTIENE UN ARREGLO DE IDS Y SE PASA A LA CONSULTA PARA OBTENER LOS PRECIOS DE CADA PRODUCTO
        $consulta_precios = $conexion_bd->prepare($sql_precios);
        $consulta_precios->execute(array_keys($mapa_productos));
        //TRAE TODO EN UNA SOLA CONSULTA Y LO GUARDA EN UN ARREGLO AOSCIATIVO, LAS POSICIONES YA NO IMPORTAN, SE ACCEDE A CADA UNA POR EL NOMBRE DE LA COLUMNA, COMO ESTO GUARDA UN ARREGLO DENTRO DE OTRO ARREGLO EL ARREGLO EXTERIOR CON UNIQUE TENDRA COMO POSICIONES LOS IDs DE LOS PRODUCTOS ,LA ETIQUETA OR LE INDICA A LA BD QUE SE COMPORTE DE LAS DOS FORMAS
        $precios = $consulta_precios->fetchAll(PDO::FETCH_UNIQUE | PDO::FETCH_ASSOC);

        $sql_insert_prod = "INSERT INTO lecaroz_cortes_productos_10 (
            id_corte, 
            id_producto, 
            cantidad_encuentro, 
            cantidad_comprado, 
            cantidad_ingreso, 
            cantidad_vendida, 
            cantidad_dejo, 
            precio_venta_publico_historico, 
            precio_compra_proveedor_historico, 
            cantidad_merma, 
            cantidad_salida_gasto, 
            cantidad_cobrado_tarjeta, 
            cantidad_fiado
        ) VALUES (
            :idc, :idp, :ce, :cc, :ci, :cv, :cd, :pv, :pc, :cm, :cg, :ct, :cf
        )";

        //PREPARA A LA BD PARA RECIBIR ESRA PLANTILLA DE CONSULTA, ESTO EVITA INYECCIONES SQL Y PERMITE QUE SEA MAS RAPIDO EL PROCESO DE INSERTAR MUCHOS REGISTROS, YA QUE SE PREPARA UNA SOLA VEZ Y LUEGO SE EJECUTA VARIAS VECES CON DIFERENTES DATOS
        $consulta_insert_prod = $conexion_bd->prepare($sql_insert_prod);

        //EN MAPA DE PRODUCTOS EL ID ES LA LLAVE Y LAS POSICIONES, CON EL SE ACCEDE A EL ARREGLO QUE CONTIENE CADA CANTIDAD DE CADA PRODUCTO
        foreach ($mapa_productos as $id_prod => $cantidades) {

            // CON ESTO SE EVITA GUARDAR PRODUCTOS QUE NO TIENEN CANTIDADES, SI EL USUARIO NO INGRESO NINGUNA CANTIDAD PARA ESE PRODUCTO, SE SALTA EL INSERT, TALVEZ SEA UTIL DESPUES
            //if (array_sum($cantidades) === 0) continue;

            //OBTENIENDO LOS PRECIOS DE VENTA Y COMPRA DEL PRODUCTO, ESTO SE HACE PARA GUARDAR EL PRECIO HISTORICO DE CADA PRODUCTO EN EL CORTE, YA QUE EL PRECIO PUEDE CAMBIAR CON EL TIEMPO Y SE QUIERE GUARDAR EL PRECIO QUE TENIA EL PRODUCTO EN EL MOMENTO DEL CORTE
            $precio_v = $precios[$id_prod]['precio_venta_publico'];
            $precio_c = $precios[$id_prod]['precio_compra_proveedor'];

            //COMO SE EJECUTA DENTRO DE UN FOREACH ES MEJOR USAS bindValue QUE bindParam, YA QUE PASA EL VALOR EXACTO EN ESTE MOMENTO Y NO GENERA UNA PLANTILLA QUE SE EJECUTA DESPUES
            $consulta_insert_prod->bindValue(':idc', $id_ultimo_corte_generado, PDO::PARAM_INT);
            $consulta_insert_prod->bindValue(':idp', $id_prod, PDO::PARAM_INT);
            $consulta_insert_prod->bindValue(':ce', $cantidades['encuentro'], PDO::PARAM_INT);
            $consulta_insert_prod->bindValue(':cc', $cantidades['comprado'], PDO::PARAM_INT);
            $consulta_insert_prod->bindValue(':ci', $cantidades['ingreso'], PDO::PARAM_INT);
            $consulta_insert_prod->bindValue(':cv', $cantidades['vendida'], PDO::PARAM_INT);
            $consulta_insert_prod->bindValue(':cd', $cantidades['dejo'], PDO::PARAM_INT);
            $consulta_insert_prod->bindValue(':pv', $precio_v, PDO::PARAM_INT);
            $consulta_insert_prod->bindValue(':pc', $precio_c, PDO::PARAM_STR); //POR QUE PUEDE SER DECIMAL
            $consulta_insert_prod->bindValue(':cm', $cantidades['merma'], PDO::PARAM_INT);
            $consulta_insert_prod->bindValue(':cg', $cantidades['gasto'], PDO::PARAM_INT);
            $consulta_insert_prod->bindValue(':ct', $cantidades['tarjeta'], PDO::PARAM_INT);
            $consulta_insert_prod->bindValue(':cf', $cantidades['fiado'], PDO::PARAM_INT);

            $consulta_insert_prod->execute();
        }
    }

    // INSERTANDO EL MONTO DE LOS GASTOS EN EFECTIVO DEL CORTE Y EL TIPO DE GASTO, SI HAY GASTOS, SE INSERTAN EN LA TABLA lecaroz_gastos_dinero_11, CADA GASTO TIENE UN TIPO Y UN MONTO, SE USA EL ID DEL CORTE RECIEN INSERTADO PARA RELACIONARLOS
    //SE USA JS PARA EL ID
    if (!empty($_POST['gasto_id_tipo'])) {
        $sql_gasto = "INSERT INTO lecaroz_gastos_dinero_11 (
        id_corte, 
        id_tipo_gasto, 
        monto
        ) VALUES (
        :idc, :idg, :mo
        )";

        $consulta_gasto = $conexion_bd->prepare($sql_gasto);

        //COMO ES ARREGLO SECUENCIAL, EL INDEX ES LA POSICION DEL ARREGLO QUE TIENE EL ID DEL TIPO DE GASTO, COMO VIENE DE UN FOREACH EL INDEX EN gasto_monto_total ME DARA LA CANTIDAD PARA ESE TIPO DE GASTO, PUES EL ID SE ASIGNO EN LA MISMA POSICION QUE ESA CANTIDAD
        foreach ($_POST['gasto_id_tipo'] as $index => $id_tipo) {
            $monto_gasto_efectivo = (int)($_POST['gasto_monto_total'][$index]);
            //SI EL MONTO ES MAYOR A CERO, SE INSERTA, SI NO SE IGNORA, ESTO EVITA INSERTAR GASTOS CON MONTO CERO
            if ($monto_gasto_efectivo > 0) {

                $consulta_gasto->bindValue(':idc', $id_ultimo_corte_generado, PDO::PARAM_INT);
                $consulta_gasto->bindValue(':idg', $id_tipo, PDO::PARAM_INT);
                $consulta_gasto->bindValue(':mo', $monto_gasto_efectivo, PDO::PARAM_INT);
                $consulta_gasto->execute();
            }
        }
    }

    // INSERTANDO EL MONTO DE LOS GASTOS POR SALIDA DE PRODUCTOS EN EL CORTE Y EL TIPO DE GASTO, SI HAY GASTOS, SE INSERTAN EN LA TABLA lecaroz_gastos_dinero_11, CADA GASTO TIENE UN TIPO Y UN MONTO, SE USA EL ID DEL CORTE RECIEN INSERTADO PARA RELACIONARLOS
    //SE USA JS PARA EL ID
    if (!empty($_POST['gasto_prod_id_tipo'])) {
        $sql_gasto = "INSERT INTO lecaroz_gastos_dinero_11 (
        id_corte, 
        id_tipo_gasto, 
        monto
        ) VALUES (
        :idc, :idg, :mo
        )";

        $consulta_gasto = $conexion_bd->prepare($sql_gasto);

        //COMO ES ARREGLO SECUENCIAL, EL INDEX ES LA POSICION DEL ARREGLO QUE TIENE EL ID DEL TIPO DE GASTO, COMO VIENE DE UN FOREACH EL INDEX EN gasto_monto_total ME DARA LA CANTIDAD PARA ESE TIPO DE GASTO, PUES EL ID SE ASIGNO EN LA MISMA POSICION QUE ESA CANTIDAD
        foreach ($_POST['gasto_prod_id_tipo'] as $index => $id_tipo) {
            $monto_gasto_efectivo = (int)($_POST['gasto_prod_subtotal'][$index]);
            //SI EL MONTO ES MAYOR A CERO, SE INSERTA, SI NO SE IGNORA, ESTO EVITA INSERTAR GASTOS CON MONTO CERO
            if ($monto_gasto_efectivo > 0) {

                $consulta_gasto->bindValue(':idc', $id_ultimo_corte_generado, PDO::PARAM_INT);
                $consulta_gasto->bindValue(':idg', $id_tipo, PDO::PARAM_INT);
                $consulta_gasto->bindValue(':mo', $monto_gasto_efectivo, PDO::PARAM_INT);
                $consulta_gasto->execute();
            }
        }
    }

    // GUARDANDO EL NUEVO COBRO PENDIENTE, EL ESTADO SE AGREGA EN AUTOMATICO EN LA BD COMO PENDIENTE
    if (!empty($_POST['pendiente_id_cliente'])) {
        $sql_fiado = "INSERT INTO lecaroz_cobros_pendientes_12 (
        id_corte, 
        id_cliente, 
        monto
        ) VALUES (
        :idc, :cli, :mo
        )";
        $consulta_fiado = $conexion_bd->prepare($sql_fiado);

        foreach ($_POST['pendiente_id_cliente'] as $index => $id_cliente) {
            if ($id_cliente != '') {
                $monto_fiado_individual = (int)($_POST['pendiente_monto'][$index]);
                if ($monto_fiado_individual > 0) {

                    $consulta_fiado->bindValue(':idc', $id_ultimo_corte_generado, PDO::PARAM_INT);
                    $consulta_fiado->bindValue(':cli', $id_cliente, PDO::PARAM_INT);
                    $consulta_fiado->bindValue(':mo', $monto_fiado_individual, PDO::PARAM_INT);
                    $consulta_fiado->execute();
                }
            }
        }
    }

    // ACTUALIZANDO DEUDAS ANTERIORES PAGADAS (ABONOS), INDICA QUE SE PAGO Y EN QUE CORTE SE PAGO, EL ID DEL COBRO PAGADO SE RECIBE DIRECTAMENTE POR ESTO NO SE USA UN INDEX EXTRA
    if (!empty($_POST['cobros_pagados_ids'])) {
        $sql_abono = "UPDATE lecaroz_cobros_pendientes_12 
        SET estado = 'pagado', 
        id_corte_donde_se_pago = :idc 
        WHERE id_cobro_pendiente = :id_cobro";

        $consulta_abono = $conexion_bd->prepare($sql_abono);

        foreach ($_POST['cobros_pagados_ids'] as $id_cobro_pagado) {

            $consulta_abono->bindValue(':idc', $id_ultimo_corte_generado, PDO::PARAM_INT);
            $consulta_abono->bindValue(':id_cobro', $id_cobro_pagado, PDO::PARAM_INT);
            $consulta_abono->execute();
        }
    }

    // FINALIZANDO LA TRANSACCION, SI TODO SALIO BIEN SE HACE UN COMMIT Y SE GUARDA TODO EN LA BD, SI HUBO ALGUN ERROR SE HACE UN ROLLBACK Y NO SE GUARDA NADA
    $conexion_bd->commit();
    echo json_encode(['estatus' => 'ok', 'mensaje' => 'El corte y sus movimientos fueron registrados exitosamente.']);
} catch (PDOException $e) {
    // SI HAY ALGUN ERROR SE HACE UN ROLLBACK Y NO SE GUARDA NADA, SE ENVIA UN MENSAJE DE ERROR A JS PARA MOSTRARLO EN UNA ALERTA
    $conexion_bd->rollBack();
    echo json_encode(['estatus' => 'error', 'mensaje' => 'Error BD: ' . $e->getMessage()]);
} catch (Exception $e) {
    if (isset($conexion_bd) && $conexion_bd->inTransaction()) { //VERIFICANDO QUE EXISTE LA CONEXION A LA BD Y UNA TRANSACCION ABIERTA
        $conexion_bd->rollBack();
    }
    echo json_encode(['estatus' => 'error', 'mensaje' => 'Error: ' . $e->getMessage()]);
}
