// =========================================================
// JS QUE PERMITE MOSTRAR O OCULTAR LA CONTRASEÑA EN EL FORMMULARIODE INICIO DE SESIÓN, DANDO CLIC EN EL BOTÓN DEL OJO
// =========================================================

//DEL DOCUMENTO DONDE ES EJECUTADO EL JS, BUSCA EL ELEMENTO CON EL ID SELECCIONADO Y PERMITE HACER MODIFICACIONES EN TIEMPO REAL ADEMAS DE ASIGNAR TAREAS PARA EVENTOS GENERADOS POR EL USUARIO
const campo_boton_mostrar_contrasena = document.getElementById(
  "boton_mostrar_contrasena",
);
const campo_contrasena_sesion = document.getElementById("contrasena_sesion");
const campo_icono_ojo = document.getElementById("icono_ojo"); //ESTA DENTRO DEL BOTON boton_mostrar_contrasena EN EL HTML QUE USA BOOTSTRAP 5

// EVENTO AL DAR CLIC EN EL BOTÓN DEL OJO
//IF LOS 3 ELEMENTOS O CAMPOS EXISTEN EN EL HTML
if (
  campo_boton_mostrar_contrasena &&
  campo_contrasena_sesion &&
  campo_icono_ojo
) {
  //SE AGREGA EVENTO DE ESCUCHA, ESPERA UN CLICK DEL USUARIO
  campo_boton_mostrar_contrasena.addEventListener("click", function () {
    // SI LA CONTRASEÑA ESTÁ OCULTA (PUNTOS NEGROS), INPUT TIPO password
    if (campo_contrasena_sesion.type === "password") {
      campo_contrasena_sesion.type = "text"; //CAMBIA EL TIPO DE INPUT A TEXTO Y MUESTRA LA CONTRASEÑA
      campo_icono_ojo.classList.remove("bi-eye-slash"); // QUITA EL ICONO DE OJO TACHADO DE BOOTSTRAP
      campo_icono_ojo.classList.add("bi-eye"); // COLOCA EL OJO ABIERTO DE BOOTSTRAP
    } else {
      // SI ESTÁ VISIBLE POR LO TANTO EL INPUT ES DE TIPO TEXT, LO OCULTAMOS DE NUEVO -> SE CONVIRETE EN TIPO password
      campo_contrasena_sesion.type = "password"; //OCULTANDO CONTRASEÑA, PUNTOS NEGROS
      campo_icono_ojo.classList.remove("bi-eye"); // QUITA EL OJO NORMAL
      campo_icono_ojo.classList.add("bi-eye-slash"); // COLOCA EL OJO TACHADO
    }
  });
} else {
  console.warn(
    "Faltan elementos en el HTML para ejecutar la accion en el botón del ojo. Script detenido.",
  );
}
