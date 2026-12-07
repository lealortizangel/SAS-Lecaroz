<?php
date_default_timezone_set('America/Mexico_City');

//VARIABLES DE CONEXION A LA BASE DE DATOS
$host = 'localhost';
$nombre_bd = 'sas'; //NOMBRE DE LA BASE DE DATOS
$usuario_bd = 'root';
$contraseña_bd = ''; // NINGUNA, ES LOCAL
$verificacion_conexion_bd = false; //VARIABLE PARA VERIFICAR SI LA CONEXION A LA BASE DE DATOS ES CORRECTA O NO

try {   //CREACION DE CONEXION A BASE DE DATOS, VERIFICACION DE CONEXION A LA BASE DE DATOS

  $conexion_bd = new PDO("mysql:host=$host;dbname=$nombre_bd;charset=utf8mb4", $usuario_bd, $contraseña_bd);
  $conexion_bd->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); //LA BD REGRESA LOS ERRORES CON CODIGO
  $verificacion_conexion_bd = true;

  // IMPRIMIENDO EN CONSOLA SI LA CONEXION A LA BASE DE DATOS ES CORRECTA OPCIONAL
  // echo "<script>
  //       console.log('Mensaje PHP:' + ' Conexión a la base de datos establecida correctamente.');
  //     </script>";

  // echo "Mensaje PHP: Conexión a la base de datos establecida correctamente.";
} catch (PDOException $error_bd) { //INDICA EL ERROR Y LO MUESTRA AL USUARIO SI LA CONEXION A LA BASE DE DATOS NO ES CORRECTA

  $verificacion_conexion_bd = false;
  // IMPRIMIENDO EN CONSOLA SI LA CONEXION A LA BASE DE DATOS ES INCORRECTA OPCIONAL
  // echo "<script>
  //       console.log('Mensaje PHP:' + ' Conexión a la base de datos NO establecida. Error: ' + " . json_encode($error_bd->getMessage()) . ");
  //     </script>";

  die("Error de conexión: " . $error_bd->getMessage());
}
