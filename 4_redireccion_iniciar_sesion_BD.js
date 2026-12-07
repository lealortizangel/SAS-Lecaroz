// OBTENIENDO EL FORMULARIO QUE ESTA EN 3_iniciar_sesion.php, USA AJAX PARA EVITAR QUE LA PAGINA "PARPADEE"
const formulario_inicar_sesion = document.getElementById(
  "formulario_iniciar_sesion",
);

// EVENTO DE CLICK (O ENVÍO DEL FORMULARIO)
if (formulario_inicar_sesion) {
  //SI EXISTE EL ELEMENTO
  formulario_inicar_sesion.addEventListener("submit", function (e) {
    e.preventDefault(); // DETIENE RECARGA AUTOMÁTICA AL DAR CLICK, PARA USAR AJAX EN SU LUGAR

    // SE EMPAQUETAN TODOS LOS DATOS DEL FORMULARIO
    let datos_formulario = new FormData(this);

    // ENVIA DATOS POR AJAX AL PHP POR POST
    fetch("4_iniciar_sesion_BD.php", {
      method: "POST",
      body: datos_formulario,
    })
      .then((respuesta) => respuesta.json()) // ESPERA UN JSON DE PHP COMO RESPUESTA
      .then((datos) => {
        // SI ES TRUE MUESTRA AL USUARIO QUE INICIÓ CORRECTAMENTE Y REDIRIGE

        console.log(datos.exito);
        if (datos.exito === true) {
          // MUESTRA EL TOAST DE ÉXITO
          const elemento_toast_exito = document.getElementById(
            "notificacion_exito_toast_sesion",
          );
          const toast_exito = new bootstrap.Toast(elemento_toast_exito);
          toast_exito.show();

          // 3.5 SEGUNDOS Y REDIRIGE, PERO ANTES SI EL USUARIO PERTENECE A MAS DE UNA SUCURSAL LE PREGUNTA EN CUAL QUIERE INICIAR SESION
          setTimeout(function () {
            // LLAMA A LA FUNCIÓN PRINCIPAL DE REDIRECCIÓN
            redirigir_por_rol_y_giro_sucursal(
              datos.rol,
              datos.id_giro_sucursal,
            );
          }, 3500); //3.5 SEGUNDOS
        } else {
          // SI ES FALSE INDICA AL USUARIO Y EVITA QUE INICIE SESIÓN
          // SELECCIONA Y MUESTRA EL TOAST DE ERROR
          const elemento_toast_error = document.getElementById(
            "notificacion_error_toast_sesion",
          );
          const toast_error = new bootstrap.Toast(elemento_toast_error);
          toast_error.show();
        }
      })
      .catch((error) => {
        // ERROR EN PETICIÓN AJAX, LO DATOS INGRESADOS EN EL FORMULARIO, BD
        Swal.fire({
          title: "Error en la petición AJAX",
          html: `No fue posible iniciar sesión.<br><br>
                 <b>Posibles causas:</b><br>
                 Falla de conexión a la base de datos.<br>
                 Intento de modificación sobre la sesión actual. (inputs).<br>
                 Error desconocido en la petición AJAX.`,
          icon: "error",
          confirmButtonColor: "#004a99", // AZUL INSTITUCIONAL SAS
          confirmButtonText: "Entendido",
        });
      });
  });
}

//ESTA FUNCION SOLO FUNCIONA CUANDO EL USUARIO PERTENECE A UNA UNICA SUCURSAL
function redirigir_por_rol_y_giro_sucursal(rol, id_giro_sucursal) {
  // FORZANDO A TEXTO PARA EVITAR CONFLICTOS DE TIPOS DE DATOS ENTRE SERVIDORES
  rol = String(rol);
  id_giro_sucursal = String(id_giro_sucursal);

  switch (rol) {
    case "superadmin":
      // YO PROGRAMADOR
      window.location.href = "super_admin_vista.php";
      break;

    case "admin":
      switch (id_giro_sucursal) {
        case "1": //PANADERIA LECAROZ
          window.location.href = "administrador_contaduria.php";
          break;
        case "2": //DEJANDO LISTO PARA FUTURAS TIENDAS, SI SE QUIERE REDIRIGIR A OTRA VISTA, SOLO CAMBIAR EL NOMBRE DEL ARCHIVO PHP
          window.location.href = "administrador_contaduria_tienda.php";
          break;
        case "3":
          window.location.href = "administrador_contaduria_farmacia.php";
          break;
        default: //SI NINGUNO DE LOS CASOS SE CUMPLE
          Swal.fire({
            title: "GIRO NO CONFIGURADO",
            html: `No fue posible iniciar sesión.<br><br>
                 <b>Posibles causas:</b><br>
                 Giro no configurado por el super administrador.`,
            icon: "error",
            confirmButtonColor: "#004a99", // AZUL INSTITUCIONAL SAS
            confirmButtonText: "Entendido",
          });
          break;
      }
      break;

    case "empleado":
      switch (id_giro_sucursal) {
        case "1":
          window.location.href = "5_lecaroz_empleado_corte.php";
          break;
        case "2": //DEJANDO LISTO PARA FUTUROS GIROS DE SUCURSAL
          window.location.href = "empleado_corte_tienda.php";
          break;
        case "3":
          window.location.href = "empleado_corte_farmacia.php";
          break;
        default: //SI NO EXISTE NINGUNA DE LAS OPCIONES
          Swal.fire({
            title: "GIRO NO CONFIGURADO",
            html: `No fue posible iniciar sesión.<br><br>
                 <b>Posibles causas:</b><br>
                 Falla de conexión a la base de datos.<br>
                 Giro no configurado por el super administrador.`,
            icon: "error",
            confirmButtonColor: "#004a99", // AZUL INSTITUCIONAL SAS
            confirmButtonText: "Entendido",
          });
          break;
      }
      break;

    default:
      Swal.fire({
        title: "ROL NO CONFIGURADO",
        html: `No fue posible iniciar sesión.<br><br>
                 <b>Posibles causas:</b><br>
                 Rol no configurado para el usuario.`,
        icon: "error",
        confirmButtonColor: "#004a99", // AZUL INSTITUCIONAL SAS
        confirmButtonText: "Entendido",
      });
      break;
  }
}
