<?php
session_start(); // SE INICIA SESIÓN PARA GESTIONAR DATOS DEL USUARIO EN EL SISTEMA SAS
?>

<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <!-- META PARA HACER LA PÁGINA RESPONSIVA EN DISPOSITIVOS MÓVILES -->
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- Sistema Administrativo de Sucursales -->
  <title>SAS - Iniciar Sesión</title>

  <!-- BOOTSTRAP 5 Y BOOTSTRAP ICONS, LOCAL -->
  <link rel="stylesheet" href="css/bootstrap.min.css">
  <link rel="stylesheet" href="css/bootstrap-icons.min.css">
  <link rel="stylesheet" href="css/3_iniciar_sesion.css?v=<?php echo time(); ?>">
</head>

<!-- min PARA QUE EL BODY OCUPE EL 100% DE LA ALTURA DE LA PANTALLA, d-flex PARA HACER FLEXBOX O CAJA FLEXIBLE, justify-content-center PARA CENTRAR HORIZONTALMENTE, align-items-center PARA CENTRAR VERTICALMENTE, position-relative PARA POSICIONAR ELEMENTOS RELATIVOS A ESTE CONTENEDOR -->

<body class="min-vh-100 d-flex justify-content-center align-items-center position-relative">

  <!-- ========== TARJETA PRINCIPAL DE INICIO DE SESIÓN =========== -->

  <!-- main PARA QUE SEA EL CONTENIDO PRINCIPAL DE LA PÁGINA, card PARA QUE SEA UNA TARJETA DE BOOTSTRAP, tarjeta_moderna PARA APLICAR MI ESTILO DEL CSS, animar_entrada PARA APLICAR ANIMACIÓN DE ENTRADA, border-0 PARA QUITAR BORDES DEF POR BOOTSTRAP, width: 100% PARA QUE OCUPA EL 100% DEL ANCHO DEL CONTENEDOR PADRE, max-width: 380px PARA QUE NO EXCEDA LOS 380px DE ANCHO, z-index: 2 PARA QUE SE MUESTRE ENCIMA DE OTROS ELEMENTOS -->
  <main class="card tarjeta_moderna animar_entrada border-0" style="width: 100%; max-width: 380px; z-index: 2;">

    <!-- IMAGEN SUPERIOR LOGO-->
    <div class="parte_superior_tarjeta_moderna imagen_logo_tarjeta_moderna p-0 overflow-hidden">
      <img src="img/logo_SAS.png" alt="Logo SAS" class="w-100 h-100" style="object-fit: cover;" />
    </div>

    <!-- card-body PARA QUE SEA EL CUERPO DE LA TARJETA, p-4 PARA PADDING (RELLENO INTERNO) DE 1.5rem (24 px), p-md-5 PARA PADDING DE 3rem EN PANTALLAS MEDIANAS, pt-4 PARA PADDING TOP DE 1.5rem -->
    <div class="card-body p-4 p-md-5 pt-4">

      <!-- text-center PARA CENTRAR EL TEXTO, mb-4 PARA MARGIN BOTTOM DE 1.5rem (EMPUJA EL TEXTO DE ABAJO) -->
      <div class="text-center mb-4">

        <!-- h1 PARA TITULO PRINCIPAL, h4 PARA TAMAÑO DE FUENTE, fw-bold PARA FUENTE EN NEGRITA, mb-1 PARA MARGIN BOTTOM DE 0.25rem (EMPUJA EL TEXTO DE ABAJO), color: var(--color_institucional) PARA APLICAR COLOR INSTITUCIONAL GLOBAL-->
        <h1 class="h4 fw-bold mb-1" style="color: var(--color_institucional);">Bienvenid@</h1>

        <!-- small PARA TEXTO PEQUEÑO, text-muted PARA TEXTO EN COLOR GRIS, fw-medium PARA FUENTE DE PESO MEDIO, mt-1 PARA MARGIN TOP DE 0.25rem (EMPUJA EL TEXTO DE ARRIBA), mb-0 PARA MARGIN BOTTOM DE 0 (NO EMPUJA EL TEXTO DE ABAJO) -->
        <p class="small text-muted fw-medium mt-1 mb-0">Sistema Administrativo de Sucursales</p>
      </div>

      <!-- ======== FORMULARIO PARA INICIAR SESIÓN ======== -->
      <!-- d-flex PARA HACER FLEXBOX O CAJA FLEXIBLE, flex-column PARA QUE LOS ELEMENTOS SE MUESTREN EN COLUMNA, gap-3 PARA ESPACIO AUTOMATICO ENTRE ELEMENTOS DE 1rem (16px) -->
      <form id="formulario_iniciar_sesion" action="4_iniciar_sesion_BD.php" method="post" autocomplete="off" class="d-flex flex-column gap-3">

        <!-- INPUT USUARIO -->

        <!-- input-group PARA AGRUPAR EL INPUT CON EL ICONO (PARECEN UNO SOLO), input_caracteristicas PARA APLICAR ESTILO PERSONALIZADO DE MI CSS, px-2 PARA PADDING HORIZONTAL DE 0.5rem (8px), py-1 PARA PADDING VERTICAL DE 0.25rem (4px) -->
        <div class="input-group input_caracteristicas px-2 py-1">

          <!-- span PARA EL ICONO, input-group-text PARA QUE EL ICONO SE VEA COMO PARTE DEL INPUT, input-grupo-texto_iconos PARA APLICAR ESTILO PERSONALIZADO DE MI CSS, bi bi-person PARA ICONO DE USUARIO, fs-5 PARA TAMAÑO DE FUENTE DE 1.25rem (20px) -->
          <span class="input-group-text input-grupo-texto_iconos"><i class="bi bi-person fs-5"></i></span>

          <!-- INPUT USUARIO -->

          <!-- name="usuario_sesion" ASI SE ENVIA POR METODO POST EL NOMBRE DEL USUARIO, form_control LE DARA EL ESTILO DE BOOTSTRAP PERO MI CSS LE ADAPTARA ALGUNAS CARACTERISTICAS -->
          <input type="text"
            name="usuario_sesion"
            id="usuario_sesion"
            class="form-control fw-medium"
            placeholder="Usuario"
            required>
        </div>

        <!-- CAMPO CONTRASEÑA -->

        <!-- border-end-0 ELIMINA EL BORDE FINAL PARA DARLE ESPACIO AL ICONO DEL OJO Y NO APAREZCA UNA LINEA DIVISORA, bg-transparent ELIMINA EL FONDO DEL ICONO Y shadow-none ELIMINA LA "SOMBRILLA" AL INTERACTUAR -->
        <div class="input-group input_caracteristicas px-2 py-1">
          <span class="input-group-text input-grupo-texto_iconos"><i class="bi bi-lock fs-5"></i></span>
          <input type="password"
            name="contrasena_sesion"
            id="contrasena_sesion"
            class="form-control fw-medium border-end-0"
            placeholder="Contraseña"
            required>
          <!-- BOTÓN PARA MOSTRAR/OCULTAR CONTRASEÑA, SE CONECTA CON JS -->
          <button class="btn border-0 text-muted bg-transparent shadow-none" type="button" id="boton_mostrar_contrasena">
            <i class="bi bi-eye-slash" id="icono_ojo"></i>
          </button>
        </div>

        <!-- BOTÓN DE ENVÍO -->

        <!-- ms-2 MARGIN START 2 DA EL ESPACIO ENTRE INICIAR SESION Y EL ICONO -->
        <button type="submit" class="btn w-100 py-2 mt-3 fs-6">
          Iniciar Sesión
          <i class="bi bi-box-arrow-in-right ms-2"></i>
        </button>
      </form>

      <!-- PIE DE PAGINA, border-top AGREGA UN BORDE SUPERIOR O LINEA SEPARADORA, 1rem=16px-->
      <footer class="text-center mt-5 pt-3 border-top">
        <p class="text-muted mb-0" style="font-size: 0.75rem;">
          © 2026 GRUPO LO • SOFTWARE
        </p>
      </footer>
    </div>
  </main>

  <!-- CONTENEDOR DE NOTIFICACIONES FLOTANTES (TOAST) -->

  <!-- toast-container PARA QUE SEA UN CONTENEDOR DE NOTIFICACIONES FLOTANTES Y APILE AUTOMATICAMENTE LOS TOAST, position-fixed PARA QUE SE MUESTRE ENCIMA DE OTROS ELEMENTOS Y SEA FIJO AUNQUE SE HAGA SCROLL, bottom-0 PARA QUE SE MUESTRE EN LA PARTE INFERIOR, end-0 PARA QUE SE MUESTRE EN LA PARTE DERECHA JUNTAS MOSTRARAN EN LA PARTE INFERIOR DERECHA LOS TOAST, p-3 PARA PADDING DE 1rem (16px), z-index: 1055 PARA QUE SE MUESTRE ENCIMA DE OTROS ELEMENTOS -->
  <div class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index: 1055;">

    <!-- NOTIFICACIÓN DE ÉXITO AL INICIAR SESIÓN -->

    <!-- bg-success PARA COLOR DE FONDO VERDE, border-0 PARA QUITAR BORDES DE BOOTSTRAP, toast PARA APLICAR ESTILO PERSONALIZADO DE MI CSS , me-3 PARA EL ESPACIO ENTRE EL ICONO Y EL TEXTO -->
    <div id="notificacion_exito_toast_sesion" class="toast align-items-center text-white bg-success border-0" role="alert" aria-live="assertive" aria-atomic="true">
      <div class="d-flex p-1">
        <div class="toast-body d-flex align-items-center">
          <i class="bi bi-check-circle-fill fs-4 me-3"></i>
          <div>
            <h6 class="mb-0 fw-bold">Sesión iniciada correctamente.</h6>
            <small id="texto_notificacion_exito_sesion">Redirigiendo...</small>
          </div>
        </div>
      </div>
    </div>

    <!-- NOTIFICACIÓN DE ERROR -->
    <div id="notificacion_error_toast_sesion" class="toast align-items-center text-white bg-danger border-0" role="alert" aria-live="assertive" aria-atomic="true">
      <div class="d-flex p-1">
        <div class="toast-body d-flex align-items-center">
          <i class="bi bi-exclamation-octagon-fill fs-4 me-3"></i>
          <div>
            <h6 class="mb-0 fw-bold">Credenciales incorrectas o usuario dado de baja.</h6>
            <small id="texto_notificacion_error_sesion">Por favor, inténtalo de nuevo.</small>
          </div>
        </div>
      </div>
    </div>

  </div>

  <script src="js/sweetalert2.all.min.js?v=<?php echo time(); ?>"></script>
  <script src="js/bootstrap.bundle.min.js?v=<?php echo time(); ?>"></script>
  <script src="js/3_ojo_mostrar_ocultar_contrasena_iniciar_sesion.js?v=<?php echo time(); ?>"></script>
  <script src="js/4_redireccion_iniciar_sesion_BD.js?v=<?php echo time(); ?>"></script>

</body>

</html>