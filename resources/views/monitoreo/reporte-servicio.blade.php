
<!DOCTYPE html>
<html lang="es">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Reporte de servicio - {{ $programacion->folio }}</title>

    <link rel="stylesheet"
          href="{{ asset('css/reporte-servicio.css?v=1.0.0') }}">

    <link rel="stylesheet"
          href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
          integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY="
          crossorigin="">

</head>

@php

    $mostrar = function ($valor, $alternativa = 'Sin registrar') {
        return filled($valor) ? $valor : $alternativa;
    };

    $formatoFecha = function ($fecha, $alternativa = 'Sin registrar') {
        return $fecha && strtotime((string) $fecha) > 0
            ? date('d/m/Y H:i', strtotime((string) $fecha))
            : $alternativa;
    };

    $esVirtual = (int) $programacion->custodio_id === 271;
    $esSinCustodio = (int) $programacion->custodio_id === 153;
    $esEmergente = (int) $programacion->custodio_id === 154;

    if ($esVirtual) {

        $nombreCustodio = 'Custodia virtual';

    } elseif ($esSinCustodio) {

        $nombreCustodio = 'Sin custodio asignado';

    } elseif ($esEmergente) {

        $nombreCustodio = $programacion->custodio_emergente
            ?: 'Custodio emergente';

    } elseif ($custodioActual) {

        $nombreCustodio = trim(
            $custodioActual->nombre_custodio . ' ' .
            $custodioActual->ap_paterno . ' ' .
            $custodioActual->ap_materno
        );

    } else {

        $nombreCustodio = 'Sin custodio asignado';

    }

    $modalidad = $esVirtual
        ? 'Custodia virtual'
        : (
            (int) $programacion->armado_servicio === 1
                ? 'Servicio armado'
                : 'Servicio sin arma'
        );

    $estatusNombre = $estatusActual->estatus_programacion
        ?? 'Sin estatus';

    $fechaServicio = $formatoFecha(
        $programacion->fecha_servicio,
        'Sin horario'
    );

@endphp

<body>

    <!-- ACCIONES DEL REPORTE -->

    <div class="rp-toolbar">

        <div class="rp-toolbar-info">
            <strong>Reporte del servicio</strong>
            <span>{{ $programacion->folio }}</span>
        </div>

        <div class="rp-toolbar-actions">

            <a href="{{ $urlRegresar }}" class="rp-btn rp-btn-secondary">
                ← Regresar
            </a>

            <button type="button"
                    class="rp-btn rp-btn-primary"
                    id="btnDescargarReporte">

                Descargar PDF

            </button>

        </div>

        <span id="rpPrintStatus"
              class="rp-print-status"
              role="status"
              aria-live="polite"></span>

    </div>


    <main class="rp-documento">

        <!-- ENCABEZADO -->

        <header class="rp-header">

            <div class="rp-brand">
                <strong>SIS PROTEC</strong>
                <span>SEGURIDAD PRIVADA</span>
            </div>

            <div class="rp-header-fecha">

                <span>Fecha de emisión</span>
                <strong>{{ $fechaReporte }}</strong>

            </div>

        </header>


        <div class="rp-title-block">

            <div>
                <span class="rp-eyebrow">SEGUIMIENTO OPERATIVO</span>

                <h1>Reporte del servicio</h1>

                <div class="rp-folio">
                    {{ $programacion->folio }}
                </div>
            </div>

            <div class="rp-status">

                <span>Estatus actual</span>

                <strong>{{ $estatusNombre }}</strong>

            </div>

        </div>


        <!-- INFORMACIÓN GENERAL -->

        <section class="rp-section">

            <h2>Información general</h2>

            <div class="rp-data-grid">

                <div class="rp-data">
                    <span>Cliente</span>
                    <strong>
                        {{ $mostrar($clienteActual->nombre_cliente ?? null) }}
                    </strong>
                </div>

                <div class="rp-data">
                    <span>Razón social</span>
                    <strong>
                        {{ $mostrar($clienteActual->razon_social ?? null) }}
                    </strong>
                </div>

                <div class="rp-data">
                    <span>Folio del servicio</span>
                    <strong>{{ $mostrar($programacion->folio) }}</strong>
                </div>

                <div class="rp-data">
                    <span>Folio del cliente</span>
                    <strong>{{ $mostrar($programacion->folio_interno) }}</strong>
                </div>

                <div class="rp-data">
                    <span>Tipo de servicio</span>
                    <strong>
                        {{ $programacion->tipo_servicio == 0 ? 'Foráneo' : 'Local' }}
                    </strong>
                </div>

                <div class="rp-data">
                    <span>Modalidad de custodia</span>
                    <strong>{{ $modalidad }}</strong>
                </div>

                <div class="rp-data">
                    <span>Fecha y hora programada</span>
                    <strong>{{ $fechaServicio }}</strong>
                </div>

                <div class="rp-data">
                    <span>Estatus del servicio</span>
                    <strong>{{ $estatusNombre }}</strong>
                </div>

            </div>

            @if(filled($programacion->observaciones))

                <div class="rp-note">
                    <span>Observaciones de programación</span>
                    <p>{{ $programacion->observaciones }}</p>
                </div>

            @endif

        </section>


        <!-- ORIGEN Y DESTINO -->

        <section class="rp-section">

            <h2>Origen y destino</h2>

            <div class="rp-route">

                <div class="rp-route-location rp-origin">
                    <span>Origen</span>
                    <strong>
                        {{ $mostrar($programacion->dom_origen) }}
                    </strong>
                </div>

                <div class="rp-route-location rp-destination">
                    <span>Destino</span>
                    <strong>
                        {{ $mostrar($programacion->dom_destino) }}
                    </strong>
                </div>

            </div>

            <div class="rp-map-card" id="rpMapCard">

                <div id="map-monitoring"
                     data-origen="{{ $programacion->dom_origen }}"
                     data-destino="{{ $programacion->dom_destino }}">
                </div>

                <div class="rp-map-footer">

                    <span id="map-status">Localizando...</span>

                    <span id="map-distance">
                        Calculando distancia aproximada...
                    </span>

                </div>

                <p class="rp-map-print-note">
                    No fue posible incluir el mapa en esta impresión.
                    Consulta los domicilios registrados arriba.
                </p>

                <small class="rp-map-disclaimer">
                    Referencia geográfica de origen y destino.
                    No representa el recorrido GPS de la unidad.
                </small>

            </div>

        </section>


        <!-- PERSONAL ASIGNADO -->

        <section class="rp-section">

            <h2>Personal asignado</h2>

            <div class="rp-personnel">

                <div class="rp-person">

                    <span>Custodio principal</span>
                    <strong>{{ $nombreCustodio }}</strong>

                    <small>

                        @if($esVirtual)
                            Custodia virtual
                        @elseif($esSinCustodio)
                            Pendiente de asignación
                        @elseif($esEmergente)
                            Custodio emergente
                        @elseif($custodioActual)
                            ID: {{ $custodioActual->id }}
                        @endif

                    </small>

                </div>

                @foreach($acompanantes_pro as $acompanante)

                    <div class="rp-person">

                        <span>Acompañante {{ $loop->iteration }}</span>

                        <strong>
                            {{ $acompanante->custodio->nombre_custodio ?? '' }}
                            {{ $acompanante->custodio->ap_paterno ?? '' }}
                            {{ $acompanante->custodio->ap_materno ?? '' }}
                        </strong>

                        <small>Custodio acompañante</small>

                    </div>

                @endforeach

            </div>

            @if($acompanantes_pro->isEmpty())

                <p class="rp-empty">
                    No hay acompañantes registrados.
                </p>

            @endif

        </section>


        <!-- TRANSPORTES -->

        <section class="rp-section">

            <h2>
                Transporte y conductor
                <span class="rp-count">{{ $transportes->count() }}</span>
            </h2>

            @forelse($transportes as $transporte)

                <div class="rp-transport">

                    <h3>Transporte {{ $loop->iteration }}</h3>

                    <div class="rp-data-grid">

                        <div class="rp-data">
                            <span>Línea transportista</span>
                            <strong>
                                {{ $mostrar($transporte->linea_transportistas) }}
                            </strong>
                        </div>

                        <div class="rp-data">
                            <span>Nombre del conductor</span>
                            <strong>
                                {{ $mostrar($transporte->nombre_conductor) }}
                            </strong>
                        </div>

                        <div class="rp-data">
                            <span>Teléfono</span>
                            <strong>
                                {{ $mostrar($transporte->telefono) }}
                            </strong>
                        </div>

                        <div class="rp-data">
                            <span>Placas</span>
                            <strong>
                                {{ $mostrar($transporte->placas) }}
                            </strong>
                        </div>

                        <div class="rp-data rp-full-width">

                            <span>Generales de la unidad</span>

                            <strong>
                                {{ $mostrar($transporte->generales_unidad) }}
                            </strong>

                        </div>

                    </div>

                </div>

            @empty

                <p class="rp-empty">
                    No hay transportes registrados.
                </p>

            @endforelse

        </section>


        <!-- TIEMPOS OPERATIVOS -->

        <section class="rp-section">

            <h2>Tiempos y puntualidad</h2>

            <div class="rp-data-grid">

                <div class="rp-data">
                    <span>Llegada al punto de origen</span>
                    <strong>
                        {{ $formatoFecha($estadias_info->fechahora_llegada_custodio ?? null) }}
                    </strong>
                </div>

                <div class="rp-data">
                    <span>Inicio del servicio</span>
                    <strong>
                        {{ $formatoFecha($estadias_info->fechahora_inicio_trayecto ?? null) }}
                    </strong>
                </div>

                <div class="rp-data">
                    <span>Arribo al punto de destino</span>
                    <strong>
                        {{ $formatoFecha($estadias_info->fechahora_llegado_destino ?? null) }}
                    </strong>
                </div>

                <div class="rp-data">
                    <span>Finalización del servicio</span>
                    <strong>
                        {{ $formatoFecha($estadias_info->fechahora_finalizacion ?? null) }}
                    </strong>
                </div>

                <div class="rp-data">
                    <span>Puntualidad</span>
                    <strong>
                        {{ $puntualidad_info->descripcion ?? 'Sin estatus de puntualidad' }}
                    </strong>
                </div>

                <div class="rp-data">
                    <span>Causa</span>
                    <strong>
                        @if(!$puntualidad_info || (int) $puntualidad_info->id === 1)
                            —
                        @else
                            {{ $mostrar($puntualidad_info->value, '—') }}
                        @endif
                    </strong>
                </div>

            </div>

        </section>


        <!-- BITÁCORA -->

        <section class="rp-section">

            <h2>
                Bitácora del servicio
                <span class="rp-count">{{ $bitacora->count() }}</span>
            </h2>

            @forelse($bitacora as $registro)

                <article class="rp-timeline-item">

                    <div class="rp-timeline-heading">

                        <strong>{{ $formatoFecha($registro['fecha']) }}</strong>

                        <span class="rp-tag {{ $registro['tipo'] === 'Incidencia' ? 'rp-tag-incidencia' : 'rp-tag-observacion' }}">

                            {{ $registro['tipo'] }}

                        </span>

                    </div>

                    <p>{{ $registro['descripcion'] }}</p>

                    <small>
                        Registrado por: {{ $registro['responsable'] }}
                    </small>

                </article>

            @empty

                <p class="rp-empty">
                    No hay actividad registrada para este servicio.
                </p>

            @endforelse

        </section>


        <!-- OBSERVACIONES -->

        <section class="rp-section">

            <h2>
                Observaciones
                <span class="rp-count">{{ $observaciones->count() }}</span>
            </h2>

            @if($observaciones->isNotEmpty())

                <table class="rp-table">

                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Observación</th>
                            <th>Fecha y hora</th>
                            <th>Responsable</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($observaciones as $registro)

                            <tr>
                                <td>{{ $registro->id }}</td>
                                <td>{{ $registro->observacion }}</td>
                                <td>
                                    {{ $formatoFecha($registro->created_at) }}
                                </td>
                                <td>
                                    {{ $registro->userCreated->name ?? 'Sin registrar' }}
                                </td>
                            </tr>

                        @endforeach

                    </tbody>

                </table>

            @else

                <p class="rp-empty">
                    No hay observaciones registradas.
                </p>

            @endif

        </section>


        <!-- INCIDENCIAS -->

        <section class="rp-section">

            <h2>
                Incidencias
                <span class="rp-count">{{ $incidencias->count() }}</span>
            </h2>

            @forelse($incidencias as $incidencia)

                <article class="rp-incident">

                    <div class="rp-incident-header">

                        <strong>Incidencia #{{ $incidencia->id }}</strong>

                        <span>
                            {{ $formatoFecha($incidencia->created_at) }}
                        </span>

                    </div>

                    <div class="rp-incident-body">

                        <p>{{ $incidencia->incidencia }}</p>

                        <small>
                            Registrado por:
                            {{ $incidencia->userCreated->name ?? 'Sin registrar' }}
                        </small>

                        @if(!empty($incidencia->foto))

                            @php

                                $urlIncidencia = \Illuminate\Support\Facades\URL::signedRoute(
                                    'monitoreo.fotografiaincidencia',
                                    [
                                        'id' => $incidencia->id,
                                        'usuario' => auth()->id(),
                                        'vista' => $vistaReporte
                                    ]
                                );

                            @endphp

                            <figure class="rp-incident-photo">

                                <a href="{{ $urlIncidencia }}"
                                   target="_blank"
                                   rel="noopener">

                                    <img src="{{ $urlIncidencia }}"
                                         class="rp-evidence"
                                         alt="Fotografía de la incidencia"
                                         loading="eager">

                                </a>

                                <p class="rp-photo-error" hidden>
                                    Fotografía no disponible.
                                </p>

                            </figure>

                        @else

                            <small class="rp-no-photo">
                                Sin evidencia fotográfica.
                            </small>

                        @endif

                    </div>

                </article>

            @empty

                <p class="rp-empty">
                    No hay incidencias registradas.
                </p>

            @endforelse

        </section>


        <!-- ROLLO FOTOGRÁFICO -->

        <section class="rp-section">

            <h2>
                Rollo fotográfico
                <span class="rp-count">{{ $rolloFotos->count() }}</span>
            </h2>

            @if($rolloFotos->isNotEmpty())

                <div class="rp-gallery">

                    @foreach($rolloFotos as $foto)

                        @php

                            $urlFoto = \Illuminate\Support\Facades\URL::signedRoute(
                                'monitoreo.rollo.ver',
                                [
                                    'id_programacion' => $programacion->id,
                                    'id_foto' => $foto->id,
                                    'usuario' => auth()->id(),
                                    'vista' => $vistaReporte
                                ]
                            );

                        @endphp

                        <figure class="rp-photo">

                            <a href="{{ $urlFoto }}"
                               target="_blank"
                               rel="noopener">

                                <img src="{{ $urlFoto }}"
                                     class="rp-evidence"
                                     alt="{{ $foto->nombre_foto }}"
                                     loading="eager">

                            </a>

                            <p class="rp-photo-error" hidden>
                                Fotografía no disponible.
                            </p>

                            <figcaption>

                                <strong>
                                    {{ $mostrar($foto->nombre_foto, 'Sin descripción') }}
                                </strong>

                                <small>
                                    {{ $formatoFecha($foto->created_at) }}
                                </small>

                            </figcaption>

                        </figure>

                    @endforeach

                </div>

            @else

                <p class="rp-empty">
                    No hay fotografías registradas para este servicio.
                </p>

            @endif

        </section>


        <!-- PIE DEL DOCUMENTO -->

        <footer class="rp-footer">

            <div>
                <strong>SIS PROTEC | Seguridad Privada</strong>

                <span>
                    Reporte generado mediante Sistrack.
                </span>
            </div>

            <strong>{{ $programacion->folio }}</strong>

        </footer>

    </main>


    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
            integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo="
            crossorigin=""></script>

    <script src="{{ asset('js/monitoreo/InfoProEstatus.js?v=1.0.6') }}"></script>

    <script src="{{ asset('js/monitoreo/ReporteServicio.js?v=1.0.0') }}"></script>

</body>
</html>