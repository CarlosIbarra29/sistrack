"use strict";
var Modulo = function() {

    var lista = ''; //lista de elementos
    var contadorDocumentos=0; //indice contador de elementos
    var validador; //validador del formulario

    var validacion = function() {
        //validacion de formulario
        const form = document.getElementById('submit_programacion');
        validador = FormValidation.formValidation(
            form,
            {
                locale: 'es_ES',
                localization: FormValidation.locales.es_ES,
                fields: {

                },
                plugins: {
                    trigger: new FormValidation.plugins.Trigger(),
                    submitButton: new FormValidation.plugins.SubmitButton(),
                    declarative: new FormValidation.plugins.Declarative({
                        html5Input: true,
                    }),
                    bootstrap: new FormValidation.plugins.Bootstrap({
                        //  eleInvalidClass: '', // Repace with uncomment to hide bootstrap validation icons
                        //  eleValidClass: '',   // Repace with uncomment to hide bootstrap validation icons
                    })
                }
            }
        ).on('core.form.valid', function() {
            toastr.success("Guardando, Por favor Espere...");
        }).on('core.form.invalid', function() {
            toastr.warning("Por favor, Ingrese la información marcada en rojo.");
            KTUtil.scrollTop();
        });

        $("#btnGuardar").click(function(e) {

            
            e.preventDefault();

            var modoMultiple = $("#copiar_servicio_si").is(":checked");

            if (modoMultiple) {

                var cantidad = Number($("#cantidad_servicios").val());

                if (
                    !Number.isInteger(cantidad) ||
                    cantidad < 2 ||
                    cantidad > 50
                ) {
                    toastr.warning(
                        "La cantidad debe ser un número entero entre 2 y 50."
                    );

                    $("#cantidad_servicios").focus();
                    return false;
                }

                $("#custodio_id").val("153").trigger("change");
                $("#folio_interno").val("");

                $("#custodio_multiple_hidden").remove();

                $("<input>", {
                    type: "hidden",
                    id: "custodio_multiple_hidden",
                    name: "custodio_id",
                    value: "153"
                }).appendTo("#submit_programacion");

            } else {
                $("#custodio_multiple_hidden").remove();
            }

            var clienteId = $("#cliente_id").val();


            if (clienteId === "0") {

                var razonSocial = $.trim($("#nuevo_cliente_razon_social").val());
                if (razonSocial === "") {

                    toastr.warning("Ingresa la razón social del nuevo cliente.");
                    $("#nuevo_cliente_razon_social").addClass("is-invalid").focus();

                    return false;
                }

                $("#nuevo_cliente_razon_social").removeClass("is-invalid");
            }

            // normal
            validador.validate().then(function(status) {

                if (status === "Valid") {

                    var btnGuardar =document.getElementById("btnGuardar");
                    KTUtil.btnWait(btnGuardar,"spinner spinner-right spinner-white pr-15","Espere...",true);
                    form.submit();
                }
            });
        });
    };

    var initEvents = function() {

        // SELECT CLIENTE BUSCABLE
        $("#cliente_id").select2({
            placeholder: "Buscar y seleccionar cliente...",
            allowClear: true,
            width: "100%",
            language: {
                noResults: function() {
                    return "No se encontraron clientes";
                },
                searching: function() {
                    return "Buscando...";
                }
            }
        });


        // SELECT CUSTODIO BUSCABLE


        $("#custodio_id").select2({
            placeholder: "Buscar y asignar custodio...",
            allowClear: true,
            width: "100%",
            language: {
                noResults: function() {
                    return "No se encontraron custodios";
                },
                searching: function() {
                    return "Buscando...";
                }
            }
        });

        var arrows = {
            leftArrow: '<i class="la la-angle-left"></i>',
            rightArrow: '<i class="la la-angle-right"></i>'
        }

        // $("#id_municipio").select2({
        //     placeholder: "Seleccione una opción",
        //     allowClear: true
        // });

        $("#id_estado").select2({
            placeholder: "Seleccione una opción",
            allowClear: true
        });

        lista = construyeElementosLista();
        //botón agregar otro archivo
        $( ".hrefAgregarOtro" ).on( "click", function(event) {
            event.preventDefault();
            addArchivo();
        });
        delArchivo();

    };

    //construye  elementos de la lista
    var construyeElementosLista = function () {
        var tipoArchivo = $("#tipoArchivo").val();
        var colTipoArchivo = JSON.parse(tipoArchivo);
        var opcion ="";

        $.each(colTipoArchivo, function(i, item) {
            opcion += "<option value='"+i+"' >"+item+"</option>";
        });

        return opcion;
    };

    //validador de elementos agregados para archivo
    const archivoValidador = {
        validators: {
            notEmpty: {
                message: 'Por favor introduce un valor',
            },
            file: {
                extension: 'jpeg,jpg,png,pdf,docx,xls,gif,ppt,bmp',
                type: 'image/jpeg,image/png,application/pdf,application/msword,application/vnd.ms-excel,image/gif,application/vnd.ms-powerpoint,image/x-ms-bmp',
                message: 'Por favor ingrese un archivo válido, solo se permite imágenes, archivos de office y PDF',
            },
        },
    };

    //validador de elementos agregados para archivo
    const tipoArchivoValidador = {
        validators: {
            notEmpty: {
                message: 'Por favor introduce un valor',
            },
        },
    };

    //agrega el elemento archivo y lista desplegable
    var addArchivo = function () {

        if ($("#custodio_id").val() === "271") {
            return;
        }
        
        contadorDocumentos++;
        var html = '';
        html += ([    "",
            "<tr id='trDocumento"+contadorDocumentos+"'>",

            "    <td>" +
            "       <div class='programacion-extra-select-wrap'>" +
            "          <select class='programacion-acompanante-select' name='id_documento["+contadorDocumentos+"]' id='id_documento"+contadorDocumentos+"' required>",
            "              <option value=''>Selecciona un opción</option>",
            lista,
            "          </select>",
            "       </div>" +
            "    </td>",
            "    <td>",
            "       <a href='#' class='btn btn-sm btn-clean btn-hover-icon-success btn-icon hrefEliminar' data-id='"+contadorDocumentos+"' data-toggle='tooltip' data-theme='dark' title='Eliminar'>",
            "           <i class='flaticon-delete'></i>",
            "       </a>",
            "    </td>",
            "</tr>",

            ""].join(""));
        $("#tblDocumentos tbody").append(html); //agrega el html creado

        $("#id_documento" + contadorDocumentos).select2({

            width: "100%",
            placeholder: "Selecciona un acompañante...",
            allowClear: false,
            dropdownCssClass: "programacion-acompanante-dropdown",
            language: { noResults: function() { return "No se encontraron custodios";},  
                        searching: function() {return "Buscando...";}

            }

        });
        //agrega validación del elemento creado
        validador.addField('id_documento[' + contadorDocumentos + ']', tipoArchivoValidador);
        KTApp.initTooltips(); //inicia tooltip del elemento creado
        KTApp.initFileInput(); //inicia el elemento archivo del elemento creado
    };

    //elimina un elemento
    var delArchivo = function () {
        jQuery(document).on("click", ".hrefEliminar" , function(e) {
            e.preventDefault();
            var idDocumento = $(this).attr("data-id"); //indice del elemento
            KTApp.hideTooltips(); //oculta tooltip
            validador.removeField('id_documento[' + idDocumento + ']');
            $('#trDocumento'+idDocumento).remove();//elimina el elemento
        });
    };

    const validarInput = {
        validators: {
            notEmpty: {
                message: 'Por favor introduce un valor',
            },
        },
    };


    $(document).on('change', 'select[id^="cliente_id"]', function () {
        var id = $(this).attr('id');
        var idGrupo = $(this).val();
        if (idGrupo === "0" || idGrupo === "" || idGrupo === null) {
            return;
        }
        var idDocumento = id.replace('cliente_id', '');
        var url = $('#url_tarifario').val();

        if (!url) {
            return;
        }
        var data = {
            id: idGrupo,
            _token: $("[name='_token']").val()
        };
        $.ajax({
            url: url,
            type: 'POST',
            data: data,
            success: function (response) {
                var html = '';
                html += (`
                    <option value=''>Selecciona un opción</option>
                    `);

                var colSubgrupo = JSON.parse(response.success);

                $.each(colSubgrupo, function (i, item) {
                    html += (`
                        <option value='${i}'>${item}</option>
                        `);
                });
                console.log(html);
                $('#id_tarifa').html(html);

                // validador.addField('id_municipio[' + idDocumento + ']', validarInput);
            },
            error: function (error) {
                console.log(error);
            }
        });
    });



    var eventosEspeciales = function () {
        $('#elemento1').val();
    };


   // NUEVO CLIENTE
    var initNuevoCliente = function() {

        var $cliente = $("#cliente_id");
        var $contenedor = $("#contenedor_nuevo_cliente");
        var $nuevoCliente = $("#nuevo_cliente_razon_social");

        function actualizarNuevoCliente() {

            var clienteId = $cliente.val();

            if (clienteId === "0") {

                $contenedor.stop(true, true).slideDown(180);
                $nuevoCliente.attr("required", true);

            } else {

                $contenedor.stop(true, true).slideUp(180);
                $nuevoCliente.removeAttr("required").val("");
            }
        }

        $cliente.on("change", function() {
            actualizarNuevoCliente();
        });

        actualizarNuevoCliente();
    };


    /* ======================================================
       CREACIÓN MÚLTIPLE DE SERVICIOS
       ====================================================== */

    var initCreacionMultiple = function() {

        var $si = $("#copiar_servicio_si");
        var $no = $("#copiar_servicio_no");
        var $cantidad = $("#cantidad_servicios");
        var $contenedor = $("#programacion_multiple_cantidad");
        var $aviso = $("#programacion_multiple_aviso");

        var $folio = $("#folio_interno");
        var $custodio = $("#custodio_id");
        var $acompanantesSi = $("#op_c_uno");
        var $acompanantesNo = $("#op_c_dos");

        var folioAnterior = "";
        var custodioAnterior = "";
        var acompanantesAnterior = "1";

        function actualizarModo() {

            var multiple = $si.is(":checked");

            if (multiple) {

                folioAnterior = $folio.val();
                custodioAnterior = $custodio.val();
                acompanantesAnterior =
                    $('input[name="op_custodios"]:checked').val() || "1";

                $contenedor.prop("hidden", false);
                $aviso.prop("hidden", false);

                $cantidad.prop("disabled", false)
                         .prop("required", true)
                         .val(2);

                $folio.val("")
                      .prop("readonly", true);

                $custodio.val("153").trigger("change");
                $custodio.prop("disabled", true);

                $acompanantesNo.prop("checked", true);
                $acompanantesSi.prop("disabled", true);

                $("#div_custodios").hide();
                $("#tbodyDocumentos .hrefEliminar").trigger("click");
                $("#tbodyDocumentos").empty();

                $("#contenedor_custodio_emergente").hide();
                $("#custodio_emergente")
                    .val("")
                    .prop("required", false);

            } else {

                $contenedor.prop("hidden", true);
                $aviso.prop("hidden", true);

                $cantidad.prop("disabled", true)
                         .prop("required", false)
                         .val(2);

                $folio.prop("readonly", false)
                      .val(folioAnterior);

                $custodio.prop("disabled", false)
                        .val(custodioAnterior)
                        .trigger("change");

                if (acompanantesAnterior === "0" &&
                    custodioAnterior !== "153" &&
                    custodioAnterior !== "271") {

                    $acompanantesSi.prop("checked", true);
                    $("#div_custodios").show();

                } else {

                    $acompanantesNo.prop("checked", true);
                    $("#div_custodios").hide();
                }
            }
        }

        $si.on("change", actualizarModo);
        $no.on("change", actualizarModo);

        // Impedir cambios de custodio desde otras funciones
        $("#programacion_id").on("change", function() {
            if ($si.is(":checked")) {
                $custodio.val("153").trigger("change");
            }
        });


    };


    // ======================================================
    // PRESELECCIONAR SIN CUSTODIO AL ELEGIR ESTATUS PENDIENTE
    // ======================================================

    var initCustodioPorEstatus = function() {

        var ID_ESTATUS_PENDIENTE = "11";
        var ID_SIN_CUSTODIO = "153";

        $("#programacion_id").on("change", function() {

            var estatusId = $(this).val();

            if (estatusId === ID_ESTATUS_PENDIENTE) {

                $("#custodio_id")
                    .val(ID_SIN_CUSTODIO)
                    .trigger("change");
            }

        });

    };

   // SIN CUSTODIO

    var initSinCustodio = function() {

        var ID_SIN_CUSTODIO = "153";
        var ID_CUSTODIO_EMERGENTE = "154";
        var ID_CUSTODIA_VIRTUAL = "271";

        var $custodio = $("#custodio_id");
        var $radioSi = $("#op_c_uno");
        var $radioNo = $("#op_c_dos");
        var $contenedorAcompanantes = $("#div_custodios");

        var $contenedorEmergente = $("#contenedor_custodio_emergente");
        var $custodioEmergente = $("#custodio_emergente");

        function actualizarEstadoCustodio() {

            var custodioId = $custodio.val();

            var esVirtual = custodioId === ID_CUSTODIA_VIRTUAL;

            var $armadoSi = $('#submit_programacion input[name="armado_servicio"][value="1"]');
            var $armadoNo = $('#submit_programacion input[name="armado_servicio"][value="2"]');

            $armadoSi.prop("disabled", esVirtual);

            if (esVirtual) {

                $armadoNo.prop("checked", true).trigger("change");

                if (validador) {
                    validador.revalidateField("armado_servicio");
                }
            }
            // ============================================
            // SIN CUSTODIO
            // ============================================
            if (custodioId === ID_SIN_CUSTODIO || esVirtual) {

                $radioNo.prop("checked", true);
                $radioSi.prop("disabled", true);

                $contenedorAcompanantes
                    .stop(true, true)
                    .slideUp(180);

                $("#tbodyDocumentos .hrefEliminar").trigger("click");
                $("#tbodyDocumentos").empty();

                // Ocultar y limpiar custodio emergente
                $contenedorEmergente
                    .stop(true, true)
                    .slideUp(180);

                $custodioEmergente
                    .removeAttr("required")
                    .val("");

                return;
            }

            // ============================================
            // CUSTODIO EMERGENTE
            // ============================================
            if (custodioId === ID_CUSTODIO_EMERGENTE) {

                $radioSi.prop("disabled", false);

                $contenedorEmergente
                    .stop(true, true)
                    .slideDown(180);

                $custodioEmergente.attr("required", true);

                return;
            }

            // ============================================
            // CUSTODIO NORMAL
            // ============================================
            $radioSi.prop("disabled", false);

            $contenedorEmergente
                .stop(true, true)
                .slideUp(180);

            $custodioEmergente
                .removeAttr("required")
                .val("");
        }

        $custodio.on("change", function() {
            actualizarEstadoCustodio();
        });

        actualizarEstadoCustodio();
    };

    return {

        //main function to initiate the module
        init: function() {
            initEvents();
            eventosEspeciales();
            initNuevoCliente();
            initSinCustodio();
            initCustodioPorEstatus();
            initCreacionMultiple();
            validacion();
        },

    };

}();

jQuery(document).ready(function() {
    Modulo.init();
});

$("#op_c_dos").click(function () {
    $("#div_custodios").hide();
});


$("#op_c_uno").click(function () {

    if (["153", "271"].includes($("#custodio_id").val())) {

        $("#op_c_dos").prop("checked", true);
        $("#div_custodios").hide();

        toastr.warning("El custodio seleccionado no permite acompañantes.");

        return false;
    }

    $("#div_custodios").show();

});

