"use strict";

document.addEventListener("DOMContentLoaded", function () {

    const boton = document.getElementById("btnDescargarReporte");
    const estado = document.getElementById("rpPrintStatus");
    const mapa = document.getElementById("map-monitoring");
    const tarjetaMapa = document.getElementById("rpMapCard");
    const estadoMapa = document.getElementById("map-status");
    const fotografias = Array.from(
        document.querySelectorAll(".rp-evidence")
    );

    if (!boton) {
        return;
    }


    // Mostrar aviso cuando una fotografía no está disponible

    function marcarFotoNoDisponible(imagen) {

        imagen.hidden = true;
        const contenedor = imagen.closest("figure");

        if (!contenedor) {
            return;
        }

        const mensaje = contenedor.querySelector(".rp-photo-error");

        if (mensaje) {
            mensaje.hidden = false;
        }
    }


    fotografias.forEach(function (imagen) {

        imagen.addEventListener("error", function () {marcarFotoNoDisponible(imagen);});

        if (imagen.complete && imagen.naturalWidth === 0) {
            marcarFotoNoDisponible(imagen);
        }

    });


    // Esperar una condición con tiempo máximo

    function esperar(condicion, tiempoMaximo = 15000) {

        return new Promise(function (resolve) {

            const inicio = Date.now();

            function verificar() {

                if (condicion()) {
                    resolve(true);
                    return;
                }

                if (Date.now() - inicio >= tiempoMaximo) {
                    resolve(false);
                    return;
                }

                setTimeout(verificar, 150);

            }

            verificar();

        });

    }


    // Verificar si terminó la geolocalización

    function mapaTerminado() {

        if (!estadoMapa || !mapa) {
            return true;
        }

        if (estadoMapa.classList.contains("is-error")) {
            return true;
        }

        const localizado = estadoMapa.classList.contains("is-success") || estadoMapa.classList.contains("is-warning");

        if (!localizado) {
            return false;
        }

        const mosaicos = Array.from(
            mapa.querySelectorAll(".leaflet-tile")
        );

        return mosaicos.length > 0 &&
            mosaicos.every(function (imagen) {
                return imagen.complete && imagen.naturalWidth > 0;
            });

    }


    // Descargar PDF mediante impresión

    boton.addEventListener("click", async function () {

        boton.disabled = true;
        boton.textContent = "Preparando reporte...";

        estado.textContent =
            "Cargando fotografías y verificando el mapa del servicio.";

        try {

            if (tarjetaMapa) {
                tarjetaMapa.classList.remove("rp-map-unavailable");
            }

            const resultados = await Promise.all([

                esperar(function () {

                    return fotografias.every(function (imagen) {
                        return imagen.complete;
                    });

                }),

                esperar(mapaTerminado)

            ]);

            const fotosTerminadas = resultados[0];

            let mapaDisponible = resultados[1];

            if (!fotosTerminadas) {

                estado.textContent =
                    "Las fotografías siguen cargando. Espera unos segundos e inténtalo nuevamente.";

                return;

            }

            // Dar tiempo al mapa para terminar de renderizar

            await new Promise(function (resolve) {
                setTimeout(resolve, 400);
            });

            if (mapaDisponible) {
                mapaDisponible = await esperar(mapaTerminado, 5000);
            }

            if (!mapaDisponible || !estadoMapa || estadoMapa.classList.contains("is-error")) {

                if (tarjetaMapa) {
                    tarjetaMapa.classList.add("rp-map-unavailable");
                }

            }

            if (mapa) {

                mapa.style.setProperty("--rp-map-width", mapa.clientWidth + "px");

            }

            const fotosNoDisponibles = fotografias.filter(function (imagen) {
                return imagen.naturalWidth === 0;
            });

            estado.textContent = fotosNoDisponibles.length
                ? "Hay fotografías no disponibles; se indicarán en el reporte."
                : "Selecciona Guardar como PDF en la ventana de impresión.";

            window.print();

        } catch (error) {

            console.error(error);

            estado.textContent =
                "No fue posible preparar el reporte. Inténtalo nuevamente.";

        } finally {

            boton.disabled = false;
            boton.textContent = "Descargar PDF";

        }

    });

});