"use strict";

/* ==========================================================================
   SISTRACK - MONITOREO
   ========================================================================== */

(function ($) {

    function normalizarTexto(texto) {
        return String(texto || "")
            .toLowerCase()
            .normalize("NFD")
            .replace(/[\u0300-\u036f]/g, "")
            .trim();
    }

    function getCsrfToken() {
        return $('meta[name="csrf-token"]').attr('content') ||
            $("[name='_token']").first().val() ||
            "";
    }

    var MonitoreoListado = {
        filas: [],
        filtradas: [],
        paginaActual: 1,
        registrosPorPagina: 50,

        init: function () {
            this.tabla = document.getElementById("kdatatable_usuarios2");

            if (!this.tabla) {
                return;
            }

            this.tbody = this.tabla.querySelector("tbody");
            this.filtroServicio = document.getElementById("monitoreo_filtro_servicio");
            this.filtroEstatus = document.getElementById("monitoreo_filtro_estatus");
            this.buscador = document.getElementById("monitoreo_buscar");
            this.btnLimpiar = document.getElementById("monitoreo_limpiar_filtros");
            this.btnActualizar = document.getElementById("monitoreo_actualizar");
            this.btnExportar = document.getElementById("monitoreo_exportar");
            this.btnImprimir = document.getElementById("monitoreo_imprimir");
            this.info = document.getElementById("monitoreo_info");
            this.paginador = document.getElementById("monitoreo_paginador");
            this.totalBadge = document.getElementById("monitoreo_total");
            this.empty = document.getElementById("monitoreo_sin_resultados");
            this.selectorRegistros = document.getElementById("monitoreo_length");

            this.filas = Array.prototype.slice.call(
                this.tbody.querySelectorAll("[data-monitoreo-row]")
            );

            this.actualizarBusquedaTodas();
            this.filtradas = this.filas.slice();

            this.eventos();
            this.render();
        },

        eventos: function () {
            var self = this;

            if (this.filtroServicio) {
                this.filtroServicio.addEventListener("change", function () {
                    self.filtrar();
                });
            }

            if (this.filtroEstatus) {
                this.filtroEstatus.addEventListener("change", function () {
                    self.filtrar();
                });
            }

            if (this.buscador) {
                this.buscador.addEventListener("input", function () {
                    self.filtrar();
                });
            }

            if (this.selectorRegistros) {

                this.selectorRegistros.addEventListener("change", function () {

                    var valor = this.value;
                    self.registrosPorPagina = valor === "all" ? "all" : parseInt(valor, 10);
                    self.paginaActual = 1;
                    self.render();

                });

            }

            if (this.btnLimpiar) {
                this.btnLimpiar.addEventListener("click", function () {
                    if (self.filtroServicio) {
                        self.filtroServicio.value = "";
                    }

                    if (self.filtroEstatus) {
                        self.filtroEstatus.value = "";
                    }

                    if (self.buscador) {
                        self.buscador.value = "";
                    }

                    self.paginaActual = 1;
                    self.filtrar();
                });
            }

            if (this.btnActualizar) {
                this.btnActualizar.addEventListener("click", function () {
                    window.location.reload();
                });
            }

            if (this.btnExportar) {
                this.btnExportar.addEventListener("click", function () {
                    self.exportarCSV();
                });
            }

            if (this.btnImprimir) {
                this.btnImprimir.addEventListener("click", function () {
                    window.print();
                });
            }
        },

        actualizarBusquedaTodas: function () {
            var self = this;

            this.filas.forEach(function (fila) {
                self.actualizarBusquedaFila(fila);
            });
        },

        actualizarBusquedaFila: function (fila) {
            var datos = [];

            Array.prototype.forEach.call(fila.cells, function (celda) {

                if (celda.querySelector(".monitoreo-row-actions")) {
                    return;
                }

                var select = celda.querySelector("select");

                if (select && select.selectedIndex >= 0) {
                    datos.push(
                        select.options[select.selectedIndex].text.trim()
                    );

                    return;
                }

                datos.push(
                    (celda.innerText || "")
                        .replace(/\s+/g, " ")
                        .trim()
                );
            });

            fila.dataset.searchText = normalizarTexto(
                datos.join(" ")
            );
        },

        filtrar: function () {
            var servicio = this.filtroServicio ? this.filtroServicio.value : "";
            var estatus = this.filtroEstatus ? this.filtroEstatus.value : "";
            var termino = normalizarTexto(this.buscador ? this.buscador.value : "");

            this.filtradas = this.filas.filter(function (fila) {
                var coincideServicio =
                    !servicio ||
                    fila.dataset.folio === servicio;

                var coincideEstatus =
                    !estatus ||
                    String(fila.dataset.statusId) === String(estatus);

                var coincideTexto =
                    !termino ||
                    (fila.dataset.searchText || "").indexOf(termino) !== -1;

                return coincideServicio && coincideEstatus && coincideTexto;
            });

            this.paginaActual = 1;
            this.render();
        },

        render: function () {
            var self = this;

            this.filas.forEach(function (fila) {
                fila.style.display = "none";
            });

            var total = this.filtradas.length;
            var totalPaginas = this.registrosPorPagina === "all" ? 1 : Math.max( 1, Math.ceil(total / this.registrosPorPagina));

            if (this.paginaActual > totalPaginas) {
                this.paginaActual = totalPaginas;
            }

            var inicio = this.registrosPorPagina === "all" ? 0 : (this.paginaActual - 1) * this.registrosPorPagina;
            var fin = this.registrosPorPagina === "all" ? total : inicio + this.registrosPorPagina;

            var pagina = this.filtradas.slice(inicio, fin);

            pagina.forEach(function (fila) {
                fila.style.display = "";
            });

            if (this.empty) {
                this.empty.classList.toggle(
                    "is-visible",
                    total === 0
                );
            }

            if (this.totalBadge) {
                this.totalBadge.textContent = total;
            }

            this.renderInfo(total, inicio, pagina.length);
            this.renderPaginador(totalPaginas, total);
        },

        renderInfo: function (total, inicio, cantidad) {
            if (!this.info) {
                return;
            }

            if (total === 0) {
                this.info.textContent = "0 servicios encontrados";
                return;
            }

            this.info.textContent =
                "Mostrando " +
                (inicio + 1) +
                " - " +
                (inicio + cantidad) +
                " de " +
                total +
                " servicios";
        },

        renderPaginador: function (totalPaginas, total) {
            var self = this;

            if (!this.paginador) {
                return;
            }

            this.paginador.innerHTML = "";

            if ( this.registrosPorPagina === "all" || total <= this.registrosPorPagina) {
                return;
            }

            this.paginador.appendChild(
                this.crearBotonPagina(
                    "‹",
                    this.paginaActual - 1,
                    this.paginaActual === 1,
                    false
                )
            );

            this.obtenerPaginas(totalPaginas).forEach(function (pagina) {
                self.paginador.appendChild(
                    self.crearBotonPagina(
                        pagina,
                        pagina,
                        false,
                        pagina === self.paginaActual
                    )
                );
            });

            this.paginador.appendChild(
                this.crearBotonPagina(
                    "›",
                    this.paginaActual + 1,
                    this.paginaActual === totalPaginas,
                    false
                )
            );
        },

        obtenerPaginas: function (totalPaginas) {
            var maximo = 5;
            var inicio = Math.max(1, this.paginaActual - 2);
            var fin = Math.min(totalPaginas, inicio + maximo - 1);

            if ((fin - inicio + 1) < maximo) {
                inicio = Math.max(
                    1,
                    fin - maximo + 1
                );
            }

            var paginas = [];

            for (var i = inicio; i <= fin; i++) {
                paginas.push(i);
            }

            return paginas;
        },

        crearBotonPagina: function (texto, pagina, disabled, active) {
            var self = this;
            var boton = document.createElement("button");

            boton.type = "button";
            boton.className = "monitoreo-page-button";
            boton.textContent = texto;
            boton.disabled = disabled;

            if (active) {
                boton.classList.add("active");
            }

            boton.addEventListener("click", function () {
                if (disabled) {
                    return;
                }

                self.paginaActual = pagina;
                self.render();

                var panel = document.querySelector(".monitoreo-services-panel");

                if (panel) {
                    var top =
                        panel.getBoundingClientRect().top +
                        window.pageYOffset -
                        80;

                    window.scrollTo({
                        top: top,
                        behavior: "smooth"
                    });
                }
            });

            return boton;
        },

                
        exportarCSV: function () {

            if (!this.filtradas.length) {
                Swal.fire(
                    "Sin información",
                    "No hay servicios para exportar con los filtros actuales.",
                    "info"
                );
                return;
            }

            var tabla = this.tabla;

            if (!tabla) {
                return;
            }

            var encabezados = [];

            // Exportar todas las columnas, excepto Acciones.
            var columnas = [];

            Array.prototype.forEach.call(
                tabla.querySelectorAll("thead th"),
                function (th, index) {

                    var titulo = (th.innerText || "")
                        .replace(/\s+/g, " ")
                        .trim();

                    if (titulo.toLowerCase() === "acciones") {
                        return;
                    }

                    columnas.push(index);
                    encabezados.push(titulo);
                }
            );

            var filas = [encabezados];

            this.filtradas.forEach(function (fila) {

                var datos = [];

                columnas.forEach(function (index) {

                    var celda = fila.cells[index];

                    if (!celda) {
                        datos.push("");
                        return;
                    }

                    // Fechas operativas: obtener el valor del input.
                    var fechaInput = celda.querySelector(
                        'input[type="datetime-local"]'
                    );

                    if (fechaInput) {

                        var fecha = fechaInput.value;

                        if (fecha) {
                            var partes = fecha.split("T");
                            var fechaPartes = partes[0].split("-");

                            datos.push(
                                fechaPartes[2] + "/" +
                                fechaPartes[1] + "/" +
                                fechaPartes[0] + " " +
                                (partes[1] || "")
                            );
                        } else {
                            datos.push("");
                        }

                        return;
                    }

                    // Selectores de estatus y puntualidad.
                    var select = celda.querySelector("select");

                    if (select && select.selectedIndex >= 0) {

                        datos.push(
                            select.options[
                                select.selectedIndex
                            ].text.trim()
                        );

                        return;
                    }

                    // Resto de columnas.
                    datos.push(
                        (celda.innerText || "")
                            .replace(/\s+/g, " ")
                            .trim()
                    );
                });

                filas.push(datos);
            });

            var csv = filas
                .map(function (fila) {
                    return fila
                        .map(function (valor) {
                            return '"' +
                                String(valor)
                                    .replace(/"/g, '""') +
                                '"';
                        })
                        .join(",");
                })
                .join("\r\n");

            var blob = new Blob(
                ["\uFEFF" + csv],
                {
                    type: "text/csv;charset=utf-8;"
                }
            );

            var url = URL.createObjectURL(blob);
            var link = document.createElement("a");

            link.href = url;
            link.download = "servicios_monitoreo.csv";

            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);

            URL.revokeObjectURL(url);
        },
    };

    /* ======================================================================
       ACTUALIZACIÓN AJAX DE ESTATUS DESDE LISTADO
       ====================================================================== */

    // $(document).on(
    //     "change",
    //     'select[data-role="estatus-programacion"]',
    //     function () {

    //         var $select = $(this);
    //         var programacion = $select.data("programacion");
    //         var estatusAnterior = $select.data("estatus-anterior");
    //         var estatusNuevo = $select.val();
    //         var url = $("#url_estatus").val();

    //         if (!url) {
    //             Swal.fire(
    //                 "Error",
    //                 "No se encontró la ruta para actualizar el estatus.",
    //                 "error"
    //             );

    //             return;
    //         }

    //         $select.prop("disabled", true);
    //         $select.addClass("is-updating");

    //         $.ajax({
    //             url: url,
    //             type: "POST",

    //             headers: {
    //                 "X-CSRF-TOKEN": getCsrfToken()
    //             },

    //             data: {
    //                 id: estatusNuevo,
    //                 id_programacio: programacion,
    //                 _token: getCsrfToken()
    //             },

    //             success: function () {
    //                 var fila = $select.closest("[data-monitoreo-row]")[0];

    //                 if (fila) {
    //                     fila.dataset.statusId = estatusNuevo;
    //                     MonitoreoListado.actualizarBusquedaFila(fila);
    //                 }

    //                 $select.data("estatus-anterior", estatusNuevo);

    //                 Swal.fire({
    //                     title: "Actualizado",
    //                     text: "El estatus se actualizó correctamente.",
    //                     icon: "success",
    //                     timer: 1500,
    //                     showConfirmButton: false
    //                 });
    //             },

    //             error: function (xhr) {
    //                 if (estatusAnterior) {
    //                     $select.val(estatusAnterior);
    //                 }

    //                 console.error(xhr);

    //                 Swal.fire(
    //                     "No fue posible actualizar",
    //                     "Ocurrió un error al cambiar el estatus.",
    //                     "error"
    //                 );
    //             },

    //             complete: function () {
    //                 $select
    //                     .prop("disabled", false)
    //                     .removeClass("is-updating");
    //             }
    //         });
    //     }
    // );

    // $(document).on(
    //     "focus",
    //     'select[data-role="estatus-programacion"]',
    //     function () {
    //         $(this).data(
    //             "estatus-anterior",
    //             $(this).val()
    //         );
    //     }
    // );


    /* ======================================================================
   ACTUALIZACIÓN AJAX DE ESTATUS DESDE LISTADO
   ====================================================================== */

    function actualizarSemaforoEstatus($select) {

        var estatus = parseInt($select.val(), 10);

        var $dot = $select
            .closest(".monitoreo-status-wrapper")
            .find('[data-role="estatus-semaforo"]');

        var coloresEstatus = {
            1: "amarillo", // Programado
            2: "rojo",     // En Cliente
            3: "verde",    // En ruta
            4: "gris",     // Pernocta
            6: "rosa",     // Posicionamiento en falso
            7: "azul",     // Finalizado
            10: "rosa"     // Cancelado
        };

        // Los demás estatus serán naranja.
        var color = coloresEstatus[estatus] || "naranja";

        // Eliminar únicamente las clases de colores anteriores.
        $dot.removeClass(
            "monitoreo-status-dot--amarillo " +
            "monitoreo-status-dot--rojo " +
            "monitoreo-status-dot--verde " +
            "monitoreo-status-dot--gris " +
            "monitoreo-status-dot--rosa " +
            "monitoreo-status-dot--azul " +
            "monitoreo-status-dot--naranja"
        );

        // Aplicar el color correspondiente.
        $dot.addClass("monitoreo-status-dot--" + color);
    }



    $(document).on(
        "focus",
        'select[data-role="estatus-programacion"]',
        function () {

            $(this).data(
                "estatus-anterior",
                $(this).val()
            );
        }
    );


    $(document).on(
        "change",
        'select[data-role="estatus-programacion"]',
        function () {

            var $select = $(this);

            var programacion = $select.data("programacion");
            var estatusAnterior = String(
                $select.data("estatus-anterior") || ""
            );

            var estatusNuevo = String($select.val());

            var textoNuevo = $select
                .find("option:selected")
                .text()
                .trim();

            var url = $("#url_estatus").val();


            if (estatusAnterior === estatusNuevo) {
                return;
            }


            Swal.fire({
                title: "¿Cambiar estatus?",
                text: "El servicio cambiará a \"" + textoNuevo + "\".",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Sí, actualizar",
                cancelButtonText: "Cancelar",
                reverseButtons: true

            }).then(function (result) {

                if (!result.value) {

                    $select.val(estatusAnterior);

                    actualizarSemaforoEstatus($select);

                    return;
                }


                $select
                    .prop("disabled", true)
                    .addClass("is-updating");


                $.ajax({

                    url: url,

                    type: "POST",

                    headers: {
                        "X-CSRF-TOKEN": getCsrfToken()
                    },

                    data: {
                        id: estatusNuevo,
                        id_programacio: programacion,
                        _token: getCsrfToken()
                    },


                    success: function () {

                        var fila = $select
                            .closest("[data-monitoreo-row]")[0];

                        if ([6, 7, 10].includes(parseInt(estatusNuevo, 10))) {

                            if (fila) {

                                MonitoreoListado.filas =
                                    MonitoreoListado.filas.filter(
                                        function (item) {
                                            return item !== fila;
                                        }
                                    );

                                MonitoreoListado.filtradas =
                                    MonitoreoListado.filtradas.filter(
                                        function (item) {
                                            return item !== fila;
                                        }
                                    );

                                fila.remove();

                                MonitoreoListado.render();
                            }

                        } else {

                            if (fila) {

                                fila.dataset.statusId =estatusNuevo;
                                MonitoreoListado.actualizarBusquedaFila(fila);
                            }

                            actualizarSemaforoEstatus($select);
                            $select.data("estatus-anterior",estatusNuevo);
                        }


                        Swal.fire({
                            title: "Actualizado",
                            text: [6, 7, 10].includes(parseInt(estatusNuevo, 10))
                            ? "El servicio fue enviado a Servicios Finalizados."
                            : "El estatus se actualizó correctamente.",
                            icon: "success",
                            timer: 1600,
                            showConfirmButton: false
                        });
                    },


                    error: function (xhr) {

                        $select.val(estatusAnterior);
                        actualizarSemaforoEstatus($select);
                        console.error(xhr);
                        Swal.fire("No fue posible actualizar","Ocurrió un error al cambiar el estatus.","error");
                    },


                    complete: function () {

                        $select
                            .prop("disabled", false)
                            .removeClass("is-updating");
                    }

                });

            });

        }
    );

    // Validaciones por cada servicio del listado
    $("[data-monitoreo-row]").each(function () {

        var fila = this;
        var celdaFecha = fila.querySelector(
            "[data-fecha-servicio]"
        );

        if (!celdaFecha) return;

        var fechaServicio = document.createElement("input");
        fechaServicio.value =
            celdaFecha.dataset.fechaServicio || "";

        window.SistrackFechas.configurar(
            fila,
            fechaServicio
        );

    });

    // ======================================================================
    // ACTUALIZACIÓN DE FECHAS OPERATIVAS
    // ======================================================================

    $(document).on(
        "focus",
        '[data-role="fecha-operativa"]',
        function () {
            $(this).data("valor-anterior",$(this).val());
        }
    );

    $(document).on(
        "change",
        '[data-role="fecha-operativa"]',
        function () {

            var $input = $(this);

            var programacion = $input.data("programacion");
            var campo = $input.data("campo");
            var valor = $input.val();
            var valorAnterior = $input.data("valor-anterior") || "";
            var url = $("#url_fecha_estadia").val();

            if (String(valor) === String(valorAnterior)) {
                return;
            }

            $input.prop("disabled", true);

            $.ajax({

                url: url,
                type: "POST",
                headers: {
                    "X-CSRF-TOKEN": getCsrfToken()
                },

                data: {
                    id_programacion: programacion,
                    campo: campo,
                    valor: valor,
                    _token: getCsrfToken()
                },

                success: function (response) {

                    if (!response || response.success !== true) {

                        $input.val(valorAnterior);

                        Swal.fire({
                            title: "No fue posible actualizar",
                            text: response && response.message
                                ? response.message
                                : "El servidor no confirmó el guardado.",
                            icon: "warning"
                        });

                        return;
                    }

                    $input.data("valor-anterior", valor);

                    Swal.fire({
                        title: "Fecha actualizada",
                        icon: "success",
                        timer: 1200,
                        showConfirmButton: false
                    });
                },

                error: function (xhr) {

                    $input.val(valorAnterior);

                    var mensaje = "La fecha no pudo ser guardada.";

                    if (xhr.responseJSON) {

                        if (xhr.responseJSON.message) {
                            mensaje = xhr.responseJSON.message;
                        }

                        if (xhr.responseJSON.errors) {
                            var errores = Object.values(
                                xhr.responseJSON.errors
                            ).flat();

                            if (errores.length) {
                                mensaje = errores.join("\n");
                            }
                        }
                    }

                    Swal.fire({
                        title: "Fecha incorrecta",
                        text: mensaje,
                        icon: "warning",
                        confirmButtonText: "Entendido"
                    });

                    console.error("Error al guardar fecha:", xhr);
                },


                complete: function () {
                    $input.prop("disabled",false);
                }

            });

        }
    );

    // ACTUALIZACIÓN DE PUNTUALIDAD


    function actualizarVisualPuntualidad($select) {

        var valor = parseInt($select.val(),10);
        var $wrapper =$select.closest(".monitoreo-puntualidad-wrapper");
        var $dot =$wrapper.find('[data-role="puntualidad-semaforo"]');
        var $fila =$select.closest("[data-monitoreo-row]");
        var $causa =$fila.find('[data-role="puntualidad-causa"]');

        $dot.removeClass("monitoreo-puntualidad-dot--gris " +"monitoreo-puntualidad-dot--verde " +"monitoreo-puntualidad-dot--rojo");

        if (!valor) {

            $dot.addClass("monitoreo-puntualidad-dot--gris");
            $causa.text("-");
            return;
        }

        if (valor === 1) {
            $dot.addClass("monitoreo-puntualidad-dot--verde");
            $causa.text("-");
            return;
        }

        $dot.addClass("monitoreo-puntualidad-dot--rojo");

        var causa =$select.find("option:selected").data("causa");

        $causa.text(causa || "-");
    }


    $(document).on(
        "focus",
        '[data-role="puntualidad"]',
        function () {

            $(this).data(
                "puntualidad-anterior",
                $(this).val()
            );
        }
    );


    $(document).on(
        "change",
        '[data-role="puntualidad"]',
        function () {

            var $select = $(this);
            var programacion = $select.data("programacion");
            var anterior = String($select.data("puntualidad-anterior") || "");
            var nuevo = String($select.val());
            var texto = $select.find("option:selected").text().trim();
            var url = $("#url_itinerario").val();

            Swal.fire({
                title: "¿Actualizar puntualidad?",
                text: nuevo
                    ? "La puntualidad cambiará a \"" + texto + "\"."
                    : "Se quitará el estatus de puntualidad.",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Sí, actualizar",
                cancelButtonText: "Cancelar",
                reverseButtons: true

            }).then(function (result) {

                if (!result.value) {
                    $select.val(anterior);
                    actualizarVisualPuntualidad($select);
                    return;
                }

                $select.prop("disabled",true);

                $.ajax({

                    url: url,
                    type: "POST",
                    headers: {
                        "X-CSRF-TOKEN":
                            getCsrfToken()
                    },

                    data: {
                        id_programacion:programacion,
                        estatus_itinerario:nuevo,
                        _token:getCsrfToken()
                    },

                    success: function () {

                        $select.data("puntualidad-anterior",nuevo);
                        actualizarVisualPuntualidad($select);

                        var fila =$select.closest("[data-monitoreo-row]")[0];

                        if (fila) {
                            MonitoreoListado.actualizarBusquedaFila(fila);
                        }


                        Swal.fire({
                            title:
                                "Puntualidad actualizada",
                            icon: "success",
                            timer: 1200,
                            showConfirmButton: false
                        });
                    },


                    error: function (xhr) {
                        $select.val(anterior);
                        actualizarVisualPuntualidad($select);
                        console.error(xhr);
                        Swal.fire("No fue posible actualizar","La puntualidad no pudo ser guardada.","error");
                    },


                    complete: function () {
                        $select.prop("disabled",false);
                    }

                });

            });

        }
    );

    /* ======================================================================
       MODAL DE INCIDENCIAS
       ====================================================================== */

    $(function () {

        var modal = document.getElementById("model_add_incidencia");
        var input = document.getElementById("foto");

        if (!modal || !input) return;

        var zona = document.getElementById("incidencia_foto_zona");
        var preview = document.getElementById("incidencia_foto_preview");
        var imagen = document.getElementById("incidencia_foto_img");
        var nombre = document.getElementById("incidencia_foto_nombre");
        var error = document.getElementById("incidencia_foto_error");
        var quitar = document.getElementById("incidencia_foto_quitar");

        var urlPreview = null;

        function limpiarFoto() {

            if (urlPreview) {
                URL.revokeObjectURL(urlPreview);
            }

            urlPreview = null;
            input.value = "";
            imagen.removeAttribute("src");
            nombre.textContent = "";
            preview.hidden = true;
            error.textContent = "";
        }

        function procesarFotos(archivos, arrastrada) {

            if (!archivos.length) {

                if (!arrastrada) {
                    limpiarFoto();
                }

                return;
            }

            if (archivos.length !== 1) {
                error.textContent ="Solo puedes adjuntar una fotografía.";
                return;
            }

            var foto = archivos[0];
            var tipos = ["image/jpeg","image/png","image/webp"];

            if (tipos.indexOf(foto.type) === -1 || foto.size > 5 * 1024 * 1024) {

                if (!arrastrada) {
                    limpiarFoto();
                }

                error.textContent ="Archivo no agregado. Usa JPG, PNG o WEBP de máximo 5 MB.";

                return;
            }

            if (arrastrada) {

                try {
                    input.files = archivos;
                } catch (e) {

                    error.textContent = "Selecciona la imagen usando el botón.";
                    return;
                }
            }

            if (urlPreview) {URL.revokeObjectURL(urlPreview);}

            urlPreview = URL.createObjectURL(foto);
            imagen.src = urlPreview;
            nombre.textContent = foto.name;
            preview.hidden = false;
            error.textContent = "";
        }

        // Seleccionar fotografía desde computadora

        zona.addEventListener("click", function () {input.click();});

        input.addEventListener("change", function () {procesarFotos(input.files, false);});

        // Arrastrar fotografía

        zona.addEventListener("dragover", function (e) {
            e.preventDefault();
            zona.classList.add("is-dragover");
        });

        zona.addEventListener("dragleave", function () {
            zona.classList.remove("is-dragover");
        });

        zona.addEventListener("drop", function (e) {
            e.preventDefault();
            zona.classList.remove("is-dragover");
            procesarFotos(e.dataTransfer.files, true);
        });

        // Quitar fotografía

        quitar.addEventListener("click", limpiarFoto);

        // Limpiar fotografía al cerrar el modal

        $(modal).on("hidden.bs.modal", limpiarFoto);

        // Recuperar modal si hubo error de validación

        if (document.getElementById("submit_incidencia").dataset.reabrir === "1") {

            $(modal).modal("show");
        }

    });

    $(document).on(
        "click",
        ".js-add-incidencia",
        function () {
            addincidenciaid(
                $(this).data("programacion")
            );
        }
    );

    window.addincidenciaid = function (id) {
        var input = document.getElementById("id_programacion");

        if (input) {
            input.value = id;
        }
    };

    $("#send_incidencia").on(
        "click",
        function () {
            var input =document.getElementById("incidencia");

            if (!input) {
                return;
            }

            if (!input.value.trim()) {
                Swal.fire(
                    "Para continuar debes agregar la incidencia"
                );

                return;
            }

            Swal.fire({
                position: "top-center",
                icon: "success",
                title: "Espere un momento, la información está siendo procesada",
                showConfirmButton: false
            });

            var form =document.getElementById("submit_incidencia");

            if (form) {
                form.submit();
            }
        }
    );

    /* ======================================================================
       CAMBIO DE ESTATUS DESDE INFO PROESTATUS
       ====================================================================== */

    $("#btnupdatestatus").on(
        "click",
        function () {

            var form =document.getElementById("submit_estatus");
            var estatus =document.getElementById("estatus_id");

            if (!form || !estatus) {
                return;
            }

            if (!estatus.value) {
                Swal.fire("Selecciona un estatus para continuar.");
                return;
            }

            Swal.fire({
                title: "¿Cambiar estatus de programación?",
                text: "El nuevo estatus se guardará para este servicio.",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Sí, actualizar",
                cancelButtonText: "Cancelar",
                reverseButtons: true
            }).then(function (result) {

                if (!result.value) {
                    return;
                }

                Swal.fire({
                    position: "top-center",
                    icon: "success",
                    title: "Espere un momento, la información está siendo procesada",
                    showConfirmButton: false
                });

                form.submit();
            });
        }
    );

    /* ======================================================================
       DATATABLES DE INFO PROESTATUS
       ====================================================================== */

    function iniciarTablaSiExiste(selector) {
        if (!$.fn.DataTable || !$(selector).length) {
            return;
        }

        if ($.fn.dataTable.isDataTable(selector)) {
            return;
        }

        $(selector).DataTable({
            pageLength: 10,
            lengthMenu: [10, 20, 50],
            ordering: true,
            autoWidth: false,
            language: {
                url: $("#datatable_i18n").val()
            },

            dom:
                "<'row'<'col-sm-12 col-md-6'l><'col-sm-12 col-md-6'f>>" +
                "<'table-responsive'tr>" +
                "<'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>"
        });
    }


    /* ==========================================================
       SISTRACK - ACTUALIZACIÓN INTELIGENTE DE MONITOREO
       Consulta cada 30 segundos sin recargar la página.
       ========================================================== */

    function iniciarActualizacionInteligente() {

        var INTERVALO = 10000;
        var ESPERA_ACTIVIDAD = 4000;

        var tabla = document.getElementById("kdatatable_usuarios2");

        if (!tabla || !tabla.tBodies.length) {
            return;
        }

        var consultando = false;
        var ultimaActividad = Date.now();
        var firmaServidor = null;
        var actualizacionPendiente = false;

        // Registrar actividad que puede indicar una edición.
        $(document).on(
            "keydown.monitoreoAuto input.monitoreoAuto " +
            "change.monitoreoAuto pointerdown.monitoreoAuto",
            function () {
                ultimaActividad = Date.now();
            }
        );

        function usuarioOcupado() {

            if (document.hidden) {
                return true;
            }

            // Esperar a que termine de interactuar.
            if (Date.now() - ultimaActividad < ESPERA_ACTIVIDAD) {
                return true;
            }

            // No interrumpir controles enfocados en la tabla.
            var activo = document.activeElement;

            if (
                activo &&
                tabla.contains(activo) &&
                activo.matches("input, select, textarea")
            ) {
                return true;
            }

            // No actualizar durante solicitudes AJAX de guardado.
            if ($.active > 0) {
                return true;
            }

            // No actualizar durante cuadros de confirmación.
            if (
                document.querySelector(".swal2-container") ||
                document.querySelector(".modal.show, .modal.in")
            ) {
                return true;
            }

            // No reemplazar controles que siguen guardando.
            if (
                tabla.querySelector(
                    ".is-updating, " +
                    'select[data-role="estatus-programacion"].is-updating, ' +
                    'input[data-role="fecha-operativa"].is-updating'
                )
            ) {
                return true;
            }

            return false;
        }

        function obtenerFirma(tbody) {

            // Comparar contenido recibido del servidor.
            // No se consideran los estilos de paginación.
            var copia = tbody.cloneNode(true);

            copia.querySelectorAll("[data-monitoreo-row]").forEach(
                function (fila) {
                    fila.removeAttribute("style");
                    fila.removeAttribute("data-search-text");
                }
            );

            return copia.innerHTML.trim();
        }

        // Registrar la firma inicial de la tabla.
        firmaServidor = obtenerFirma(tabla.tBodies[0]);

        function configurarFechasNuevas(tbody) {

            if (
                !window.SistrackFechas ||
                typeof window.SistrackFechas.configurar !== "function"
            ) {
                return;
            }

            tbody.querySelectorAll("[data-monitoreo-row]").forEach(
                function (fila) {

                    var celdaFecha = fila.querySelector(
                        "[data-fecha-servicio]"
                    );

                    if (!celdaFecha) {
                        return;
                    }

                    var fechaServicio = document.createElement("input");

                    fechaServicio.value =
                        celdaFecha.dataset.fechaServicio || "";

                    window.SistrackFechas.configurar(
                        fila,
                        fechaServicio
                    );
                }
            );
        }

        function aplicarActualizacion(nuevoTbody, nuevaFirma) {

            if (usuarioOcupado()) {
                actualizacionPendiente = true;
                return;
            }

            console.log("[MONITOREO] Aplicando cambios en la tabla");

            var tbodyActual = tabla.tBodies[0];

            // Mantener estado de la navegación.
            var paginaAnterior = MonitoreoListado.paginaActual;
            var registrosAnteriores = MonitoreoListado.registrosPorPagina;

            var scrollVertical = window.scrollY;

            var contenedorScroll = document.querySelector(
                ".monitoreo-table-wrapper"
            );

            var scrollHorizontal = contenedorScroll
                ? contenedorScroll.scrollLeft
                : 0;

            // Sustituir exclusivamente las filas.
            tbodyActual.innerHTML = nuevoTbody.innerHTML;

            // Volver a registrar las validaciones de fechas.
            configurarFechasNuevas(tbodyActual);

            // Reconstruir referencias utilizadas por filtros y paginación.
            MonitoreoListado.filas = Array.prototype.slice.call(
                tbodyActual.querySelectorAll("[data-monitoreo-row]")
            );

            MonitoreoListado.actualizarBusquedaTodas();

            MonitoreoListado.registrosPorPagina = registrosAnteriores;
            MonitoreoListado.paginaActual = paginaAnterior;

            // Aplicar nuevamente los filtros actuales.
            var servicio = MonitoreoListado.filtroServicio
                ? MonitoreoListado.filtroServicio.value
                : "";

            var estatus = MonitoreoListado.filtroEstatus
                ? MonitoreoListado.filtroEstatus.value
                : "";

            var termino = normalizarTexto(
                MonitoreoListado.buscador
                    ? MonitoreoListado.buscador.value
                    : ""
            );

            MonitoreoListado.filtradas =
                MonitoreoListado.filas.filter(function (fila) {

                    return (
                        (!servicio || fila.dataset.folio === servicio) &&
                        (!estatus ||
                            String(fila.dataset.statusId) === String(estatus)) &&
                        (!termino ||
                            (fila.dataset.searchText || "")
                                .indexOf(termino) !== -1)
                    );
                });

            MonitoreoListado.render();

            // Restaurar desplazamiento.
            if (contenedorScroll) {
                contenedorScroll.scrollLeft = scrollHorizontal;
            }

            window.scrollTo(0, scrollVertical);

            firmaServidor = nuevaFirma;
            actualizacionPendiente = false;
        }

        function consultarCambios() {

            if (consultando || usuarioOcupado()) {
                return;
            }

            consultando = true;

            console.log(
                "[MONITOREO] Consultando cambios:",
                new Date().toLocaleTimeString()
            );

            // Consultar la misma ruta GET del listado.
            fetch(window.location.pathname, {
                method: "GET",
                credentials: "same-origin",
                cache: "no-store",
                headers: {
                    "X-Requested-With": "XMLHttpRequest"
                }
            })
            .then(function (response) {

                if (!response.ok) {
                    throw new Error(
                        "Error HTTP " + response.status
                    );
                }

                return response.text();
            })
            .then(function (html) {

                var documento = new DOMParser().parseFromString(
                    html,
                    "text/html"
                );

                var tablaNueva = documento.getElementById(
                    "kdatatable_usuarios2"
                );

                if (!tablaNueva || !tablaNueva.tBodies.length) {
                    throw new Error(
                        "No se encontró la tabla de monitoreo."
                    );
                }

                var nuevoTbody = tablaNueva.tBodies[0];
                var nuevaFirma = obtenerFirma(nuevoTbody);

                if (
                    firmaServidor !== null &&
                    firmaServidor === nuevaFirma
                ) {
                    actualizacionPendiente = false;
                    return;
                }

                aplicarActualizacion(nuevoTbody, nuevaFirma);
            })
            .catch(function (error) {

                console.warn(
                    "Monitoreo: no fue posible sincronizar.",
                    error
                );

            })
            .finally(function () {
                consultando = false;
            });
        }

        // Primera sincronización para establecer el estado del servidor.
        // Las consultas siguientes solo sustituyen filas si hay cambios.
        setInterval(consultarCambios, INTERVALO);

        // Cuando el usuario vuelve a la pestaña, consultar si es seguro.
        document.addEventListener("visibilitychange", function () {
            if (!document.hidden) {
                consultarCambios();
            }
        });
    }


    // $(function () {
    //     MonitoreoListado.init();
    //     iniciarTablaSiExiste("#kdatatable_monitoreo_activo");
    //     iniciarTablaSiExiste("#kdatatable_incidenciass");
    //     iniciarTablaSiExiste("#kdatatable_observaciones");
    // });

    $(function () {

        MonitoreoListado.init();

        iniciarTablaSiExiste("#kdatatable_monitoreo_activo");
        iniciarTablaSiExiste("#kdatatable_incidenciass");
        iniciarTablaSiExiste("#kdatatable_observaciones");

        // NUEVO: actualización automática inteligente.
        iniciarActualizacionInteligente();

    });

})(jQuery);