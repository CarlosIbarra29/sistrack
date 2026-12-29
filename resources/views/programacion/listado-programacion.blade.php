@extends('layouts.app')

@push('styles')
    <link href="{{ asset('css/estilos_principal.css?v=4.1.1') }}" rel="stylesheet" type="text/css" />
@endpush

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>
    <script src="{{ asset('js/programacion/CatalogoProgramacion.js?v=3.1.1') }}"></script>
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <script src="{{ asset('js/programacion/AgregarProgramacionUnique.js?v=5.1.1') }}"></script>
@endpush

@section('title')
    Programación de Servicios
@endsection

@section('content')
<div class="dashboard-dark programacion-page">

    {{-- ENCABEZADO --}}
    <header class="programacion-page-header">
        <div>
            <h2 class="programacion-page-title">PROGRAMACIÓN DE SERVICIOS</h2>
            <p class="programacion-page-subtitle">
                Administra y programa los servicios de custodia y traslado.
            </p>
        </div>

        <div class="programacion-header-actions">
            <a href="{{ route('monitoreo.listamonitoreofinalizado') }}"
               class="monitoreo-btn monitoreo-btn--secondary">
                <i class="la la-check-circle"></i>
                <span>SERVICIOS FINALIZADOS</span>
            </a>

            <a href="{{ route('programacion.programacioninactivas') }}"
               class="btn btn-outline-custom programacion-header-btn">
                <i class="far fa-trash-alt"></i>
                <span>REG. ELIMINADOS</span>
            </a>

            <!-- <button type="button"
                    class="btn btn-outline-custom programacion-header-btn">
                <i class="fa fa-file-excel"></i>
                <span>IMPORTAR EXCEL</span>
            </button> -->

            <button type="button"
                    id="exportar_programacion_excel"
                    class="btn btn-outline-custom programacion-header-btn">
                <i class="fa fa-download"></i>
                <span>EXPORTAR</span>
            </button>
        </div>
    </header>

    {{-- DATOS DEL SERVICIO --}}
    <section class="panel-dark programacion-form-panel is-collapsed" >

        <div class="programacion-card-header">
            <div>
                <span class="programacion-eyebrow">NUEVA PROGRAMACIÓN</span>
                <h6>DATOS DEL SERVICIO</h6>
            </div>

            <button type="button"
                    id="btnToggleProgramacion"
                    class="programacion-collapse-btn"
                    aria-expanded="false"
                    aria-controls="programacionFormCollapse">
                <span class="programacion-collapse-btn__text">Nuevo servicio</span>
                <span class="programacion-collapse-btn__indicator"></span>
            </button>
        </div>
        <div id="programacionFormCollapse" class="programacion-form-collapse is-collapsed">
            <div class="programacion-form-collapse__inner">

                <form action="{{ route('programacion.guardarprogramacionnew') }}"
                      method="post"
                      id="submit_programacion"
                      enctype="multipart/form-data"
                      class="programacion-form">

                    @csrf

                    <input type="hidden"
                           id="tipoArchivo"
                           value="{{ $cadenaTipoDocumento }}">

                    <div class="programacion-form-grid">

                        {{-- ORIGEN --}}
                        <section class="form-row-section form-row-section--origen">

                            <div class="section-meta">
                                <span class="section-number">01</span>

                                <div>
                                    <h3>Cliente</h3>
                                    <p>
                                        Cliente solicitante, horario y variables del servicio.
                                    </p>
                                </div>
                            </div>

                            <div class="section-controls">

                                <div class="programacion-field-grid programacion-field-grid--origin">

                                    <div class="form-group programacion-field-client">
                                        <label class="app-label">
                                            Razón Social *
                                        </label>

                                        <select class="form-control app-input"
                                                id="cliente_id"
                                                name="cliente_id"
                                                required>

                                            <option value="" disabled selected>
                                                Buscar y seleccionar cliente...
                                            </option>

                                            {{-- NUEVO CLIENTE --}}
                                            <option value="0">
                                                + Nuevo cliente
                                            </option>

                                            @foreach($cliente as $cli)
                                                <option value="{{ $cli->id }}">
                                                    {{ $cli->nombre_cliente }} / {{ $cli->razon_social }}
                                                </option>
                                            @endforeach

                                        </select>
                                    </div>


                                    <div class="form-group programacion-field-date">
                                        <label class="app-label">
                                            Fecha y hora de servicio *
                                        </label>

                                        <input type="datetime-local"
                                               class="form-control app-input"
                                               name="fecha_hora"
                                               id="fecha_hora"
                                               >
                                    </div>

                                    <div class="form-group programacion-field-new-client"
                                         id="contenedor_nuevo_cliente"
                                         style="display: none;">

                                        <label class="app-label">
                                            Razón social del nuevo cliente *
                                        </label>

                                        <input type="text"
                                               class="form-control app-input"
                                               name="nuevo_cliente_razon_social"
                                               id="nuevo_cliente_razon_social"
                                               placeholder="Ej. Transportes del Centro S.A. de C.V."
                                               autocomplete="off">
                                    </div>


                                    {{-- FOLIO DEL CLIENTE - OPCIONAL --}}
                                    <div class="form-group programacion-field-folio">
                                        <label class="app-label">
                                            Folio
                                            <span class="programacion-label-optional">
                                                Cliente
                                            </span>
                                        </label>

                                        <input type="text"
                                               class="form-control app-input"
                                               name="folio_interno"
                                               id="folio_interno"
                                               placeholder="Folio proporcionado por el cliente"
                                               autocomplete="off">
                                    </div>


                                    <div class="form-group programacion-choice-block">
                                        <label class="app-label">
                                            Tipo de servicio
                                        </label>

                                        <div class="compact-radio-group form-group">

                                            <label class="compact-radio-item">
                                                <input type="radio"
                                                       
                                                       name="tipo_servicio"
                                                       value="0" required>

                                                <span>
                                                    <i class="la la-road"></i>
                                                    Foráneo
                                                </span>
                                            </label>

                                            <label class="compact-radio-item">
                                                <input type="radio"
                                                       name="tipo_servicio"
                                                       value="1">

                                                <span>
                                                    <i class="la la-map-marker"></i>
                                                    Local
                                                </span>
                                            </label>

                                        </div>
                                    </div>


                                    <div class="form-group programacion-choice-block">
                                        <label class="app-label">
                                            Armado
                                        </label>

                                        <div class="compact-radio-group">

                                            <label class="compact-radio-item">
                                                <input type="radio"
                                                       
                                                       name="armado_servicio"
                                                       value="1" required>

                                                <span>
                                                    <i class="la la-check"></i>
                                                    Sí
                                                </span>
                                            </label>

                                            <label class="compact-radio-item">
                                                <input type="radio"
                                                       name="armado_servicio"
                                                       value="2">

                                                <span>
                                                    <i class="la la-times"></i>
                                                    No
                                                </span>
                                            </label>

                                        </div>
                                    </div>

                                </div>

                            </div>
                        </section>

                        {{-- RUTAS --}}
                        <section class="form-row-section form-row-section--rutas">

                            <div class="section-meta">
                                <span class="section-number">02</span>

                                <div>
                                    <h3>Origen-Destino</h3>
                                    <p>
                                        Puntos geográficos controlados de partida y destino.
                                    </p>
                                </div>
                            </div>

                            <div class="section-controls">

                                <div class="programacion-field-grid">

                                    <div class="form-group">
                                        <label class="app-label">
                                            Domicilio origen *
                                        </label>

                                        <input type="text"
                                               class="form-control app-input"
                                               name="dom_origen"
                                               id="dom_origen"
                                               placeholder="Dirección origen del servicio"
                                               required>
                                    </div>

                                    <div class="form-group">
                                        <label class="app-label">
                                            Domicilio destino *
                                        </label>

                                        <input type="text"
                                               class="form-control app-input"
                                               name="dom_destino"
                                               id="dom_destino"
                                               placeholder="Dirección destino del servicio"
                                               required>
                                    </div>

                                    <div class="form-group programacion-field-status">
                                        <label class="app-label">
                                            Estatus *
                                        </label>

                                        <div class="programacion-status-select">
                                            <i class="la la-flag"></i>

                                            <select class="form-control app-input"
                                                    id="programacion_id"
                                                    name="programacion_id"
                                                    required>

                                                <option value="" disabled selected>
                                                    Selecciona el estatus
                                                </option>

                                                @foreach($estatus_programacion_data as $estatus)
                                                    <option value="{{ $estatus->id }}">
                                                        {{ $estatus->estatus_programacion }}
                                                    </option>
                                                @endforeach

                                            </select>
                                        </div>
                                    </div>

                                </div>

                            </div>

                        </section>

                        {{-- PERSONAL --}}
                        <section class="form-row-section form-row-section--personal">

                            <div class="section-meta">
                                <span class="section-number">03</span>

                                <div>
                                    <h3>Personal</h3>
                                    <p>
                                        Custodio principal y acompañantes secundarios.
                                    </p>
                                </div>
                            </div>

                            <div class="section-controls">

                                <div class="programacion-field-grid programacion-field-grid--personal">

                                    <div class="form-group programacion-field-custodio">
                                        <label class="app-label">
                                            Custodio Principal *
                                        </label>

                                        <select class="form-control app-input"
                                            id="custodio_id"
                                            name="custodio_id"
                                            required>

                                            <option value="" disabled selected>
                                                Buscar y asignar custodio...
                                            </option>

                                            <option value="153">
                                                Sin custodio
                                            </option>

                                            <option value="154">
                                                Custodio emergente
                                            </option>

                                            <option value="271">
                                                Custodia virtual
                                            </option>

                                            @foreach($custodio as $cli)

                                                {{-- Seguridad por si algún día el 153 cambia de estatus --}}
                                                @if(!in_array((int) $cli->id, [153, 154, 271], true))

                                                    <option value="{{ $cli->id }}">
                                                        {{ $cli->nombre_custodio }}
                                                        {{ $cli->ap_paterno }}
                                                        {{ $cli->ap_materno }}
                                                    </option>

                                                @endif

                                            @endforeach

                                        </select>

                                    </div>

                                    <div class="form-group programacion-field-custodio-emergente"
                                         id="contenedor_custodio_emergente"
                                         style="display: none;">

                                        <label class="app-label">
                                            Nombre completo del custodio emergente *
                                        </label>

                                        <input type="text"
                                               class="form-control app-input"
                                               name="custodio_emergente"
                                               id="custodio_emergente"
                                               placeholder="Nombre completo del custodio emergente"
                                               autocomplete="off"
                                               maxlength="255">

                                    </div>

                                    <div class="form-group">
                                        <label class="app-label">
                                            ¿Lleva Acompañantes?
                                        </label>

                                        <div class="compact-radio-group">

                                            <label class="compact-radio-item">
                                                <input type="radio"
                                                       name="op_custodios"
                                                       id="op_c_uno"
                                                       value="0" />

                                                <span>
                                                    <i class="la la-user-plus"></i>
                                                    Sí
                                                </span>
                                            </label>

                                            <label class="compact-radio-item">
                                                <input type="radio"
                                                       checked
                                                       name="op_custodios"
                                                       id="op_c_dos"
                                                       value="1" />

                                                <span>
                                                    <i class="la la-user"></i>
                                                    No
                                                </span>
                                            </label>

                                        </div>
                                    </div>

                                </div>

                                {{-- ACOMPAÑANTES --}}
                                <div id="div_custodios" class="programacion-extra-custodios">
                                    <div class="programacion-extra-header">

                                        <div class="programacion-extra-heading">
                                            <span class="programacion-extra-icon">
                                                <i class="la la-users"></i>
                                            </span>

                                            <div>
                                                <span class="programacion-extra-title">
                                                    Acompañantes asignados
                                                </span>
                                                <small>
                                                    Personal adicional para este servicio
                                                </small>
                                            </div>
                                        </div>

                                        <a href="#"
                                           class="hrefAgregarOtro programacion-add-extra">
                                            <i class="la la-plus"></i>
                                            <span>Agregar</span>
                                        </a>

                                    </div>

                                    <div class="programacion-extra-table-wrapper">

                                        <table class="programacion-extra-table"
                                               id="tblDocumentos">

                                            <tbody id="tbodyDocumentos"></tbody>

                                        </table>

                                    </div>

                                </div>

                            </div>
                        </section>

                    </div>

                    {{-- CREACIÓN MÚLTIPLE DE SERVICIOS --}}
                    <div class="programacion-multiple">

                        <div class="programacion-multiple-info">
                            <div class="programacion-multiple-icon">
                                <i class="la la-copy"></i>
                            </div>

                            <div>
                                <h3>Creación múltiple de servicios</h3>
                                <p>
                                    ¿Necesitas copiar el servicio?
                                    Genera varios registros con la misma información.
                                </p>
                            </div>
                        </div>

                        <div class="programacion-multiple-controls">

                            <div class="compact-radio-group">
                                <label class="compact-radio-item">
                                    <input type="radio"
                                           name="copiar_servicio"
                                           id="copiar_servicio_no"
                                           value="0"
                                           checked>
                                    <span>
                                        <i class="la la-times"></i> No
                                    </span>
                                </label>

                                <label class="compact-radio-item">
                                    <input type="radio"
                                           name="copiar_servicio"
                                           id="copiar_servicio_si"
                                           value="1">
                                    <span>
                                        <i class="la la-check"></i> Sí
                                    </span>
                                </label>
                            </div>

                            <div id="programacion_multiple_cantidad"
                             class="programacion-multiple-quantity form-group"
                             hidden>

                                <label class="app-label"
                                       for="cantidad_servicios">
                                    Cantidad de servicios
                                </label>

                                <input type="number"
                                       id="cantidad_servicios"
                                       name="cantidad_servicios"
                                       class="form-control app-input"
                                       min="2"
                                       max="50"
                                       step="1"
                                       value="2"
                                       disabled>

                                <small>
                                    Total de servicios a crear (mínimo 2).
                                </small>
                            </div>

                        </div>

                        <div id="programacion_multiple_aviso"
                             class="programacion-multiple-notice"
                             hidden>
                            <i class="la la-info-circle"></i>
                            Los servicios se crearán sin folio del cliente,
                            sin custodio asignado y sin acompañantes.
                            Podrás completar estos datos posteriormente.
                        </div>

                    </div>


                    {{-- NOTAS + ACCIONES --}}
                    <div class="programacion-form-bottom">

                        <section class="programacion-notes-block">

                            <div class="section-meta section-meta--inline">
                                <span class="section-number">04</span>

                                <div>
                                    <h3>Notas</h3>
                                    <p>
                                        Observaciones críticas u operacionales a considerar.
                                    </p>
                                </div>
                            </div>

                            <div class="form-group">
                                <textarea class="form-control app-input programacion-notes"
                                          name="observaciones"
                                          placeholder="Escriba comentarios adicionales aquí..."
                                          id="observaciones"
                                          rows="3"></textarea>
                            </div>

                        </section>

                        <div class="panel-footer-actions">

                            <a href="{{ route('programacion.listadoprogramacion') }}"
                               class="btn btn-action-secondary">

                                <i class="la la-undo"></i>
                                Limpiar Todo

                            </a>

                            <button type="button"
                                    id="btnGuardar"
                                    class="btn btn-action-primary">

                                <i class="la la-save"></i>
                                Guardar Registro

                            </button>

                        </div>

                    </div>

                </form>
            
            </div>
        </div>
    </section>

    {{-- SERVICIOS PROGRAMADOS + DISPONIBILIDAD --}}
    <div class="programacion-main-grid">

        {{-- SERVICIOS PROGRAMADOS --}}
        <section class="programacion-services-column">

            <div class="panel-dark programacion-services-panel">

                <div class="programacion-services-header">

                    <div>
                        <span class="programacion-eyebrow">
                            OPERACIÓN
                        </span>

                        <h6>
                            SERVICIOS PROGRAMADOS

                            <span class="programacion-total">
                                {{ $programcion->count() }}
                            </span>
                        </h6>
                    </div>

                    <div class="programacion-search-wrapper">

                        <i class="la la-search"></i>

                        <input type="text"
                               id="servicios_programados_buscar"
                               class="form-control custom-input programacion-service-search"
                               placeholder="Buscar por cliente, origen, destino, custodio..."
                               autocomplete="off">

                    </div>

                </div>

                <div class="table-responsive programacion-services-table-wrapper">

                    <table class="table-custom programacion-services-table"
                           id="servicios_programados_table">

                        <thead>
                            <tr>
                                <th>Bitacora</th>
                                <th>Cliente</th>
                                <th>Folio</th>
                                <th>Acciones</th>
                                <th>Fecha y Hora</th>
                                <th>Origen</th>
                                <th>Destino</th>
                                <th>Custodio</th>
                                <th>Custodio Acompañante</th>
                                <th>Estatus</th>
                                <th class="text-center">Deshabilitar</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach($programcion as $unid)

                                <!-- <tr class="{{ (int) $unid->estatus_custodio === 1 || (int) $unid->custodio_id === 153 ? 'programacion-row-sin-custodio': '' }}"> -->

                                    <tr class="{{ (int) $unid->custodio_id === 153 ? 'programacion-row-sin-custodio' : '' }}">

                                    <td class="programacion-table-time">

                                        {{ $unid->folio }}

                                        @if((int) $unid->custodio_id === 271)

                                            <span class="programacion-armed-icon custodia-virtual-icon"
                                                  title="Custodia virtual"
                                                  aria-label="Custodia virtual">
                                                🌎🛰️
                                            </span>

                                        @elseif((int) $unid->armado_servicio === 1)

                                            <span class="programacion-armed-icon"
                                                  title="Servicio armado">
                                                🔫
                                            </span>

                                        @endif

                                    </td>

                                     <td class="programacion-table-client">
                                        {{ $unid->nombre_cliente }}
                                    </td>

                                    <td class="programacion-table-time">
                                        {{ $unid->folio_interno ?? 'Sin folio' }}
                                    </td>

                                    <td class="text-center">

                                        <div class="programacion-row-actions">

                                            <a href="{{ route('programacion.editarprogramacion', $unid->id) }}"
                                               class="programacion-row-action programacion-row-action--edit"
                                               title="Editar programación">

                                                <i class="la la-edit"></i>

                                            </a>

                                            <a href="#"
                                               class="programacion-row-action programacion-row-action--comment"
                                               data-toggle="modal"
                                               data-target="#model_add_incidencia"
                                               onclick="$('#id_programacion').val({{ $unid->id }})"
                                               title="Agregar comentario">

                                                <i class="la la-comment"></i>

                                            </a>

                                        </div>

                                    </td>

                                    <td class="programacion-table-time">

                                        @if(!empty($unid->fecha_servicio) &&
                                            $unid->fecha_servicio !== '0000-00-00 00:00:00')

                                            <!-- {{ date('d/m/Y h:i A', strtotime($unid->fecha_servicio)) }}<br> -->
                                            {{ date('d/m/Y', strtotime($unid->fecha_servicio)) }}<br>
                                            {{ date('h:i A', strtotime($unid->fecha_servicio)) }}

                                        @else

                                            <span class="programacion-sin-horario">
                                                <i class="la la-clock-o"></i>
                                                SIN HORARIO
                                            </span>

                                        @endif

                                    </td>

                                    <td class="programacion-table-route" title="{{ $unid->dom_origen }}">
                                        {{ $unid->dom_origen }}
                                    </td>

                                    <td class="programacion-table-route" title="{{ $unid->dom_destino }}">
                                        {{ $unid->dom_destino }}
                                    </td>

                                    <td>

                                        @if((int) $unid->custodio_id === 153)

                                            <div class="programacion-custodio-cell programacion-custodio-cell--pending">

                                                <div class="programacion-custodio-avatar programacion-custodio-avatar--pending">
                                                    <span>!</span>
                                                </div>

                                                <div class="programacion-custodio-info">

                                                    <span class="programacion-custodio-pending-text">
                                                        Sin custodio
                                                    </span>

                                                    <small class="programacion-custodio-pending-label">
                                                        Pendiente de asignar
                                                    </small>

                                                </div>

                                            </div>

                                        @elseif((int) $unid->custodio_id === 154)

                                            <div class="programacion-custodio-cell programacion-custodio-cell--emergente">

                                                <div class="programacion-custodio-avatar programacion-custodio-avatar--emergente">
                                                    <span>E</span>
                                                </div>

                                                <div class="programacion-custodio-info">

                                                    <span class="programacion-custodio-name programacion-custodio-name--emergente">
                                                        {{ strtoupper($unid->custodio_emergente) }}
                                                    </span>

                                                    <span class="programacion-custodio-emergente-badge">
                                                        Emergente
                                                    </span>

                                                </div>

                                            </div>


                                        @else

                                            <div class="programacion-custodio-cell">

                                                <div class="programacion-custodio-avatar">

                                                    <span>
                                                        {{ substr($unid->custodio->nombre_custodio ?? 'S', 0, 1) }}
                                                    </span>

                                                </div>

                                                <div class="programacion-custodio-info">

                                                    <span class="programacion-custodio-name">
                                                        {{ strtoupper($unid->custodio->nombre_custodio) ?? 'Sin asignar' }}
                                                        {{ strtoupper($unid->custodio->ap_paterno) }}

                                                        @if(!empty($unid->custodio->ap_materno))
                                                            {{ strtoupper($unid->custodio->ap_materno) }}
                                                        @endif
                                                    </span>

                                                </div>

                                            </div>

                                        @endif

                                    </td>

                                    <td class="programacion-acompanantes-cell">

                                        @if((int) $unid->custodio_id === 153)

                                            <span class="programacion-no-acompanante">
                                                No aplica
                                            </span>

                                        @elseif(isset($unid->acompanantesProgramacion) && $unid->acompanantesProgramacion->count() > 0)

                                            <div class="programacion-acompanantes-list">

                                                @foreach($unid->acompanantesProgramacion as $acompanante)

                                                    @if($acompanante->custodio)

                                                        <div class="programacion-acompanante-item">

                                                            <div class="programacion-acompanante-avatar">

                                                                {{ substr($acompanante->custodio->nombre_custodio ?? 'A',0,1) }}

                                                            </div>
                                                            <span class="programacion-acompanante-name">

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

                                            <span class="programacion-no-acompanante">
                                                Sin acompañante
                                            </span>

                                        @endif

                                    </td>

                                    <td>
                                        
                                        <span class="badge-status status-programado status-estatus-{{ (int) $unid->programacion_estatus_id }}">
                                            {{ $unid->estatus_programacion }}
                                        </span>

                                    </td>

                                    <td class="text-center">

                                        <div class="programacion-row-actions">

                                            <button class="btn btn-clean btn-icon programacion-row-action--edit" onClick="deleteprogramacion('{{$unid->id}}', '{{$unid->id }}')" data-theme="dark" data-toggle="tooltip" data-placement="top">
                                                <span class="svg-icon svg-icon-md">
                                                    <i class="la la-trash"></i>
                                                </span>
                                            </button>

                                        </div>

                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

                <div class="programacion-table-footer">

                    <div id="servicios_programados_info"
                         class="programacion-table-info">
                    </div>

                    <div class="programacion-table-footer-actions">

                        <div class="programacion-length-control">

                            <label for="servicios_programados_length">
                                Mostrar
                            </label>

                            <select id="servicios_programados_length"
                                    class="programacion-length-select">

                                <option value="10">10</option>
                                <option value="20">20</option>
                                <option value="50" selected>50</option>
                                <option value="100">100</option>
                                <option value="all">Todos</option>

                            </select>

                            <span>registros</span>

                        </div>

                        <div id="servicios_programados_paginador"
                             class="programacion-pagination">
                        </div>

                    </div>

                </div>

            </div>

        </section>

        {{-- COLUMNA DERECHA --}}
        <!-- <aside class="programacion-sidebar-column">

            {{-- DISPONIBILIDAD --}}
            <div class="panel-dark programacion-side-card">

                <div class="programacion-side-card-header">

                    <div>
                        <span class="programacion-eyebrow">
                            RECURSOS
                        </span>

                        <h6>
                            DISPONIBILIDAD DE CUSTODIOS
                        </h6>
                    </div>

                    <a href="#">
                        Ver todos
                    </a>

                </div>

                <div class="programacion-status-list">

                    <div class="programacion-status-item">
                        <span class="risk-dot bg-bajo"></span>
                        <div>
                            <strong>Juan Pérez</strong>
                            <small>Disponible</small>
                        </div>
                    </div>

                    <div class="programacion-status-item">
                        <span class="risk-dot bg-bajo"></span>
                        <div>
                            <strong>Carlos Ruiz</strong>
                            <small>Disponible</small>
                        </div>
                    </div>

                    <div class="programacion-status-item">
                        <span class="risk-dot bg-medio"></span>
                        <div>
                            <strong>Miguel Torres</strong>
                            <small>En servicio</small>
                        </div>
                    </div>

                    <div class="programacion-status-item">
                        <span class="risk-dot bg-bajo"></span>
                        <div>
                            <strong>José Martínez</strong>
                            <small>Disponible</small>
                        </div>
                    </div>

                    <div class="programacion-status-item">
                        <span class="risk-dot bg-alto"></span>
                        <div>
                            <strong>Pedro López</strong>
                            <small>No disponible</small>
                        </div>
                    </div>

                </div>

                <div class="programacion-side-footer">
                    <a href="#">
                        VER TODOS LOS CUSTODIOS
                        <span>→</span>
                    </a>
                </div>

            </div>

            {{-- ALERTAS --}}
            <div class="panel-dark programacion-alert-card">

                <div class="programacion-side-card-header">
                    <div>
                        <span class="programacion-eyebrow">
                            ATENCIÓN
                        </span>

                        <h6>
                            ALERTAS DE PROGRAMACIÓN
                        </h6>
                    </div>
                </div>

                <div class="programacion-alert-list">

                    <div class="programacion-alert-item">
                        <span>
                            <i class="fa fa-exclamation-triangle text-danger"></i>
                            3 servicios sin custodio
                        </span>

                        <i class="fa fa-chevron-right"></i>
                    </div>

                    <div class="programacion-alert-item">
                        <span>
                            <i class="fa fa-exclamation-triangle text-warning"></i>
                            2 servicios sin unidad
                        </span>

                        <i class="fa fa-chevron-right"></i>
                    </div>

                    <div class="programacion-alert-item">
                        <span>
                            <i class="fa fa-exclamation-triangle text-danger"></i>
                            1 servicio con riesgo alto
                        </span>

                        <i class="fa fa-chevron-right"></i>
                    </div>

                </div>

            </div>

        </aside> -->

    </div>

    {{-- LEYENDAS --}}
    <!-- <div class="panel-dark programacion-legends">

        <div class="programacion-status-legend">

            <h6>
                LEYENDA DE ESTATUS
            </h6>

            <div class="programacion-legend-items">

                <div>
                    <span class="badge-status status-programado">
                        PROGRAMADO
                    </span>
                    <small>Servicio programado</small>
                </div>

                <div>
                    <span class="badge-status status-encurso">
                        EN CURSO
                    </span>
                    <small>Servicio activo</small>
                </div>

                <div>
                    <span class="badge-status status-enruta">
                        EN RUTA
                    </span>
                    <small>En ruta al destino</small>
                </div>

                <div>
                    <span class="badge-status status-finalizado">
                        FINALIZADO
                    </span>
                    <small>Servicio finalizado</small>
                </div>

                <div>
                    <span class="badge-status status-sinasignar">
                        SIN ASIGNAR
                    </span>
                    <small>Pendiente por asignar</small>
                </div>

            </div>

        </div>

        <div class="programacion-risk-legend">

            <h6>
                LEYENDA DE RIESGO
            </h6>

            <div class="programacion-risk-items">

                <div>
                    <span class="risk-dot bg-bajo"></span>
                    <strong>BAJO</strong>
                    <small>Riesgo bajo</small>
                </div>

                <div>
                    <span class="risk-dot bg-medio"></span>
                    <strong>MEDIO</strong>
                    <small>Riesgo medio</small>
                </div>

                <div>
                    <span class="risk-dot bg-alto"></span>
                    <strong>ALTO</strong>
                    <small>Riesgo alto</small>
                </div>

            </div>

        </div>

    </div> -->

</div>

<input type="hidden"
       id="url_estatus"
       value="{{ route('programacion.updatemonitoreoajax') }}">

<form method="post"
      id="programacion_delete_form"
      action="{{ route('programacion.deasactivarprogramacion') }}"
      enctype="multipart/form-data">

    @csrf

    <input type="hidden"
           name="id"
           id="id_programacion_delete"
           value="">

</form>

<div class="modal fade"
     tabindex="-1"
     role="dialog"
     id="model_add_incidencia">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content bg-dark text-white border-secondary">

            <div class="modal-header border-secondary">

                <h5 class="modal-title text-gold">
                    Observaciones
                </h5>

                <button type="button"
                        class="close text-white"
                        data-dismiss="modal"
                        aria-label="Close">

                    <span aria-hidden="true">&times;</span>

                </button>

            </div>

            <div class="modal-body">

                <form action="{{ route('programacion.guardarobservacion') }}"
                      method="post"
                      id="submit_incidencia">

                    @csrf

                    <div class="form-group">

                        <label class="text-muted">
                            Observación
                        </label>

                        <textarea class="form-control custom-input"
                                  name="observacion"
                                  id="observacion"
                                  rows="4"></textarea>

                        <input type="hidden"
                               name="id"
                               id="id_programacion">

                    </div>

                </form>

            </div>

            <div class="modal-footer border-secondary">

                <button type="button"
                        class="btn btn-outline-custom"
                        data-dismiss="modal">
                    Cancelar
                </button>

                <button type="button"
                        id="send_incidencia"
                        class="btn btn-gold">
                    Guardar
                </button>

            </div>

        </div>

    </div>

</div>
@endsection 