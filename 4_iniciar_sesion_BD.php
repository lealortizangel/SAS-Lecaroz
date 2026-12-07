<?php

session_start(); // INICIA SESIÓN PARA USAR DATOS DEL USUARIO EN OTRAS PÁGINAS

require_once '1_conexion_BD.php'; // CREA LA CONEXIÓN A LA BASE DE DATOS Y VERIFICA SI ES CORRECTA O NO, SE USA UNA VEZ
require_once '2_validar_datos.php'; // VERIFICA QUE LOS DATOS SEAN CORRECTOS ANTES DE INGRESAR A LA BD USA POO

// CREANDO OBJETO PARA VALIDAR
$validador = new validador_de_datos;

// LE INDICA AL NAVEGADOR QUE CONTESTE CON JSON AL JS CON AJAX
header('Content-Type: application/json');

// ARREGLO PARA DAR RESPUESTA A JSON
$respuesta = array('exito' => false, 'rol' => '', 'id_giro_sucursal' => '');

// SI SE RELLENÓ EL FORMULARIO DE INICIO DE SESIÓN Y SE DIO CLICK EN INICIAR SESION, OBTENIENDO DATOS POR POST
$usuario_sesion = $_POST['usuario_sesion'];
$contrasena_sesion = $_POST['contrasena_sesion'];

// VERIFICANDO DATOS ANTES DE UTILIZARLOS
$usuario_sesion_correcto = $validador->texto_longmax_nvacio_ret($usuario_sesion, "usuario_sesion");
$contrasena_sesion_correcto = $validador->texto_longmax_nvacio_ret($contrasena_sesion, "contrasena_sesion");

if (($usuario_sesion_correcto == true) && ($contrasena_sesion_correcto == true) && ($verificacion_conexion_bd == true)) {

    // USO DE ALIAS (AS) PARA EVITAR CONFLICTO CON COLUMNAS QUE TIENEN EL MISMO NOMBRE EN DIFERENTES TABLAS

    //FROM usuarios_1 u: INDICA QUE LA CONSULTA PRINCIPAL PARTE DE LA TABLA usuarios_1, JOIN usuarios_sucursales_3 us ON u.id_usuario = us.id_usuario: UNE LA TABLA USUARIOS CON LA TABLA INTERMEDIA SOLO CUANDO EL ID DEL USUARIO SEA EL MISMO EN AMBAS, LUEGO UNE ESA TABLA INTERMEDIA CON LA TABLA DE SUCURSALES, SOLO CUANDO EL ID ES EL MISMO, LUEGO COLOCA LA CONDICION PARA SELECCIONAR LOS DATOS
    $consulta_sql = "
        SELECT 
            u.id_usuario, 
            u.nombres AS nombre_usuario,
            u.apellido_paterno,
            u.apellido_materno,
            u.usuario, 
            u.tipo_usuario AS rol, 
            u.estado AS estado_usuario,
            u.fecha_registro AS fecha_creacion_usuario, 
            s.id_sucursal, 
            s.nombre AS nombre_sucursal,
            s.id_giro_sucursal, 
            s.estado AS estado_sucursal, 
            s.fecha_registro AS fecha_registro_sucursal
        FROM usuarios_1 u
        JOIN usuarios_sucursales_3 us ON u.id_usuario = us.id_usuario
        JOIN sucursales_2 s ON us.id_sucursal = s.id_sucursal
        WHERE u.usuario = :usuario AND u.contraseña = :contrasena 
    ";

    $consulta_bd = $conexion_bd->prepare($consulta_sql);
    $consulta_bd->bindParam(':usuario', $usuario_sesion, PDO::PARAM_STR);
    $consulta_bd->bindParam(':contrasena', $contrasena_sesion, PDO::PARAM_STR);
    $consulta_bd->execute();

    $consulta_resultado = $consulta_bd->fetch(PDO::FETCH_ASSOC);

    // VERIFICA QUE EL USUARIO EXISTA, QUE EL USUARIO ESTÉ ACTIVO Y QUE LA SUCURSAL ESTE ACTIVA, SOLO FUNCIONA PARA USUARIOS CON UNA SUCURSAL
    if ($consulta_resultado && ($consulta_resultado['estado_usuario'] === 'activo') && ($consulta_resultado['estado_sucursal'] === 'activo')) {

        // GUARDANDO LA INFORMACIÓN EN VARIABLES DE SESIÓN
        //DATOS IMPORTANTES DEL USUARIO
        $_SESSION['id_usuario_is'] = $consulta_resultado['id_usuario'];
        $_SESSION['nombre_usuario_is'] = $consulta_resultado['nombre_usuario'];
        $_SESSION['apellido_paterno_is'] = $consulta_resultado['apellido_paterno'];
        $_SESSION['apellido_materno_is'] = $consulta_resultado['apellido_materno'];
        $_SESSION['usuario_is'] = $consulta_resultado['usuario'];
        $_SESSION['rol_is'] = $consulta_resultado['rol'];
        $_SESSION['estado_usuario_is'] = $consulta_resultado['estado_usuario'];
        $_SESSION['fecha_creacion_usuario_is'] = $consulta_resultado['fecha_creacion_usuario'];
        //DATOS IMPORTANTES DE LAS SUCURSALES DEL USUARIO
        $_SESSION['id_sucursal_is'] = $consulta_resultado['id_sucursal'];
        $_SESSION['nombre_sucursal_is'] = $consulta_resultado['nombre_sucursal'];
        $_SESSION['id_giro_sucursal_is'] = $consulta_resultado['id_giro_sucursal'];
        $_SESSION['estado_sucursal_is'] = $consulta_resultado['estado_sucursal'];
        $_SESSION['fecha_registro_sucursal_is'] = $consulta_resultado['fecha_registro_sucursal'];

        // SI SE EJECUTÓ CORRECTAMENTE, ENVIA ROL Y GIRO A AJAX
        $respuesta['exito'] = true;
        $respuesta['rol'] = $consulta_resultado['rol'];
        $respuesta['id_giro_sucursal'] = $consulta_resultado['id_giro_sucursal'];
    } else {
        $respuesta['exito'] = false;
    }
}

// LIMPIEZA, EVITA QUE SE INICIE SESIÓN CON DATOS ANTERIORES SI EL USUARIO NO EXISTE O ESTÁ INACTIVO
$usuario_sesion = null;
$contrasena_sesion = null;
$_POST['usuario_sesion'] = null;
$_POST['contrasena_sesion'] = null;

//SE ENVIA LA RESPUESTA POR AJAX AL JS
echo json_encode($respuesta);
exit;
