@extends('layouts.app')

@push('styles')
    <link href="{{ asset('css/estilos_principal.css?v=4.1.2') }}" rel="stylesheet" type="text/css" />
@endpush

@push('scripts')
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <script src="{{ asset('js/monitoreo/ValidacionFechasOperativas.js?v=1.0.0') }}"></script>
    <script src="{{ asset('js/monitoreo/CatalogoMonitoreo.js?v=4.1.5') }}"></script>
@endpush

@section('title')
    Listado de monitoreo
@endsection

@section('content')
<div class="monitoreo-page">

    {{-- ENCABEZADO --}}
    <header class="monitoreo-page-header">
        <div>
            <span class="monitoreo-eyebrow">MONITOREO OPERATIVO</span>
            <h2 class="monitoreo-page-title">BITÁCORA DE MONITOREO</h2>
            <p class="monitoreo-page-subtitle">
                Seguimiento y control de los servicios programados.
            </p>
        </div>

        <div class="monitoreo-header-actions">
            <button type="button"
                    id="monitoreo_actualizar"
                    class="monitoreo-btn monitoreo-btn--primary">
                <i class="la la-refresh"></i>
                <span>ACTUALIZAR</span>
            </button>

            <a href="{{ route('monitoreo.listamonitoreofinalizado') }}"
               class="monitoreo-btn monitoreo-btn--secondary">
                <i class="la la-check-circle"></i>
                <span>SERVICIOS FINALIZADOS</span>
            </a>

            <button type="button"
                    id="monitoreo_exportar"
                    class="monitoreo-btn monitoreo-btn--secondary">
                <i class="la la-download"></i>
                <span>EXPORTAR</span>
            </button>

            <button type="button"
                    id="monitoreo_imprimir"
                    class="monitoreo-btn monitoreo-btn--secondary">
                <i class="la la-print"></i>
                <span>IMPRIMIR</span>
            </button>
        </div>
    </header>

    {{-- FILTROS --}}
    <section class="monitoreo-panel monitoreo-filter-panel">
        <div class="monitoreo-filter-grid">

            <!-- <div class="monitoreo-filter-field">
                <label class="monitoreo-label" for="monitoreo_filtro_servicio">
                    Servicio
                </label>

                <select id="monitoreo_filtro_servicio"
                        class="form-control monitoreo-input">
                    <option value="">Todos los servicios</option>

                    @foreach($monitoreo->sortBy('folio')->unique('folio') as $servicio)
                        <option value="{{ $servicio->folio }}">
                            {{ $servicio->folio }}
                        </option>
                    @endforeach
                </select>
            </div> -->

            <div class="monitoreo-filter-field">
                <label class="monitoreo-label" for="monitoreo_filtro_estatus">
                    Estatus
                </label>

                <select id="monitoreo_filtro_estatus"
                        class="form-control monitoreo-input">
                    <option value="">Todos los estatus</option>

                    @foreach($estatus_programacion as $estatus)
                        <option value="{{ $estatus->id }}">
                            {{ $estatus->estatus_programacion }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="monitoreo-filter-field monitoreo-filter-field--search">
                <label class="monitoreo-label" for="monitoreo_buscar">
                    Buscar coincidencia
                </label>

                <div class="monitoreo-search">
                    <i class="la la-search"></i>

                    <input type="text"
                           id="monitoreo_buscar"
                           class="form-control monitoreo-input"
                           placeholder="Folio, cliente, origen, destino, custodio..."
                           autocomplete="off">
                </div>
            </div>

            <div class="monitoreo-filter-actions">
                <button type="button"
                        id="monitoreo_limpiar_filtros"
                        class="monitoreo-btn monitoreo-btn--secondary">
                    <i class="la la-undo"></i>
                    Limpiar filtros
                </button>
            </div>

        </div>
    </section>

    {{-- TABLA --}}
    <section class="monitoreo-panel monitoreo-services-panel">

        <div class="monitoreo-panel-header">
            <div>
                <span class="monitoreo-eyebrow">SERVICIOS ACTIVOS</span>

                <h6>
                    SERVICIOS PROGRAMADOS
                    <span class="monitoreo-counter" id="monitoreo_total">
                        {{ $monitoreo->count() }}
                    </span>
                </h6>
            </div>

            <div class="monitoreo-panel-header__legend">
                <span class="monitoreo-live-dot"></span>
                Actualización de estatus habilitada
            </div>
        </div>

        <div class="monitoreo-table-wrapper">
            <table class="monitoreo-table"
                   id="kdatatable_usuarios2">

                <thead>
                    <tr>
                        <th class="monitoreo-col-bitacora">
                            Bitácora
                        </th>

                        <th class="monitoreo-col-cliente">
                            Cliente
                        </th>

                        <th class="monitoreo-col-folio">
                            Folio
                        </th>

                        <th class="monitoreo-col-inc">
                            Acciones
                        </th>

                        <th class="monitoreo-col-estatus">
                            Estatus
                        </th>

                        <th class="monitoreo-col-fecha">
                            Fecha y hora servicio
                        </th>

                        <th class="monitoreo-col-tipo">
                            Tipo de servicio
                        </th>

                        <th class="monitoreo-col-ruta">
                            Domicilio origen
                        </th>

                        <th class="monitoreo-col-ruta">
                            Domicilio destino
                        </th>

                        <th class="monitoreo-col-custodio">
                            Custodio
                        </th>

                        <th class="monitoreo-col-acompanantes">
                            Armados y acompañantes
                        </th>

                        <th class="monitoreo-col-fecha-operativa">
                            Llegada punto Origen
                        </th>

                        <th class="monitoreo-col-fecha-operativa">
                            Inicio de servicio
                        </th>

                        <th class="monitoreo-col-fecha-operativa">
                            Arribo punto de destino
                        </th>

                        <th class="monitoreo-col-fecha-operativa">
                            Finalización de servicio
                        </th>

                        <th class="monitoreo-col-puntualidad">
                            Puntualidad
                        </th>

                        <th class="monitoreo-col-causa">
                            Causa
                        </th>

                        <!-- <th class="monitoreo-col-acciones text-center">
                            Acciones
                        </th> -->
                    </tr>
                </thead>

                <tbody>
                    @foreach($monitoreo as $unid)
                        <tr data-monitoreo-row data-folio="{{ $unid->folio }}" 
                            data-status-id="{{ $unid->programacion_estatus_id }}"
                            class="{{(int) $unid->custodio_id === 153 ? 'monitoreo-row-sin-custodio' : '' }}">

                            <td>
                                <div class="monitoreo-bitacora-servicio">

                                    <a href="{{ route('monitoreo.verprogramacionmon', $unid->id) }}"
                                       class="monitoreo-folio">
                                        {{ $unid->folio }}
                                    </a>

                                    @if((int) $unid->custodio_id === 271)

                                        <span class="monitoreo-armed-icon custodia-virtual-icon"
                                              title="Custodia virtual"
                                              aria-label="Custodia virtual">
                                            🌎🛰️ 
                                        </span>

                                    @elseif((int) $unid->armado_servicio === 1)

                                        <span class="monitoreo-armed-icon"
                                              title="Servicio armado">
                                            🔫
                                        </span>

                                    @endif

                                </div>
                            </td>

                            <td class="monitoreo-client">
                                {{ $unid->nombre_cliente }}
                            </td>

                            <td class="monitoreo-id">
                                <span class="monitoreo-bitacora-number">
                                    {{ $unid->folio_interno ?? 'Sin folio' }}
                                </span>
                            </td>

                            <td>
                                <div class="monitoreo-row-actions">

                                    <a href="{{ route('monitoreo.moduloestadias', $unid->id) }}"
                                       class="monitoreo-action"
                                       title="Generales transportes">
                                        <i class="flaticon-presentation-1"></i>
                                    </a>


                                    <button type="button"
                                            class="monitoreo-action js-add-incidencia"
                                            data-programacion="{{ $unid->id }}"
                                            data-toggle="modal"
                                            data-target="#model_add_incidencia"
                                            title="Agregar incidencia">
                                        <i class="flaticon-notepad"></i>
                                    </button>

                                </div>
                            </td>

                            <td>
                                <div class="monitoreo-status-wrapper">

                                    <span
                                        class="monitoreo-status-dot monitoreo-status-dot--{{
                                            [
                                                1  => 'amarillo',
                                                2  => 'rojo',
                                                3  => 'verde',
                                                4  => 'gris',
                                                6  => 'rosa',
                                                7  => 'azul',
                                                10 => 'rosa',
                                            ][(int) $unid->programacion_estatus_id] ?? 'naranja'
                                        }}"
                                        data-role="estatus-semaforo">
                                    </span>

                                    <select class="form-control monitoreo-status-select monitoreo-status-select--compact"
                                            id="programacion_id_{{ $unid->id }}"
                                            name="programacion_id"
                                            data-role="estatus-programacion"
                                            data-programacion="{{ $unid->id }}"
                                            data-estatus-anterior="{{ $unid->programacion_estatus_id }}">

                                        @foreach($estatus_programacion as $tp)

                                            <option value="{{ $tp->id }}"
                                                    @selected($unid->programacion_estatus_id == $tp->id)>
                                                {{ $tp->estatus_programacion }}
                                            </option>

                                        @endforeach

                                    </select>

                                </div>

                            </td>

                            <td class="monitoreo-date" data-fecha-servicio="{{ $unid->fecha_servicio && strtotime($unid->fecha_servicio) > 0
                            ? date('Y-m-d\TH:i', strtotime($unid->fecha_servicio))
                            : '' }}">

                                @if($unid->fecha_servicio &&
                                    strtotime($unid->fecha_servicio) > 0)

                                    <!-- {{ date('d/m/Y h:i A', strtotime($unid->fecha_servicio)) }} -->
                                    {{ date('d/m/Y', strtotime($unid->fecha_servicio)) }}<br>
                                    {{ date('h:i A', strtotime($unid->fecha_servicio)) }}

                                @else

                                    <span class="monitoreo-sin-horario">
                                        <i class="la la-clock-o"></i>
                                        SIN HORARIO
                                    </span>

                                @endif
                            </td>

                             <td>
                                <span class="monitoreo-service-type">
                                    {{ $unid->tipo_servicio == 0 ? 'Foráneo' : 'Local' }}
                                </span>
                            </td>

                            <td class="monitoreo-route"
                                title="{{ $unid->dom_origen }}">
                                {{ $unid->dom_origen }}
                            </td>

                            <td class="monitoreo-route"
                                title="{{ $unid->dom_destino }}">
                                {{ $unid->dom_destino }}
                            </td>

                            <td>

                                {{-- SIN CUSTODIO --}}
                                @if((int) $unid->custodio_id === 153)

                                    <div class="monitoreo-custodio monitoreo-custodio--pending">

                                        <span class="monitoreo-custodio-avatar monitoreo-custodio-avatar--pending">
                                            !
                                        </span>

                                        <div class="monitoreo-custodio-pending-info">

                                            <strong class="monitoreo-custodio-pending-text">
                                                Sin custodio
                                            </strong>

                                            <small>
                                                Pendiente de asignar
                                            </small>

                                        </div>

                                    </div>

                                {{-- CUSTODIO EMERGENTE --}}
                                @elseif((int) $unid->custodio_id === 154)

                                    <div class="monitoreo-custodio monitoreo-custodio--emergente">

                                        <span class="monitoreo-custodio-avatar">
                                            E
                                        </span>

                                        <div class="monitoreo-custodio-emergente-info">

                                            <strong class="monitoreo-custodio-name">
                                                {{ strtoupper($unid->custodio_emergente) ?: 'Custodio emergente' }}
                                            </strong>

                                            <small class="monitoreo-custodio-emergente-label">
                                                Custodio emergente
                                            </small>

                                        </div>

                                    </div>

                                {{-- CUSTODIO NORMAL --}}
                                @else

                                    <div class="monitoreo-custodio">

                                        <span class="monitoreo-custodio-avatar">
                                            {{ substr($unid->custodio->nombre_custodio ?? 'S', 0, 1) }}
                                        </span>

                                        <span class="monitoreo-custodio-name">

                                            {{ strtoupper($unid->custodio->nombre_custodio) ?? 'Sin asignar' }}
                                            {{ strtoupper($unid->custodio->ap_paterno) ?? '' }}

                                            @if(!empty($unid->custodio->ap_materno))
                                                {{ strtoupper($unid->custodio->ap_materno) ?? '' }}
                                            @endif 

                                        </span>

                                    </div>

                                @endif

                            </td>

                            <td class="monitoreo-muted">
                                @if((int) $unid->custodio_id === 153)

                                    <span class="monitoreo-no-acompanante">
                                        No aplica
                                    </span>

                                @elseif(isset($unid->acompanantesProgramacion) && $unid->acompanantesProgramacion->count() > 0)

                                    <div class="monitoreo-acompanantes-list">

                                        @foreach($unid->acompanantesProgramacion as $acompanante)

                                            @if($acompanante->custodio)

                                                <div class="monitoreo-acompanante-item">

                                                    <span class="monitoreo-acompanante-name">

                                                        {{ strtoupper($acompanante->custodio->nombre_custodio) }}

                                                        {{ strtoupper($acompanante->custodio->ap_paterno) }}

                                                        @if(!empty($acompanante->custodio->ap_materno))
                                                            {{ strtoupper($acompanante->custodio->ap_materno) }}
                                                        @endif

                                                    </span>

                                                </div>

                                            @endif

                                        @endforeach

                                    </div>

                                @else

                                    <span class="monitoreo-no-acompanante">
                                        -
                                    </span>

                                @endif
                            </td>

                            <td class="monitoreo-date monitoreo-operational-date">

                                <input type="datetime-local"
                                       class="form-control monitoreo-date-input"
                                       data-role="fecha-operativa"
                                       data-programacion="{{ $unid->id }}"
                                       data-campo="fechahora_llegada_custodio"
                                       value="{{ $unid->fechahora_llegada_custodio ? date('Y-m-d\TH:i', strtotime($unid->fechahora_llegada_custodio)) : '' }}">

                            </td>

                            <td class="monitoreo-date monitoreo-operational-date">

                                <input type="datetime-local"
                                       class="form-control monitoreo-date-input"
                                       data-role="fecha-operativa"
                                       data-programacion="{{ $unid->id }}"
                                       data-campo="fechahora_inicio_trayecto"
                                       value="{{ $unid->fechahora_inicio_trayecto ? date('Y-m-d\TH:i', strtotime($unid->fechahora_inicio_trayecto)) : '' }}">

                            </td>

                            <td class="monitoreo-date monitoreo-operational-date">

                                <input type="datetime-local"
                                       class="form-control monitoreo-date-input"
                                       data-role="fecha-operativa"
                                       data-programacion="{{ $unid->id }}"
                                       data-campo="fechahora_llegado_destino"
                                       value="{{ $unid->fechahora_llegado_destino ? date('Y-m-d\TH:i', strtotime($unid->fechahora_llegado_destino)) : '' }}">

                            </td>

                            <td class="monitoreo-date monitoreo-operational-date">

                                <input type="datetime-local"
                                       class="form-control monitoreo-date-input"
                                       data-role="fecha-operativa"
                                       data-programacion="{{ $unid->id }}"
                                       data-campo="fechahora_finalizacion"
                                       value="{{ $unid->fechahora_finalizacion ? date('Y-m-d\TH:i', strtotime($unid->fechahora_finalizacion)) : '' }}">

                            </td>

                            <td>

                                <div class="monitoreo-puntualidad-wrapper">

                                    <span
                                        class="monitoreo-puntualidad-dot
                                            {{ (int) $unid->estatus_itinerario === 1
                                                ? 'monitoreo-puntualidad-dot--verde'
                                                : (!empty($unid->estatus_itinerario)
                                                    ? 'monitoreo-puntualidad-dot--rojo'
                                                    : 'monitoreo-puntualidad-dot--gris') }}"
                                        data-role="puntualidad-semaforo">
                                    </span>

                                    <select class="form-control monitoreo-puntualidad-select"
                                            data-role="puntualidad"
                                            data-programacion="{{ $unid->id }}"
                                            data-puntualidad-anterior="{{ $unid->estatus_itinerario }}">

                                        <option value="" disabled selected>
                                            Sin estatus
                                        </option>

                                        @foreach($estatus_itinerario as $itinerario)

                                            <option value="{{ $itinerario->id }}"
                                                    data-causa="{{ $itinerario->value }}"
                                                    @selected($unid->estatus_itinerario == $itinerario->id)>

                                                {{ $itinerario->descripcion }}   {{ $itinerario->value }}

                                            </option>

                                        @endforeach

                                    </select>

                                </div>

                            </td>

                            <td class="monitoreo-causa"data-role="puntualidad-causa">

                                @if(empty($unid->estatus_itinerario) || (int) $unid->estatus_itinerario === 1)
                                    -
                                @else
                                    {{ $unid->puntualidad_causa ?: '-' }}
                                @endif

                            </td>

                            <!-- <td>
                                <div class="monitoreo-row-actions">

                                    <a href="{{ route('monitoreo.verprogramacionmon', $unid->id) }}"
                                       class="monitoreo-action"
                                       title="Ver programación">
                                        <i class="flaticon-eye"></i>
                                    </a>

                                    <a href="{{ route('monitoreo.moduloestadias', $unid->id) }}"
                                       class="monitoreo-action"
                                       title="Generales transportes">
                                        <i class="flaticon-presentation-1"></i>
                                    </a>

                                </div>
                            </td> -->

                        </tr>
                    @endforeach
                </tbody>

            </table>

            <div id="monitoreo_sin_resultados"
                 class="monitoreo-empty">
                <i class="la la-search"></i>
                <strong>Sin coincidencias</strong>
                <span>No encontramos servicios con los filtros seleccionados.</span>
            </div>
        </div>

        <div class="monitoreo-table-footer">

            <div id="monitoreo_info"
                 class="monitoreo-table-info">
            </div>

            <div class="monitoreo-table-footer-actions">

                <div class="monitoreo-length-control">

                    <label for="monitoreo_length">
                        Mostrar
                    </label>

                    <select id="monitoreo_length"
                            class="monitoreo-length-select">

                        <option value="10">10</option>
                        <option value="20">20</option>
                        <option value="50" selected>50</option>
                        <option value="100">100</option>
                        <option value="all">Todos</option>

                    </select>

                    <span>registros</span>

                </div>

                <div id="monitoreo_paginador"
                     class="monitoreo-pagination">
                </div>

            </div>

        </div>

    </section>

</div>

<input type="hidden"
       id="url_estatus"
       value="{{ route('monitoreo.updateestatusajax') }}">

<input type="hidden"
       id="url_fecha_estadia"
       value="{{ route('monitoreo.updatefechaestadiasajax') }}">

<input type="hidden"
       id="url_itinerario"
       value="{{ route('monitoreo.updateitinerarioajax') }}">

<input type="hidden"
       id="datatable_i18n"
       value="{{ asset('/js/datatables/i18n/es-mx.json') }}">

<div class="modal fade monitoreo-modal" id="model_add_incidencia" tabindex="-1" role="dialog" aria-labelledby="tituloModalIncidencia" aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered monitoreo-modal-dialog" role="document">
        <div class="modal-content monitoreo-modal-content">
            <div class="modal-header monitoreo-modal-header">
                <div class="monitoreo-modal-heading">
                    <span class="monitoreo-modal-icon">
                        <i class="flaticon-warning"></i>
                    </span>

                    <div>
                        <span class="monitoreo-eyebrow">
                            SEGUIMIENTO OPERATIVO
                        </span>

                        <h5 class="modal-title"
                            id="tituloModalIncidencia">
                            Registrar incidencia
                        </h5>
                    </div>
                </div>

                <button type="button" class="monitoreo-modal-close" data-dismiss="modal" aria-label="Cerrar">
                    <i class="la la-times"></i>
                </button>

            </div>

            <div class="modal-body monitoreo-modal-body">

                <form action="{{ route('monitoreo.guardarincidencia') }}" method="post" id="submit_incidencia" enctype="multipart/form-data" data-reabrir="{{ ($errors->has('incidencia') || $errors->has('foto') || $errors->has('id') || $errors->has('incidencia_guardado')) ? '1' : '0' }}">

                    @csrf
                    <div class="monitoreo-modal-info">
                        <span class="monitoreo-modal-info__icon">
                            <i class="la la-info-circle"></i>
                        </span>
                        <p>
                            Registra cualquier situación relevante detectada
                            durante el seguimiento de este servicio.
                        </p>
                    </div>

                    <div class="form-group monitoreo-modal-field">
                        <label class="monitoreo-label" for="incidencia">
                            Descripción de la incidencia *
                        </label>

                        <textarea class="form-control monitoreo-modal-textarea" name="incidencia" id="incidencia" rows="5" placeholder="Describe brevemente la incidencia detectada...">{{ old('incidencia') }}</textarea>

                        @error('incidencia')
                            <small class="incidencia-foto-error">
                                {{ $message }}
                            </small>
                        @enderror

                        @error('incidencia_guardado')
                            <small class="incidencia-foto-error">
                                {{ $message }}
                            </small>
                        @enderror

                        <div class="monitoreo-modal-field-help">
                            Procura incluir información útil para el seguimiento operativo.
                        </div>

                        <input type="hidden" name="id" id="id_programacion" value="{{ old('id') }}">

                        @error('id')
                            <small class="incidencia-foto-error">
                                {{ $message }}
                            </small>
                        @enderror
                    </div>

                    {{-- FOTOGRAFÍA DE LA INCIDENCIA --}}
                    <div class="incidencia-foto-field">

                        <div class="incidencia-foto-header">

                            <label class="monitoreo-label">Fotografía de la incidencia</label>
                            <small>Opcional</small>

                        </div>

                        <input type="file" name="foto" id="foto" accept="image/jpeg,image/png,image/webp" hidden>
                        
                        <button type="button" id="incidencia_foto_zona" class="incidencia-foto-zona">

                            <i class="la la-cloud-upload"></i>
                            <strong>Selecciona o arrastra una fotografía</strong>
                            <small>JPG, PNG o WEBP · Máximo 5 MB</small>

                        </button>

                        <div id="incidencia_foto_preview" class="incidencia-foto-preview" hidden>

                            <img id="incidencia_foto_img" alt="Fotografía seleccionada">

                            <div class="incidencia-foto-info">

                                <strong id="incidencia_foto_nombre"></strong>
                                <small>Fotografía adjunta</small>

                            </div>

                            <button type="button" id="incidencia_foto_quitar" class="incidencia-foto-quitar" title="Quitar fotografía" aria-label="Quitar fotografía">

                                <i class="la la-trash"></i>

                            </button>

                        </div>

                        <small id="incidencia_foto_error" class="incidencia-foto-error" role="alert">
                            @error('foto') {{ $message }} @enderror
                        </small>

                    </div>

                </form>

            </div>

            <div class="modal-footer monitoreo-modal-footer">
                <button type="button" class="monitoreo-btn monitoreo-btn--secondary" data-dismiss="modal">
                    <i class="la la-times"></i>
                    Cancelar
                </button>

                <button type="button"  id="send_incidencia" class="monitoreo-btn monitoreo-btn--primary">
                    <i class="la la-plus"></i>
                    Guardar incidencia
                </button>
            </div>
        </div>
    </div>
</div>

@endsection