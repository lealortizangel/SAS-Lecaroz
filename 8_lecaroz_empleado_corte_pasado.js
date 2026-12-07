//==============================
//RECALCULA EL SUBTOTAL EN PAN QUE ENCUENTRO CUANDO EL USUARIO MODIFICA EL INPUT, ADEMAS RECALCULA EL TOTAL GENERAL
//==============================
function calcularSubtotalTotal(inputCantidad) {
  // BUSCA EL tr DONDE SE HIZO EL CAMBIO, DONDE ESTA EL this
  const fila = inputCantidad.closest("tr");

  // LEE LA CANTIDAD, SI ESTA VACIO SE ASIGNA UN CERO
  const cantidad = parseInt(inputCantidad.value) || 0;

  //OBTENIENDO EL ID ENVIADO Y RECALCULANDO LOS INPUTS DEL INVENTARIO DERECHO
  const idProducto = inputCantidad.getAttribute("data-id");
  sincronizarInventarioDerecho(idProducto, "enc", cantidad); // 'enc' DE ENCUENTRO

  // BUSCA EL INPUT DE LA FILA Y LEE SU VALOR
  const inputPrecio = fila.querySelector('input[name="encuentro_precio[]"]');
  const precio = parseInt(inputPrecio.value) || 0;

  // CALCULA EL NUEVO SUBTOTAL
  const subtotal = cantidad * precio;

  // BUSCA EL TOTAL DE LA FILA Y LE ASIGNA EL NUEVO SUBTOTAL
  const inputTotal = fila.querySelector('input[name="encuentro_total[]"]');
  inputTotal.value = subtotal;

  //CALCULO DEL TOTAL GENERAL**

  // SELECCIONA TODOS LOS INPUT DE ENCUENTRO TOTAL (SUBTOTALES) Y LOS SUMA
  const inputsSubtotales = document.querySelectorAll(
    'input[name="encuentro_total[]"]',
  );
  let sumaTotal = 0; //INICIALIZANDO VARIABLE

  // RECORRE CADA INPUT Y SUMA SU VALOR (SI ES VACIO O NO NUMERICO, SE CONSIDERA 0)
  inputsSubtotales.forEach((input) => {
    sumaTotal += parseInt(input.value) || 0;
  });

  //OBTIENE EL OBJETO
  const inputGranTotal = document.getElementById("input_directo_pan_encuentro");

  if (inputGranTotal) {
    inputGranTotal.value = sumaTotal;

    // ASIGNA EL TOTAL DE PAN ENCONTRADO AL INPUT DE RESULTADO PAN ENCONTRADO EN TOTALES
    document.getElementById("res_pan_encuentro").value = sumaTotal;

    //FUNCION PARA SUMAR LOS TOTALES EN RESUMEN DEL CORTE
    sumarTotales();
  }
}

//=======================================================================================================
//CALCULA EL SUBTOTAL EN PAN BLANCO CUANDO EL USUARIO MODIFICA EL INPUT, ADEMAS RECALCULA EL TOTAL GENERAL
//=======================================================================================================

function calcularSubtotalTotalBlanco(inputCantidad) {
  const fila = inputCantidad.closest("tr");
  const cantidad = parseInt(inputCantidad.value) || 0;

  //OBTENIENDO EL ID ENVIADO Y RECALCULANDO LOS INPUTS DEL INVENTARIO DERECHO
  const idProducto = inputCantidad.getAttribute("data-id");
  sincronizarInventarioDerecho(idProducto, "ing", cantidad); // 'ing' DE INGRESO

  // CALCULANDO EL SUBTOTAL DE LA FILA (CANTIDAD * PRECIO VENTA)
  const inputPrecio = fila.querySelector('input[name="blanco_precio[]"]');
  const precioVenta = parseInt(inputPrecio.value) || 0;
  fila.querySelector('input[name="blanco_total_dinero[]"]').value =
    cantidad * precioVenta;

  // SI EXISTEN MAS PROVEEDORES DE PAN BLANCO
  const inputsCantidad = document.querySelectorAll(
    'input[name="blanco_pz_caja[]"]',
  );

  let sumaTotalVenta = 0;
  let sumaTotalProveedor = 0;

  inputsCantidad.forEach((input) => {
    let cant = parseInt(input.value) || 0;

    // SUMANDO SUBTOTALES
    let pVenta =
      parseInt(
        input.closest("tr").querySelector('input[name="blanco_precio[]"]')
          .value,
      ) || 0;
    sumaTotalVenta += cant * pVenta;

    // CALCULANDO EL PAGO AL PROVEEDOR
    let pCompra = parseFloat(input.getAttribute("data-precio-compra")) || 0;
    sumaTotalProveedor += cant * pCompra;
  });

  //ENVIANDO RESULTADOS A LOS INPUTS
  const inputFinalTotal = document.getElementById("suma_pan_blanco");
  if (inputFinalTotal) inputFinalTotal.value = sumaTotalVenta;

  const inputResPanBlanco = document.getElementById("res_pan_blanco");
  if (inputResPanBlanco) inputResPanBlanco.value = sumaTotalVenta;

  // IMPRIMIENDO EL TOTAL A PAGAR AL PROVEEDOR
  const inputBolillos = document.getElementById("res_para_pagar_bolillos");
  if (inputBolillos) {
    inputBolillos.value = sumaTotalProveedor.toFixed(4); // MUESTRA SOLO 4 DECIMALES
  }

  // ACTUALIZANDO SUMA GENERAL DE RESUMEN DEL CORTE
  sumarTotales();
}

//==============================
//CALCULA EL SUBTOTAL EN PAN COMPRADO CUANDO EL USUARIO MODIFICA EL INPUT, ADEMAS RECALCULA EL TOTAL GENERAL
//==============================

function calcularSubtotalTotalComprado(inputCantidad) {
  const fila = inputCantidad.closest("tr");
  const cantidad = parseInt(inputCantidad.value) || 0;

  //OBTENIENDO EL ID ENVIADO Y RECALCULANDO LOS INPUTS DEL INVENTARIO DERECHO
  const idProducto = inputCantidad.getAttribute("data-id");
  sincronizarInventarioDerecho(idProducto, "ing", cantidad); // 'ing' DE INGRESO

  const inputPrecio = fila.querySelector('input[name="comprado_precio[]"]');
  const precio = parseInt(inputPrecio.value) || 0;

  const subtotal = cantidad * precio;
  const inputTotal = fila.querySelector('input[name="comprado_total[]"]');
  inputTotal.value = subtotal;

  // CÁLCULO DEL TOTAL GENERAL DE PAN COMPRADO **

  const inputsSubtotales = document.querySelectorAll(
    'input[name="comprado_total[]"]',
  );
  let sumaTotalComprado = 0;

  inputsSubtotales.forEach((input) => {
    sumaTotalComprado += parseInt(input.value) || 0;
  });

  const inputGranTotal = document.getElementById("suma_pan_comprado");
  if (inputGranTotal) {
    inputGranTotal.value = sumaTotalComprado;

    // ASIGNA EL TOTAL DE PAN COMPRADO AL INPUT DE RESULTADO PAN COMPRADO EN TOTALES
    document.getElementById("res_pan_comprado").value = sumaTotalComprado;

    //FUNCION PARA SUMAR LOS TOTALES EN RESUMEN DEL CORTE
    sumarTotales();
  }
}

//==============================
//CONFIGURACION DE SCROLL SUAVE AL CERRAR UN ACORDEÓN CON EL BOTON, FUNCIONA PARA CUALQUIER BOTON DE LA PAGINA QUE LO NECESITE*******
//==============================
document.addEventListener("click", function (e) {
  const btnSubir = e.target.closest(".btn-subir-acordeon");
  //BUSCA EL BOTON QUE TIENE LA CLASE btn-subir-acordeon

  if (btnSubir) {
    // LEE A QUE ACORDEÓN DEBE SUBIR, USANDO EL ATRIBUTO data-bs-target DEL BOTON
    const targetSelector = btnSubir.getAttribute("data-bs-target");
    const collapseElemento = document.querySelector(targetSelector);

    if (collapseElemento) {
      // BUSCA LA CLASE PADRE .accordion-item PARA SUBIR EL SCROLL A ESE ELEMENTO
      const accordionItem = collapseElemento.closest(".accordion-item");

      if (accordionItem) {
        accordionItem.scrollIntoView({
          //INDICA QUE SE DESPLAZE HASTA QUE EL USUARIO PUEDA VER EL ELEMENTO
          behavior: "smooth", //TRANSICION LENTA
          block: "start", //SE DETIENE CUANDO LA VENTANA DEL NAVEGADOR ESTA EN LA PARTE SUPERIOR DEL ELEMENTO
        });
      }
    }
  }
});

//==============================
//CALCULA EL SUBTOTAL EN PAN QUE DEJO CUANDO EL USUARIO MODIFICA EL INPUT, ADEMAS RECALCULA EL TOTAL GENERAL
//==============================

function calcularSubtotalTotalDejo(inputCantidad) {
  const fila = inputCantidad.closest("tr");

  const cantidad = parseInt(inputCantidad.value) || 0;

  //OBTENIENDO EL ID ENVIADO Y RECALCULANDO LOS INPUTS DEL INVENTARIO DERECHO
  const idProducto = inputCantidad.getAttribute("data-id");
  sincronizarInventarioDerecho(idProducto, "dej", cantidad); // 'dej' DE DEJO

  const inputPrecio = fila.querySelector('input[name="dejo_precio[]"]');
  const precio = parseInt(inputPrecio.value) || 0;

  const subtotal = cantidad * precio;
  const inputTotal = fila.querySelector('input[name="dejo_total[]"]');
  inputTotal.value = subtotal;

  // CÁLCULO DEL TOTAL GENERAL DE PAN QUE DEJO *****

  const inputsSubtotales = document.querySelectorAll(
    'input[name="dejo_total[]"]',
  );
  let sumaTotalDejo = 0;

  inputsSubtotales.forEach((input) => {
    sumaTotalDejo += parseInt(input.value) || 0;
  });

  const inputTotalGeneral = document.getElementById("input_directo_pan_dejo");
  if (inputTotalGeneral) {
    document.getElementById("res_pan_dejo").value = sumaTotalDejo; // ASIGNA EL TOTAL DE PAN QUE DEJO AL INPUT DE RESULTADO PAN QUE DEJO EN TOTALES

    //FUNCION PARA SUMAR LOS TOTALES EN RESUMEN DEL CORTE
    sumarTotales();

    inputTotalGeneral.value = sumaTotalDejo;
  }
}

//==============================
//CALCULA EL SUBTOTAL DE BOLSAS CUANDO EL USUARIO MODIFICA EL INPUT, ADEMAS RECALCULA EL TOTAL GENERAL
//==============================

function calcularSubtotalTotalBolsas(inputElement) {
  const fila = inputElement.closest("tr");

  const encuentro =
    parseInt(fila.querySelector('input[name="bolsa_encuentro[]"]').value) || 0;
  const ingreso =
    parseInt(fila.querySelector('input[name="bolsa_ingreso[]"]').value) || 0;
  const dejo =
    parseInt(fila.querySelector('input[name="bolsa_dejo[]"]').value) || 0;

  let vendidas = encuentro + ingreso - dejo;

  fila.querySelector('input[name="bolsa_vendida[]"]').value = vendidas;

  const precio =
    parseInt(fila.querySelector('input[name="bolsa_precio[]"]').value) || 0;
  const subtotal = vendidas * precio;
  fila.querySelector('input[name="bolsa_subtotal[]"]').value = subtotal;

  // CÁLCULO DEL TOTAL GENERAL DE BOLSAS*****

  const inputsSubtotales = document.querySelectorAll(
    'input[name="bolsa_subtotal[]"]',
  );
  let sumaTotalBolsas = 0;

  inputsSubtotales.forEach((input) => {
    sumaTotalBolsas += parseInt(input.value) || 0;
  });

  const inputTotalGeneral = document.getElementById("suma_bolsas");
  if (inputTotalGeneral) {
    inputTotalGeneral.value = sumaTotalBolsas;
    document.getElementById("res_bolsa_vendida").value = sumaTotalBolsas; // ASIGNA EL TOTAL DE BOLSAS AL INPUT DE RESULTADO BOLSAS EN TOTALES
    //FUNCION PARA SUMAR LOS TOTALES EN RESUMEN DEL CORTE
    sumarTotales();
  }
}

//==============================
//FUNCIONES PARA AGREGAR FILAS DE MERMA Y CALCULAR SUBTOTALES Y TOTAL GENERAL DE MERMA
//==============================

//AGREGA NUEVA FILA AL DAR CLICK GRACIAS A LA PLANTILLA
function agregarFilaMerma() {
  //BUSCA EL CUERPO DE LA DEVOLUCION
  const filaBody = document.getElementById("cuerpo_devolucion");
  //BUSCA LA PLANTILLA DE FILA MERMA
  const plantilla = document.getElementById("fila_plantilla_merma");
  //CLONA LA PLANTILLA PARA CREAR UNA NUEVA FILA
  const nuevaFila = plantilla.cloneNode(true);

  //QUITANDO EL ID PARA QUE NO EXISTAN DUPLICADOS
  nuevaFila.removeAttribute("id");
  //QUITANDO LA CLASE D-NONE PARA QUE SEA VISIBLE
  nuevaFila.classList.remove("d-none");

  //HABILITANDO LOS INPUTS PARA QUE EL USUARIO PUEDA EDITARLOS
  const inputs = nuevaFila.querySelectorAll("input");
  inputs.forEach((input) => input.removeAttribute("disabled"));

  //AGREGANDO LA NUEVA FILA AL CUERPO DE LA DEVOLUCION ASI EL USUARIO PUEDE VER LA FILA
  filaBody.appendChild(nuevaFila);
}

// FUNCION QUE SELECCIONA EL PRODUCTO DEL BUSCADOR DE MERMA Y ASIGNA EL PRECIO Y ID CORRESPONDIENTE
function seleccionarBuscadorMerma(inputBuscador) {
  //BUSCA LA FILA QUE GENERO EL CAMBIO
  const fila = inputBuscador.closest("tr");
  //OBTIENE EL VALOR ESCRITO POR EL USUARIO EN EL INPUT DEL BUSCADOR
  const valorEscrito = inputBuscador.value;
  //BUSCA EL ELEMENTO CON ID "lista_productos_merma" Y OBTIENE TODAS LAS OPCIONES DEL DATALIST
  const datalistOpciones = document.querySelectorAll(
    "#lista_productos_merma option",
  );

  let precioEncontrado = 0;
  let idEncontrado = "";

  // BUSCA EN EL DATALIST LA OPCION QUE COINCIDA CON EL VALOR ESCRITO POR EL USUARIO
  datalistOpciones.forEach((opcion) => {
    if (opcion.value === valorEscrito) {
      precioEncontrado = parseInt(opcion.getAttribute("data-precio"));
      idEncontrado = opcion.getAttribute("data-id");
    }
  });

  // ASIGNA EL ID Y PRECIO EN LOS INPUTS CORRESPONDIENTES DE LA FILA
  fila.querySelector(".input-id-merma").value = idEncontrado;
  fila.querySelector(".input-precio-merma").value = precioEncontrado;

  // SI NO SE SELECCIONO NINGUN PRODUCTO DEL DATALIST, SE MUESTRA UNA ALERTA Y SE LIMPIA EL INPUT DEL BUSCADOR
  if (idEncontrado === "") {
    inputBuscador.value = "";
    alert("Por favor, selecciona un producto de la lista desplegable.");
  }
}

//FUNCION QUE CALCULA EL SUBTOTAL DE MERMA Y EL TOTAL GENERAL DE MERMA
function calcularSubtotalTotalMerma(inputPiezas) {
  const fila = inputPiezas.closest("tr");
  const piezas = parseInt(inputPiezas.value) || 0;
  const precio = parseInt(fila.querySelector(".input-precio-merma").value) || 0;

  fila.querySelector(".input-total-merma").value = piezas * precio;

  //OBTENIENDO EL TOTAL GENERAL
  let sumaTotalGeneral = 0;
  //TOMANDO DEL CUERPO DE DEVOLUCION Y EXCLUYENDO AL QUE ES MI PLANTILLA, TOMANDO SOLO LOS INPU TOTAL
  document
    .querySelectorAll(
      "#cuerpo_devolucion tr:not(#fila_plantilla_merma) .input-total-merma",
    )
    .forEach((input) => {
      sumaTotalGeneral += parseInt(input.value) || 0;
    });

  const inputTotalGeneral = document.getElementById("suma_monto_merma");
  if (inputTotalGeneral) {
    inputTotalGeneral.value = sumaTotalGeneral; //MANDANDO EL VALOR DE LA SUMA TOTAL

    document.getElementById("res_devolucion").value = sumaTotalGeneral; // ASIGNA EL TOTAL DE MERMA AL INPUT DE RESULTADO MERMA EN TOTALES

    //FUNCION PARA SUMAR LOS TOTALES EN RESUMEN DEL CORTE
    sumarTotales();
  }
}

function eliminarFilaMerma(btnEliminar) {
  // ELIMINANDO FILA
  btnEliminar.closest("tr").remove();

  //SUMANDO DE NUEVO EL TOTAL GENERAL DE MERMA, YA QUE SE ELIMINO UNA FILA
  let sumaTotalGeneral = 0;

  // SI AUN HAY FILAS RESTANTES, SELECCIONA LOS INPUTS DE TOTAL MERMA DE ESAS FILAS EXCLUYENDO LA FILA PLANTILLA
  const inputsRestantes = document.querySelectorAll(
    "#cuerpo_devolucion tr:not(#fila_plantilla_merma) .input-total-merma",
  );

  // SI NO HAY LA SUMA SE MANTIENE EN CERO, SI HAY, SE SUMAN LOS VALORES DE LOS INPUTS RESTANTES
  inputsRestantes.forEach((input) => {
    sumaTotalGeneral += parseInt(input.value) || 0;
  });

  //COLOCANDO EL TOTAL GENERAL DE MERMA EN EL INPUT CORRESPONDIENTE
  const inputTotalGeneral = document.getElementById("suma_monto_merma");
  if (inputTotalGeneral) {
    inputTotalGeneral.value = sumaTotalGeneral;
    document.getElementById("res_devolucion").value = sumaTotalGeneral; // ASIGNA EL TOTAL DE MERMA AL INPUT DE RESULTADO MERMA EN TOTALES
  }
}

// ==========================================
// FUNCIONES PARA GASTOS, LÓGICA PARA GASTOS EN EFECTIVO
// ==========================================

// AGREGA NUEVA FILA A LOS GASTOS EN EFECTIVO, USA CODIGO ANTES USADO PERO ADAPTADO
function agregarFilaGastoDinero() {
  const filaBody = document.getElementById("cuerpo_gastos");
  const plantilla = document
    .getElementById("fila_plantilla_gasto_dinero")
    .cloneNode(true);

  plantilla.removeAttribute("id");
  plantilla.classList.remove("d-none");
  plantilla
    .querySelectorAll("input")
    .forEach((input) => input.removeAttribute("disabled"));

  filaBody.appendChild(plantilla);
}

// BUSCA EL ID DEL GASTO EN EFECTIVO A BUSCAR Y LO ASIGNA AL INPUT CORRESPONDIENTE DE LA FILA
function seleccionarBuscadorGastoDinero(inputBuscador) {
  const fila = inputBuscador.closest("tr");
  const valorEscrito = inputBuscador.value;
  const opciones = document.querySelectorAll("#lista_tipos_gasto option");

  let idEncontrado = "";
  opciones.forEach((opcion) => {
    if (opcion.value === valorEscrito) {
      idEncontrado = opcion.getAttribute("data-id");
    }
  });

  fila.querySelector(".input-id-gasto").value = idEncontrado;

  // SI NO SE SELECCIONO NINGUN GASTO DEL DATALIST, SE MUESTRA UNA ALERTA Y SE LIMPIA EL INPUT DEL BUSCADOR
  if (idEncontrado === "") {
    inputBuscador.value = "";
    alert("Por favor, selecciona un producto de la lista desplegable.");
  }
}

//CALCULA EL MONTO TOTAL POR LOS GASTOS
function calcularTotalGeneralGastos() {
  const totalGastoDinero =
    parseInt(document.getElementById("suma_monto_gasto_efectivo").value) || 0;
  const totalGastoProducto =
    parseFloat(document.getElementById("suma_gastos_producto").value) || 0;

  const totalGeneralGastos = totalGastoDinero + totalGastoProducto;

  document.getElementById("suma_gastos").value = totalGeneralGastos;

  document.getElementById("res_gastos").value = totalGeneralGastos; // ASIGNA EL TOTAL DE GASTOS AL INPUT DE RESULTADO GASTOS EN TOTALES

  //FUNCION PARA SUMAR LOS TOTALES EN RESUMEN DEL CORTE
  sumarTotales();
}

// CALCULA EL TOTAL DE GASTOS EN EFECTIVO, SUMANDO LOS INPUTS VISIBLES
function calcularTotalGastosDineroEfectivo() {
  let sumaTotalGastos = 0;
  // SUMA LOS VALORES DE LOS INPUTS DE MONTO DE GASTO, EXCLUYENDO LA FILA PLANTILLA
  document
    .querySelectorAll(
      "#cuerpo_gastos tr:not(#fila_plantilla_gasto_dinero) .input-monto-gasto",
    )
    .forEach((input) => {
      sumaTotalGastos += parseInt(input.value) || 0;
    });

  const totalGastoInput = document.getElementById("suma_monto_gasto_efectivo");
  if (totalGastoInput) {
    totalGastoInput.value = sumaTotalGastos;
  }

  calcularTotalGeneralGastos();
}

// FUNCION PARA ELIMINAR UNA FILA DE LOS GASTOS EN EFECTIVO
function eliminarFilaGastoDinero(btn) {
  btn.closest("tr").remove();
  calcularTotalGastosDineroEfectivo(); // VUELVE A CALCULAR EL GASTO TOTAL TRAS BORRAR LA FILA
}

// ==========================================
// FUNCIONES PARA LOS GASTOS DE SALIDA PRODUCTOS
// ==========================================

// AGREGA NUEVA FILA A LOS GASTOS DE SALIDA DE PRODUCTOS, USA CODIGO ANTES USADO PERO ADAPTADO
function agregarFilaGastoProducto() {
  const filaBody = document.getElementById("cuerpo_gastos_producto");
  const plantilla = document
    .getElementById("fila_plantilla_gasto_producto")
    .cloneNode(true);

  plantilla.removeAttribute("id");
  plantilla.classList.remove("d-none");
  plantilla
    .querySelectorAll("input")
    .forEach((input) => input.removeAttribute("disabled"));

  filaBody.appendChild(plantilla);
}

// BUSCA EL ID DEL CONCEPTO EN EL GASTO DE SALIDA DE PRODUCTOS Y LO ASIGNA AL INPUT OCULTO
function seleccionarBuscadorConceptoProducto(inputBuscador) {
  const fila = inputBuscador.closest("tr");
  const valorEscrito = inputBuscador.value;
  const opciones = document.querySelectorAll("#lista_tipos_gasto option");

  let idEncontrado = "";
  opciones.forEach((opcion) => {
    if (opcion.value === valorEscrito) {
      idEncontrado = opcion.getAttribute("data-id");
    }
  });

  fila.querySelector(".input-id-concepto-prod").value = idEncontrado;

  // SI NO SE SELECCIONO NINGUN GASTO DEL DATALIST, SE MUESTRA UNA ALERTA Y SE LIMPIA EL INPUT DEL BUSCADOR
  if (idEncontrado === "") {
    inputBuscador.value = "";
    alert("Por favor, selecciona un producto de la lista desplegable.");
  }
}

// BUSCA EL ID DEL PRODUCTO EN EL GASTO DE SALIDA A BUSCAR Y LO ASIGNA AL INPUT CORRESPONDIENTE DE LA FILA
function seleccionarBuscadorGastoProducto(inputBuscador) {
  const fila = inputBuscador.closest("tr");
  const valorEscrito = inputBuscador.value;
  const opciones = document.querySelectorAll("#lista_productos_gasto option");

  let idEncontrado = "";
  let precioProducto = 0;
  opciones.forEach((opcion) => {
    if (opcion.value === valorEscrito) {
      idEncontrado = opcion.getAttribute("data-id");
      precioProducto = opcion.getAttribute("data-precio");
    }
  });

  fila.querySelector(".input-id-prod-gasto").value = idEncontrado;
  fila.querySelector(".input_precio_gasto_producto").value = precioProducto;

  // SI NO SE SELECCIONO NINGUN GASTO DEL DATALIST, SE MUESTRA UNA ALERTA Y SE LIMPIA EL INPUT DEL BUSCADOR
  if (idEncontrado === "") {
    inputBuscador.value = "";
    alert("Por favor, selecciona un producto de la lista desplegable.");
  }
}

// CALCULA EL TOTAL DE GASTOS POR PRDUCTOS QUE SALIERON DEL EXPENDIO, SUMANDO LOS INPUTS VISIBLES
function calcularTotalGastosDineroProducto(inputElemento) {
  //OBTENCION DEL SUBTOTAL
  const fila = inputElemento.closest("tr");

  const cantidad =
    parseInt(fila.querySelector('input[name="gasto_prod_cantidad[]"]').value) ||
    0;
  const precio =
    parseInt(fila.querySelector('input[name="gasto_prod_precio[]"]').value) ||
    0;

  let subtotal = cantidad * precio;

  fila.querySelector('input[name="gasto_prod_subtotal[]"]').value = subtotal;

  //SUMA DE TODOS LOS SUBTOTALES
  let sumaTotalGastos = 0;
  // SUMA LOS VALORES DE LOS INPUTS DE MONTO DE GASTO, EXCLUYENDO LA FILA PLANTILLA
  document
    .querySelectorAll(
      "#cuerpo_gastos_producto tr:not(#fila_plantilla_gasto_producto) .input_subtotal_gasto_producto",
    )
    .forEach((input) => {
      sumaTotalGastos += parseInt(input.value) || 0;
    });

  const totalGastoInput = document.getElementById("suma_gastos_producto");
  if (totalGastoInput) {
    totalGastoInput.value = sumaTotalGastos;
  }

  calcularTotalGeneralGastos();
}

// FUNCION PARA ELIMINAR UNA FILA DE LOS GASTOS DE SALIDA DE PRODUCTOS
function eliminarFilaGastoProducto(btn) {
  // ELIMINANDO FILA
  btn.closest("tr").remove();

  //SUMANDO DE NUEVO EL SUBTOTAL DE GASTOS POR PRODUCTOS, YA QUE SE ELIMINO UNA FILA
  let sumaTotalGeneral = 0;

  // SI AUN HAY FILAS RESTANTES, SELECCIONA LOS INPUTS DE TOTAL MERMA DE ESAS FILAS EXCLUYENDO LA FILA PLANTILLA
  const inputsRestantes = document.querySelectorAll(
    "#cuerpo_gastos_producto tr:not(#fila_plantilla_gasto_producto) .input_subtotal_gasto_producto",
  );

  // SI NO HAY LA SUMA SE MANTIENE EN CERO, SI HAY, SE SUMAN LOS VALORES DE LOS INPUTS RESTANTES
  inputsRestantes.forEach((input) => {
    sumaTotalGeneral += parseInt(input.value) || 0;
  });

  //COLOCANDO EL TOTAL GENERAL DE MERMA EN EL INPUT CORRESPONDIENTE
  const inputTotalGeneral = document.getElementById("suma_gastos_producto");
  if (inputTotalGeneral) {
    inputTotalGeneral.value = sumaTotalGeneral;
  }

  //CALCULA EL TOTAL GENERAL DE GASTOS, SUMANDO EL TOTAL DE GASTOS EN EFECTIVO Y EL TOTAL DE GASTOS POR PRODUCTOS
  calcularTotalGeneralGastos();
}

//=========================================
// FUNCIONES (LOGICA) PARA PAGO CON TARJETA
//=========================================

// AGREGA NUEVA FILA A LOS PAGOS CON TARJETA, USA CODIGO ANTES USADO PERO ADAPTADO
function agregarFilaTarjeta() {
  const filaBody = document.getElementById("cuerpo_tarjeta");
  const plantilla = document.getElementById("fila_plantilla_tarjeta");
  const nuevaFila = plantilla.cloneNode(true);

  nuevaFila.removeAttribute("id");
  nuevaFila.classList.remove("d-none");

  const inputs = nuevaFila.querySelectorAll("input");
  inputs.forEach((input) => input.removeAttribute("disabled"));

  filaBody.appendChild(nuevaFila);
}

// FUNCION QUE SELECCIONA EL PRODUCTO DEL BUSCADOR DE TARJETA Y ASIGNA EL PRECIO Y ID CORRESPONDIENTE
function seleccionarBuscadorTarjeta(inputBuscador) {
  const fila = inputBuscador.closest("tr");
  const valorEscrito = inputBuscador.value;
  const datalistOpciones = document.querySelectorAll(
    "#lista_productos_tarjeta option",
  );

  let precioEncontrado = 0;
  let idEncontrado = "";

  datalistOpciones.forEach((opcion) => {
    if (opcion.value === valorEscrito) {
      precioEncontrado = parseInt(opcion.getAttribute("data-precio")) || 0;
      idEncontrado = opcion.getAttribute("data-id");
    }
  });

  fila.querySelector(".input-id-tarjeta").value = idEncontrado;
  fila.querySelector(".input-precio-tarjeta").value = precioEncontrado;

  // SI NO SE SELECCIONO NINGUN GASTO DEL DATALIST, SE MUESTRA UNA ALERTA Y SE LIMPIA EL INPUT DEL BUSCADOR
  if (idEncontrado === "") {
    inputBuscador.value = "";
    alert("Por favor, selecciona un producto de la lista desplegable.");
  }

  calcularSubtotalTotalTarjeta(fila.querySelector(".input-piezas-tarjeta"));
}

//CALCULA EL SUBTOTAL DE TARJETA Y EL TOTAL GENERAL DE TARJETA
function calcularSubtotalTotalTarjeta(inputPiezas) {
  const fila = inputPiezas.closest("tr");
  const piezas = parseInt(inputPiezas.value) || 0;
  const precio =
    parseInt(fila.querySelector(".input-precio-tarjeta").value) || 0;

  fila.querySelector(".input-total-tarjeta").value = piezas * precio;

  let sumaTotalGeneral = 0;

  document
    .querySelectorAll(
      "#cuerpo_tarjeta tr:not(#fila_plantilla_tarjeta) .input-total-tarjeta",
    )
    .forEach((input) => {
      sumaTotalGeneral += parseInt(input.value) || 0;
    });

  const inputTotalGeneral = document.getElementById("suma_monto_tarjeta");
  if (inputTotalGeneral) {
    inputTotalGeneral.value = sumaTotalGeneral;

    document.getElementById("res_tarjeta").value = sumaTotalGeneral; // ASIGNA EL TOTAL DE TARJETA AL INPUT DE RESULTADO TARJETA EN TOTALES

    //FUNCION PARA SUMAR LOS TOTALES EN RESUMEN DEL CORTE
    sumarTotales();
  }
}

// FUNCION PARA ELIMINAR UNA FILA DE LOS PAGOS CON TARJETA
function eliminarFilaTarjeta(btnEliminar) {
  btnEliminar.closest("tr").remove();
  calcularSubtotalTotalTarjeta(btnEliminar);
}

//==============================
//FUNCIONES PARA FIADOS Y PAGOS DE FIADO
//==============================

//===============================
//FUNCIONES DE FIADOS NUEVOS

//FUNCION PARA AGREGAR FILA
function agregarFilaFiado() {
  const filaBody = document.getElementById("cuerpo_pendientes");
  const plantilla = document
    .getElementById("fila_plantilla_fiado")
    .cloneNode(true);

  plantilla.removeAttribute("id");
  plantilla.classList.remove("d-none");
  plantilla
    .querySelectorAll("input, select")
    .forEach((el) => el.removeAttribute("disabled"));

  filaBody.appendChild(plantilla);
}

//FUNCION QUE CALCULA EL SUBTOTAL DE FIADO Y EL TOTAL GENERAL DE FIADO
function calcularSubtotalFiado(inputPiezas) {
  if (!inputPiezas) return; // SI ESTA VACIO

  const fila = inputPiezas.closest("tr");
  const piezas = parseInt(inputPiezas.value) || 0;
  const precio = parseInt(fila.querySelector(".input-precio-fiado").value) || 0;

  fila.querySelector(".input-total-fiado").value = piezas * precio;

  let sumaFiadosNuevos = 0;
  document
    .querySelectorAll(
      "#cuerpo_pendientes tr:not(#fila_plantilla_fiado) .input-total-fiado",
    )
    .forEach((input) => {
      sumaFiadosNuevos += parseInt(input.value) || 0;
    });

  const inputTotalFiados = document.getElementById("suma_fiados");
  if (inputTotalFiados) {
    inputTotalFiados.value = sumaFiadosNuevos;

    document.getElementById("res_fiado").value = sumaFiadosNuevos; // ASIGNA EL TOTAL DE FIADOS AL INPUT DE RESULTADO FIADO EN TOTALES

    //FUNCIONN PARA SUMAR LOS TOTALES EN RESUMEN DEL CORTE
    sumarTotales();
  }
}

//FUNCION QUE SELECCIONA EL PRODUCTO DEL BUSCADOR DE FIADO Y ASIGNA EL PRECIO Y ID CORRESPONDIENTE
function seleccionarBuscadorFiado(inputBuscador) {
  const fila = inputBuscador.closest("tr");
  const valorEscrito = inputBuscador.value;
  const opciones = document.querySelectorAll("#lista_productos_fiado option");

  let precioEncontrado = 0;
  let idEncontrado = "";

  opciones.forEach((opcion) => {
    if (opcion.value === valorEscrito) {
      precioEncontrado = parseInt(opcion.getAttribute("data-precio")) || 0;
      idEncontrado = opcion.getAttribute("data-id");
    }
  });

  fila.querySelector(".input-id-fiado").value = idEncontrado;

  // ASIGNANDO EL PRECIO EN EL INPUT CORRESPONDIENTE DE LA FILA
  fila.querySelector(".input-precio-fiado").value = precioEncontrado;

  // SI NO SE SELECCIONO NINGUN GASTO DEL DATALIST, SE MUESTRA UNA ALERTA Y SE LIMPIA EL INPUT DEL BUSCADOR
  if (idEncontrado === "") {
    inputBuscador.value = "";
    alert("Por favor, selecciona un producto de la lista desplegable.");
  }

  calcularSubtotalFiado(fila.querySelector(".input-piezas-fiado"));
}

function eliminarFilaFiado(btnEliminar) {
  btnEliminar.closest("tr").remove();
  calcularSubtotalFiado(btnEliminar);
}

//==============================
//FUNCIONES PARA PAGOS PENDIENTES O COBRO DE DEUDAS
//==============================

function calcularTotalCobrosRecuperados() {
  let totalAbono = 0;
  const checkboxes = document.querySelectorAll(
    ".check-cobro-pendiente:checked",
  );

  checkboxes.forEach((chk) => {
    totalAbono += parseInt(chk.getAttribute("data-monto")) || 0;
  });

  const inputTotalAbono = document.getElementById("suma_cobros_recuperados");
  if (inputTotalAbono) {
    inputTotalAbono.value = totalAbono;

    document.getElementById("res_pago_fiado").value = totalAbono; // ASIGNA EL TOTAL DE ABONOS AL INPUT DE RESULTADO FIADO EN TOTALES

    //FUNCIONN PARA SUMAR LOS TOTALES EN RESUMEN DEL CORTE
    sumarTotales();
  }
}

//=============================
//FUNCION PARA SUMAR TODOS LOS TOTALES (RESULTADOS) DEL CORTE
//=============================

function sumarTotales() {
  // SUMANDO TODAS LAS ENTRADAS (+)
  let panEncuentro =
    parseInt(document.getElementById("res_pan_encuentro").value) || 0;
  let panBlanco =
    parseInt(document.getElementById("res_pan_blanco").value) || 0;
  let panComprado =
    parseInt(document.getElementById("res_pan_comprado").value) || 0;
  let fondoInicial =
    parseInt(document.getElementById("res_fondo_inicial").value) || 0;
  let bolsas =
    parseInt(document.getElementById("res_bolsa_vendida").value) || 0;
  let abarrotes =
    parseInt(document.getElementById("res_abarrotes_vendidos").value) || 0;
  let abonosFiados =
    parseInt(document.getElementById("res_pago_fiado").value) || 0;

  let totalEntradas =
    panEncuentro +
    panBlanco +
    panComprado +
    fondoInicial +
    bolsas +
    abarrotes +
    abonosFiados;

  // SUMANDO TODAS LAS SALIDAS (-)
  let devolucion =
    parseInt(document.getElementById("res_devolucion").value) || 0;
  let gastos = parseInt(document.getElementById("res_gastos").value) || 0;
  let panDejo = parseInt(document.getElementById("res_pan_dejo").value) || 0;
  let fondoFinal =
    parseInt(document.getElementById("res_fondo_final").value) || 0;
  let tarjeta = parseInt(document.getElementById("res_tarjeta").value) || 0;
  let nuevosFiados = parseInt(document.getElementById("res_fiado").value) || 0;

  let totalSalidas =
    devolucion + gastos + panDejo + fondoFinal + tarjeta + nuevosFiados;

  // EFECTIVO A ENTREGAR (ENTRADAS - SALIDAS)
  let efectivoAEntregar = totalEntradas - totalSalidas;

  document.getElementById("res_efectivo_entregar").value = efectivoAEntregar;
}

//==============================
// FUNCIONES PARA EL INVENTARIO DERECHO DE ABARROTES Y PANES
//==============================

// ALTERNAR ENTRE INVENTARIO DE ABARROTES Y PANES
function alternarVistaInventario() {
  //OBTENIENDO EL SWITCH PARA ALTERNAR ENTRE VISTA DE ABARROTES Y PAN
  const chk = document.getElementById("switchVistaInv");
  //GUARDANDO EL DIV DONDE SE MUESTRAN LOS ABARROTES, PLANTILLA
  const vistaAb = document.getElementById("vista_abarrotes");
  //GUARDANDO EL DIV DONDE SE MUESTRAN LOS PANES, PLANTILLA
  const vistaPan = document.getElementById("vista_panes");
  //GUARDANDO EL TITULO DEL INVENTARIO
  const titulo = document.getElementById("titulo_inventario_derecho");

  if (chk.checked) {
    //OCULTANDO UN DIV PARA MOSTRAR EL OTRO
    vistaAb.classList.add("d-none");
    vistaPan.classList.remove("d-none");
    //CAMBIANDO EL TITULO DEL INVENTARIO DERECHO SEGUN LA VISTA SELECCIONADA
    titulo.innerHTML =
      '<i class="bi bi-basket2 me-2 texto-lecaroz-naranja"></i>INVENTARIO DETALLADO DE PANES';
  } else {
    vistaPan.classList.add("d-none");
    vistaAb.classList.remove("d-none");
    titulo.innerHTML =
      '<i class="bi bi-shop me-2 texto-lecaroz-naranja"></i>INVENTARIO DE ABARROTES';
  }
}

// BUSCADOR EN TIEMPO REAL PARA EL INVENTARIO DERECHO
function buscarProductoInventario() {
  //EL TEXTO ESCRITO POR EL USUARIO SE PASA A MINUSCULAS
  const palabraEscritaPorUsuario = document
    .getElementById("buscadorAbarrotes")
    .value.toLowerCase();

  //BUSCA LOS ELEMENTOS QUE EN SU CLASE TENGAN EL ELEMENTO fila-producto
  document.querySelectorAll(".fila-producto").forEach((fila) => {
    //OBTENIENDO EL NOMBRE DEL PRODUCTO EN ESA FILA EN MINUSCULAS
    const nombreProducto = fila
      .querySelector(".nombre-producto")
      .innerText.toLowerCase();
    //COLOCA ESTILO VISIBLE A LA FILA SI includes(filtro) DEVUELVE TRUE POR QUE LA PALABRA ESCRITA POR EL USUARIO CONTIENE EL NOMBRE DEL PRODUCTO
    fila.style.display = nombreProducto.includes(palabraEscritaPorUsuario)
      ? ""
      : "none";
  });
}

//==============================
// FUNCIONES PARA SINCRONIZAR EL INVENTARIO DERECHO (PANES) DADO QUE ES LO UNICO QUE EL EMPLEADO YA RELLENO
//==============================

//FUNCION PARA SINCRONIZAR (ACTUALIZAR) EL INVENTARIO DERECHO SEGUN LO QUE EL USUARIO COLOQUE EN LO PANELES DEL ACORDEON DETALLADO
function sincronizarInventarioDerecho(idProducto, tipoCampo, valorCantidad) {
  // BUSCA EL INPUT DERECHO (ej. pan_enc_43, pan_ing_43), COMILLAS SIMPLES INVERSAS PARA EVITAR CONCATENAR CON + Y COMILLAS, EL CODIGO ES MAS LIMPIO
  const inputDerecho = document.getElementById(
    `pan_${tipoCampo}_${idProducto}`,
  );

  if (inputDerecho) {
    // SI LA CANTIDAD ES MAYOR QUE CERO IMPRIME LA CANTIDAD, SI NO LO ES LO DEJA EN CERO
    inputDerecho.value = valorCantidad > 0 ? valorCantidad : 0;

    // OBTENIENDO LOS VALORES DE LOS ELEMENTOS PARA HACER LAS OPERACIONES ARITMETICAS
    const enc =
      parseInt(document.getElementById(`pan_enc_${idProducto}`).value) || 0;
    const ing =
      parseInt(document.getElementById(`pan_ing_${idProducto}`).value) || 0;
    const dej =
      parseInt(document.getElementById(`pan_dej_${idProducto}`).value) || 0;

    // APLICANDO LA FORMULA PARA OBTENER CUANTA CANTIDAD SE VENDIO
    const vendido = enc + ing - dej;

    // IMPRIMIENDO LAS PIEZAS VENDIDAS
    const inputVendido = document.getElementById(`pan_ven_${idProducto}`);
    if (inputVendido) {
      inputVendido.value = vendido >= 0 ? vendido : 0;
    }
  }
}

//================================================
// CÁLCULO DE VENTAS (PIEZAS Y DINERO) DE ABARROTES, NO ES EL MISMO QUE EL DE PANES QUE ESTA ARRIBA
//================================================
function calcularVentaAbarrotes(idProducto) {
  // LAS CANTIDADES DE CADA FILA QUE EJECUTA LA FUNCION
  const enc =
    parseInt(document.getElementById(`ab_enc_${idProducto}`).value) || 0;
  const ing =
    parseInt(document.getElementById(`ab_ing_${idProducto}`).value) || 0;
  const dej =
    parseInt(document.getElementById(`ab_dej_${idProducto}`).value) || 0;

  // CALCULO ARITMETICO
  let piezasVendidas = enc + ing - dej;

  // IMPRIMIENDO PIEZAS VENDIDAS
  const inputVendido = document.getElementById(`ab_ven_${idProducto}`);
  if (inputVendido) {
    inputVendido.value = piezasVendidas >= 0 ? piezasVendidas : "";
  }

  // RECALCULANDO LA SUMA DE DINERO DEL INVENTARIO PARA ABARROTES
  sumarTotalDineroAbarrotes();
}

//CALCULA CUANTO DINERO DEBE DE DARSE EN EFECTIVO POR LOS ABARROTES VENDIDOS
function sumarTotalDineroAbarrotes() {
  let sumaTotalDinero = 0;

  // TOMA TODAS LAS FILAS DE ABARROTES PARA SUMAR SUS VENDIDOS
  const filasAbarrotes = document.querySelectorAll(".fila-abarrote");

  filasAbarrotes.forEach((fila) => {
    // DE ESA FILA MULT
    const inputPiezasVendidas = fila.querySelector(".inp-ab-ven");
    const inputPrecio = fila.querySelector(".inp-ab-pre");

    if (inputPiezasVendidas && inputPrecio) {
      const piezas = parseInt(inputPiezasVendidas.value) || 0;
      const precioUnitario = parseInt(inputPrecio.value) || 0;

      sumaTotalDinero += piezas * precioUnitario;
    }
  });

  // IMPRIMIENDO EL TOTAL POR TODOS LOS ABARROTES VENDIDOS
  const inputTotalDinero = document.getElementById("suma_dinero_abarrotes");
  if (inputTotalDinero) {
    inputTotalDinero.value = sumaTotalDinero;
  }

  // ENVIANDO ESTE VALOR AL RESUMEN GENERAL O RESUMEN DEL CORTE (TOTALES)
  const inputResumenAbarrotes = document.getElementById(
    "res_abarrotes_vendidos",
  );
  if (inputResumenAbarrotes) {
    inputResumenAbarrotes.value = sumaTotalDinero;

    sumarTotales(); //RECALCULA EL EFECTIVO, POR QUE HUBO UN CAMBIO
  }
}

//================================================
// VALIDACIÓN PARA EL USUARIO DE DUPLICADOS EN LOS MODALES DE CATÁLOGO, LOS SUPERIORES
//================================================
function validarDuplicado(inputElemento, idDatalist, idAviso) {
  //OBTENIENDO LO QUE EL USUARIO ESCRIBIO, EN MINUSCULAS
  const textoEscrito = inputElemento.value.trim().toLowerCase();

  // OBTENIENDO OPCIONES DEL DATALIST CORRESPONDIENTE
  const opciones = document.querySelectorAll(`#${idDatalist} option`);
  const msjAdvertencia = document.getElementById(idAviso); //EL MENSAJE A MOSTRAR EN PANTALLA PARA ESE INPUT

  //OBTENIENDO EL BOTON DE GUARDAR DE ESE ELEMENTO EN EL QUE EL USUARIO ESCRIBIO
  const botonGuardar = inputElemento
    .closest("form")
    .querySelector(".btn-guardar");

  let esDuplicado = false;

  // COMPARANDO LO ESCRITO CON LAS OPCIONES DEL DATA LIST, SI EXISTE YA EN EL DATA LIST EL ESTADO DEL INPUT ES QUE ESTA DUPLICADO
  opciones.forEach((opcion) => {
    if (opcion.value.toLowerCase() === textoEscrito && textoEscrito !== "") {
      esDuplicado = true; //ESCRITO DUPLICADO
    }
  });

  // SI YA EXISTE EN EL DATALIST, ESTA DUPLICADO POR LO TANTO ADVERTIMOS
  if (esDuplicado) {
    msjAdvertencia.classList.remove("d-none"); // MOSTRANDO ADVERTENCIA
    inputElemento.classList.add("is-invalid"); // INPUT DE COLOR ROJO
    botonGuardar.disabled = true; // BLOQUEA EL BOTON DE GUARDAR PARA QUE NO PUEDA GUARDAR EL ELEMENTO DUPLICADO EN LA BD
  } else {
    msjAdvertencia.classList.add("d-none"); // MANTIENE LA ADVERTENCIA OCULTA O LA OCULTA SI YA ESTABA VISIBLE
    inputElemento.classList.remove("is-invalid"); // QUITA EL COLOR ROJO DEL INPUT SI ES QUE YA ESTABA
    botonGuardar.disabled = false; // DESBLOQUEA EL BOTON DE GUARDAR PARA QUE PUEDA GUARDAR EL ELEMENTO SI YA NO ESTA DUPLICADO
  }
}

// ==========================================
// LÓGICA DE GUARDADO DEL CORTE (AJAX + SWEETALERT2) PARA LA CONFIRMACION DEL USUARIO ANTES DE GUARDAR EL CORTE
// ==========================================
//A ESTA FUNCION SE LE ASIGNA EL EVENTO CLICK DEL BOTON DE GUARDAR CORTE, PARA QUE AL DAR CLICK SE EJECUTE LA LOGICA DE GUARDADO
//JS NO SE CONFUNDE POR EN EL PHP   UE EDITA EL CORTE, ESTA AGREGADO ESTE JS Y NO EL QUE SE USA PARA GUARDAR EL CORTE NUEVO
document
  .getElementById("btnGuardarCorte")
  .addEventListener("click", function () {
    // VALIDANDO QUE LOS ELEMENTOS CON required ESTEN LLENOS, SI NO LO ESTAN SE MUESTRA LA ALERTA NATIVA DEL NAVEGADOR
    const form = document.getElementById("formularioCorte");
    const btnGuardar = this; //GUARDANDO EL BOTON DE GUARDAR PARA DESHABILITARLO MIENTRAS SE PROCESA EL CORTE
    if (!form.checkValidity()) {
      form.reportValidity(); // MOSTRANDO ALERTAS NATIVAS DEL NAVEGADOR PARA CAMPOS QUE TIENEN required Y NO ESTAN LLENOS
      return;
    }

    Swal.fire({
      //ALERTA DE GUARDADO USANDO SWEETALERT2, PARA QUE EL USUARIO CONFIRME ANTES DE GUARDAR EL CORTE
      title: "¿Estás seguro de guardar el corte?",
      text: "Verifica que el efectivo a entregar y los totales coincidan.",
      icon: "warning",
      showCancelButton: true,
      confirmButtonColor: "#ff8c00", // NARANJA LECAROZ
      cancelButtonColor: "#6c757d",
      confirmButtonText:
        '<i class="bi bi-check-circle me-1"></i> Sí, guardar corte', //USANDO ICONO DE BOOTSTRAP ICONS
      cancelButtonText: "Revisar de nuevo",
    }).then((conf) => {
      if (conf.isConfirmed) {
        //SI EL USUARIO CONFIRMA, SE PROCEDE A GUARDAR EL CORTE

        btnGuardar.disabled = true; // DESHABILITANDO EL BOTON DE GUARDAR PARA EVITAR QUE EL USUARIO LO VUELVA A DAR CLICK MIENTRAS SE PROCESA EL CORTE

        // ALERTA DE ESPERA MIENTRAS SE PROCESA EL CORTE, PARA QUE EL USUARIO NO CIERRE LA VENTANA
        //ACTIVAR SOLO SI EL INTERNET ES LENTO, SI NO, SE PUEDE OMITIR Y SOLO MOSTRAR EL LOADING DE SWEETALERT2
        // Swal.fire({
        //   title: 'Guardando Corte...',
        //   html: 'Por favor no cierres la ventana.',
        //   allowOutsideClick: false,
        //   didOpen: () => {
        //     Swal.showLoading();
        //   }
        // });

        // OBTENIENDO DATOS DEL FORMULARIO PARA ENVIARLOS POR AJAX, USANDO FormData PARA ENVIAR LOS DATOS DEL FORMULARIO A PHP
        const formData = new FormData(form);

        // LOS INPUTS Y SELECTS DE LAS FILAS PLANTILLA NO ES NECESARIO ELIMINARLOS POR QUE YA TIENEN LA ETIQUETA disabled Y SON IGNORADOS PARA ENVIAR POR POST

        // CREACION DE LA PETICION AJAX USANDO fetch, SE ENVIA EL FormData AL PHP QUE PROCESA EL CORTE
        fetch("9_lecaroz_empleado_corte_pasado_BD.php", {
          method: "POST",
          body: formData,
        })
          .then((respues) => respues.json()) //SE ESPERA UNA RESPUESTA JSON DEL PHP, QUE INDICA SI EL CORTE SE GUARDO CON EXITO O HUBO UN ERROR
          .then((dato) => {
            //UNA VEZ CONVERTIDO A JSON, SE PROCEDE A MOSTRAR LA ALERTA DE EXITO O ERROR SEGUN EL ESTADO DE LA RESPUESTA
            if (dato.estatus === "ok") {
              Swal.fire({
                icon: "success",
                title: "¡Corte Guardado con Éxito!",
                text: dato.mensaje,
                confirmButtonColor: "#198754",
              }).then(() => {
                // RECARGANDO LA PAGINA PARA REFRESCAR EL FORMULARIO Y MOSTRAR EL NUEVO CORTE GUARDADO
                //AUNQUE SE PODRIA ENVIAR A OTRA PAGINA
                window.location.reload();
              });
            } else {
              Swal.fire({
                icon: "error",
                title: "Error al guardar",
                text: dato.mensaje || "Ocurrió un problema en el servidor.",
              });
              btnGuardar.disabled = false; // HABILITANDO EL BOTON DE GUARDAR PARA QUE EL USUARIO PUEDA INTENTAR GUARDAR DE NUEVO
            }
          })
          .catch((error) => {
            console.error("Error AJAX:", error);
            Swal.fire({
              icon: "error",
              title: "Error de Conexión",
              text: "No se pudo conectar con el servidor. Revisa tu conexión a internet.",
            });
          });
      }
    });
  });

// ==========================================
// FUNCIONES PARA EL CATALOGO FOTOGRAFICO DE CADA PAN
// ==========================================

// BUSCADOR PARA EL CATALOGO FOTOGRAFICO DE PANES, SE USA EL DATA-NOMBRE DE CADA TARJETA PARA FILTRAR
//CUANDO EL NAVEGADOR YA PROCESO TODO EL HTML, SE EJECUTA EL CODIGO PARA EL BUSCADOR DE TARJETAS DE PANES
document.addEventListener("DOMContentLoaded", function () {
  //OBTIENE EL OBJETO DEL INPUT DEL BUSCADOR Y TODAS LAS TARJETAS DE PANES
  const buscadorVisual = document.getElementById("buscador_visual");
  const tarjetasVisuales = document.querySelectorAll(".tarjeta-visual-item");

  if (buscadorVisual) {
    buscadorVisual.addEventListener("input", function (e) {
      // CUANDO EL USUARIO ESCRIBE EN EL BUSCADOR, SE OBTIENE EL VALOR ESCRITO, SE PASA A MINUSCULAS Y SE ELIMINAN ESPACIOS AL INICIO Y FINAL
      const termino = e.target.value.toLowerCase().trim();

      // RECORRIENDO TODAS LAS TARJETAS DE PANES PARA FILTRARLAS SEGUN EL NOMBRE QUE TIENEN EN SU DATA-NOMBRE
      tarjetasVisuales.forEach((tarjeta) => {
        // OBTENIENDO EL NOMBRE DEL PAN DE CADA TARJETA, SE PASA A MINUSCULAS EN PHP PARA COMPARAR CON EL NOMBRE EN JS
        const nombrePan = tarjeta.getAttribute("data-nombre");

        // SI EL NOMBRE DEL PAN INCLUYE EL TERMINO ESCRITO POR EL USUARIO, SE MUESTRA LA TARJETA, SI NO, SE OCULTA
        //CUANDO ESTA VACIO EL INPUT DE BUSQUEDA, EL VACIO ESTA DENTRO DE TODOS LOS NOMBRES, POR LO TANTO SE MUESTRAN TODAS LAS TARJETAS
        if (nombrePan.includes(termino)) {
          tarjeta.classList.remove("d-none");
        } else {
          tarjeta.classList.add("d-none"); //LAS OCULTA SI NO COINCIDEN CON EL BUSCADOR, SE USA display-none (d-none) PARA OCULTARLAS
        }
      });
    });
  }
});

// ==========================================
// FUNCION PARA GUARDAR CUALQUIER MODAL DE CATÁLOGO POR AJAX Y USANDO SWEETALERT2
// ==========================================
//CUANDO EL NAVEGADOR YA PROCESO TODO EL HTML, SE EJECUTA EL CODIGO PARA GUARDAR LOS MODALES
document.addEventListener("DOMContentLoaded", function () {
  // GUARDANDO LOS MODALES QUE TINENE ESTA CLASE
  const formulariosCatalogo = document.querySelectorAll(
    ".formulario-catalogo-ajax",
  );

  // RECORRIENDO CADA FORMULARIO PARA ASIGNARLE EL EVENTO SUBMIT
  formulariosCatalogo.forEach((form) => {
    form.addEventListener("submit", async function (e) {
      e.preventDefault(); // EVITA QUE EL FORMULARIO SE ENVIE DE FORMA TRADICIONAL Y RECARGUE LA PAGINA

      // BUSCA EL BOTON DE SUBMIT DENTRO DEL FORMULARIO Y GUARDA SU TEXTO ORIGINAL PARA RESTAURARLO DESPUES
      const botonSubmit = this.querySelector('button[type="submit"]');

      // BLOUEANDO EL BOTON DE SUBMIT PARA EVITAR DOBLE GUARDADO
      botonSubmit.disabled = true;

      try {
        //GUARDANDO DATOS DEL FORMULARIO EN UN OBJETO FormData PARA ENVIARLO POR AJAX
        const formData = new FormData(this);

        // ENVIANDO LA PETICION AJAX AL PHP QUE PROCESA EL CATALOGO, USANDO fetch, ESPERANDO UNA RESPUESTA JSON
        const respuesta = await fetch(
          "9_lecaroz_empleado_corte_pasado_BD.php",
          {
            method: "POST",
            body: formData,
          },
        );

        const datos = await respuesta.json();

        if (datos.estatus === "ok") {
          Swal.fire({
            icon: "success",
            title: "¡Guardado!",
            text: datos.mensaje || "El registro se agregó correctamente.",
            timer: 2000,
            showConfirmButton: false,
          }).then(() => {
            // RECARGANDO PAGINA PARA QUE SE MUESTREN LOS NUEVOS ELEMENTOS DEL CATALOGO, YA QUE EL DATALIST SE LLENA DESDE PHP
            window.location.reload();
          });
        } else {
          // ERROR DESDE PHP
          Swal.fire(
            "Error",
            datos.mensaje || "No se pudo guardar el registro.",
          );
          botonSubmit.disabled = false;
        }
      } catch (error) {
        // ERROR DE RED
        //console.error("Error AJAX Catálogos:", error);
        Swal.fire(
          "Error de Conexión",
          "Hubo un problema al comunicarse con el servidor.",
          "error",
        );
        botonSubmit.disabled = false;
      }
    });
  });
});

//================================
//LOGICA NECESARIA PARA ACTIVAR LOS ONINPUT DE LOS INPUTS QUE SE AGREGAN CON LAS CONSULTAS DE LA BD (PROVIENEN DEL CORTE SELECCIONADO PARA EDITAR)
//===============================

// FUNCION DE "INICIALIZACIÓN" AUTOMÁTICA PARA DATOS CARGADOS DESDE LA BASE DE DATOS
//UNA VEZ QUE SE CARGO LA PAGINA WEB POR COMPLETO, SE CREA UN EVENTO DE ESCUCHA
document.addEventListener("DOMContentLoaded", function () {
  //OBTENIENDO LOS INPUT QUE SE LLENAN DIRECTAMENTE DESDE LA BD
  //input[name="merma_piezas[]"]:not([disabled]) EL DISABLED INDICA QUE TODO AQUEL QUE NO SEA PLANTILLA
  //input[name^="inv_encuentro["] SELECCIONA LOS INPUTS QUE SU NOMBRE COMIENZA CON inv_encuentro[ (INVENTARIO DE ENCUENTRO) YA QUE SU NOMBRE ES INV_ENCUENTRO[ID_PRODUCTO] EN EL HTML
  const inputsPreLlenados = document.querySelectorAll(`
    input[name="encuentro_cant[]"], 
    input[name="blanco_pz_caja[]"], 
    input[name="comprado_cant[]"], 
    input[name="dejo_cant[]"],
    input[name="bolsa_encuentro[]"],
    input[name="merma_piezas[]"]:not([disabled]),
    input[name="gasto_monto_total[]"]:not([disabled]),
    input[name="gasto_prod_cantidad[]"]:not([disabled]),
    input[name="tarjeta_piezas[]"]:not([disabled]),
    input[name="pendiente_cant[]"]:not([disabled]),
    input[name^="inv_encuentro["]
  `);

  inputsPreLlenados.forEach((input) => {
    // DISPARANDO LOS EVENTOS ONINPUT DE LOS INPUTS GUARDADOS
    if (input.value !== "") {
      // DISPARA LOS EVENTOS Y HACE QUE SUBA EL VALOR HACIA ARRIBA DEL ARBOL, PARA QUE CUALQUIER FUNCION QUE "ESCUCHE" EL EVENTO input SE EJECUTE, COMO LOS CALCULOS DE TOTALES
      input.dispatchEvent(new Event("input", { bubbles: true }));
    }
  });

  // ESTA FUNCION ES PARA ACTIVAR EL CALCULO DE TOTALES DE COBROS PENDIENTES SI HAY CHECKBOXES MARCADOS, UNA VEZ QUE SE CARGA LA PAGINA SI ESTAN MARCADOS POR EL IF TERNARIO DEL PHP, ACTIVA LA FUNCION QUE ESTA EN EL JS PARA CALCULAR EL TOTAL DE COBROS RECUPERADOS, ESO A SU VEZ ACTIVA sumarTotales() PARA QUE EL EFECTIVO A ENTREGAR SE CALCULE
  const cobrosPagadosCheck = document.querySelectorAll(
    ".check-cobro-pendiente:checked",
  ); //OBTENIENDO LOS QUE TENGAN CHECKED, YA QUE EL PHP LOS MARCA SI YA ESTAN PAGADOS, PARA QUE SE SUMEN AL TOTAL DE COBROS RECUPERADOS
  if (cobrosPagadosCheck.length > 0) {
    //SI HAY ALMENOS UNO MARCADO
    calcularTotalCobrosRecuperados();
  }
});
