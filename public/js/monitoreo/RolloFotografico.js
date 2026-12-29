"use strict";

(function () {

    function init() {

        var panel = document.getElementById("rollo-fotografico");

        if (!panel) return;

        var boton = panel.querySelector("[data-rollo-add]");
        var form = panel.querySelector("#rollo-form-nuevo");
        var lista = panel.querySelector("#rollo-nuevas");
        var plantilla = panel.querySelector("#rollo-template");

        if (!boton || !form || !lista || !plantilla) return;

        var indice = 0;
        var limite = 10;


        /* ==============================================
           SELECTOR Y VISTA PREVIA DE FOTOGRAFÍAS
           ============================================== */

        function prepararArchivo(card) {

            var input = card.querySelector("[data-rollo-file]");
            var zona = card.querySelector(".rollo-drop");
            var imagen = card.querySelector("[data-rollo-preview]");
            var mensaje = card.querySelector("[data-rollo-error]");
            var texto = card.querySelector("[data-rollo-text]");
            var limpiar = card.querySelector("[data-rollo-reset]");

            var url = null;

            function reiniciar() {

                input.value = "";
                input.setCustomValidity("");

                if (url) {
                    URL.revokeObjectURL(url);
                }

                url = null;

                imagen.removeAttribute("src");
                imagen.hidden = true;
                texto.hidden = false;
                mensaje.textContent = "";
            }

            function procesar(archivos, arrastrada) {

                if (!archivos.length) {

                    if (!arrastrada) {
                        reiniciar();
                    }

                    return;
                }

                var archivo = archivos[0];

                var tipos = [
                    "image/jpeg",
                    "image/png",
                    "image/webp"
                ];

                if (
                    archivos.length !== 1 ||
                    tipos.indexOf(archivo.type) === -1 ||
                    archivo.size > 5 * 1024 * 1024
                ) {

                    if (!arrastrada) {
                        reiniciar();
                    }

                    mensaje.textContent =
                        "Selecciona una imagen JPG, PNG o WEBP de máximo 5 MB.";

                    input.setCustomValidity(mensaje.textContent);

                    return;
                }

                if (arrastrada) {

                    try {

                        input.files = archivos;

                    } catch (e) {

                        mensaje.textContent =
                            "Usa el selector de archivos.";

                        return;
                    }
                }

                if (url) {
                    URL.revokeObjectURL(url);
                }

                url = URL.createObjectURL(archivo);

                imagen.src = url;
                imagen.hidden = false;
                texto.hidden = true;

                input.setCustomValidity("");
                mensaje.textContent = "";
            }

            input.addEventListener("change", function () {

                procesar(input.files, false);

            });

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

                procesar(e.dataTransfer.files, true);

            });

            if (limpiar) {

                limpiar.addEventListener("click", reiniciar);
            }

            return reiniciar;
        }


        /* ==============================================
           AGREGAR FOTOGRAFÍAS DINÁMICAMENTE
           ============================================== */

        function actualizarEstado() {

            var cantidad = lista.children.length;

            form.hidden = cantidad === 0;
            boton.disabled = cantidad >= limite;
        }

        function agregarFoto(pie) {

            if (lista.children.length >= limite) return;

            var card = plantilla.content
                .firstElementChild.cloneNode(true);

            var input = card.querySelector("[data-rollo-file]");
            var caption = card.querySelector("[data-rollo-caption]");

            input.name = "fotos[" + indice + "][fotografia]";

            caption.name = "fotos[" + indice + "][nombre_foto]";

            caption.value =
                typeof pie === "string" ? pie : "";

            indice++;

            lista.appendChild(card);

            var limpiar = prepararArchivo(card);

            card.querySelector("[data-rollo-remove]")
                .addEventListener("click", function () {

                    limpiar();

                    card.remove();

                    actualizarEstado();

                });

            actualizarEstado();
        }

        boton.addEventListener("click", function () {

            agregarFoto("");

        });


        /* ==============================================
           EDITAR Y ELIMINAR FOTOGRAFÍAS EXISTENTES
           ============================================== */

        panel.querySelectorAll("[data-rollo-editar]")
            .forEach(function (card) {

                prepararArchivo(card);

            });

        function confirmarAccionRollo(f, opciones) {

            Swal.fire({
                title: opciones.titulo,
                text: opciones.mensaje,
                icon: "warning",
                width: 420,
                background: "#111a24",

                showCancelButton: true,

                confirmButtonText: opciones.confirmar,
                cancelButtonText: "Cancelar",

                confirmButtonColor: opciones.color,
                cancelButtonColor: "#263547",

                reverseButtons: true,
                focusCancel: true,

                customClass: {
                    popup: "rollo-alerta"
                }

            }).then(function (result) {

                if (result.isConfirmed || result.value === true) {

                    HTMLFormElement.prototype.submit.call(f);
                }
            });
        }


        // CONFIRMAR ELIMINACIÓN

        panel.querySelectorAll("[data-rollo-delete]")
            .forEach(function (f) {

                f.addEventListener("submit", function (e) {

                    e.preventDefault();

                    var mensaje =
                        "Esta fotografía se eliminará definitivamente.";

                    if (lista.children.length) {

                        mensaje +=
                            " Las fotos nuevas sin guardar se perderán.";
                    }

                    confirmarAccionRollo(f, {

                        titulo: "¿Eliminar fotografía?",
                        mensaje: mensaje,
                        confirmar: "Sí, eliminar",
                        color: "#d95360"

                    });

                });

            });


        // CONFIRMAR EDICIÓN SI EXISTEN FOTOS PENDIENTES

        panel.querySelectorAll("[data-rollo-editar]")
            .forEach(function (f) {

                f.addEventListener("submit", function (e) {

                    if (!lista.children.length) return;

                    e.preventDefault();

                    confirmarAccionRollo(f, {

                        titulo: "Fotografías pendientes",
                        mensaje: "Las fotografías nuevas sin guardar se perderán si continúas.",
                        confirmar: "Sí, continuar",
                        color: "#b7791f"

                    });

                });

            });


        /* ==============================================
           RECUPERAR PIES DE FOTO SI HUBO UN ERROR
           ============================================== */

        var borradores = panel.querySelector("#rollo-borradores");

        if (borradores) {

            JSON.parse(borradores.textContent || "[]")
                .forEach(function (foto) {

                    agregarFoto(foto && foto.nombre_foto);

                });
        }

        actualizarEstado();

        if (panel.querySelector(".rollo-errors")) {

            panel.scrollIntoView({
                behavior: "smooth",
                block: "start"
            });
        }
    }

    if (document.readyState === "loading") {

        document.addEventListener("DOMContentLoaded", init);

    } else {

        init();
    }

})();