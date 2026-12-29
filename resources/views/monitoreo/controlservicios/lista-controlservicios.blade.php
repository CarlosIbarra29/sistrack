@extends('layouts.app')

@section('title')
    Control de Servicios
@endsection

@push('styles')
    <link href="{{ asset('css/estilos_principal.css?v=4.1.1') }}"
          rel="stylesheet" type="text/css" />

    <link href="{{ asset('css/control-servicios-tabs.css?v=1.0.1') }}"
          rel="stylesheet" type="text/css" />
@endpush

@push('scripts')
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <script src="{{ asset('js/monitoreo/CatalogoControlServicios.js?v=1.1.2') }}"></script>
@endpush


@section('content')
<div class="monitoreo-page control-servicios-page">

    <div class="monitoreo-page-header">

        <div>

		    <span class="monitoreo-eyebrow">
		        MONITOREO OPERATIVO
		    </span>

		    <h2 class="monitoreo-page-title">
		        CONTROL DE SERVICIOS
		    </h2>

		    <p class="monitoreo-page-subtitle">
		        Consulta de servicios que han concluido su operación.
		    </p>

		</div>

        <div class="monitoreo-header-actions">

		    <button type="button"
		            id="monitoreo_actualizar"
		            class="monitoreo-btn monitoreo-btn--primary">

		        <i class="la la-refresh"></i>
		        <span>ACTUALIZAR</span>

		    </button>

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

    </div>

    <div class="monitoreo-panel">

		<section class="monitoreo-panel monitoreo-filter-panel">

		    <div class="monitoreo-filter-grid">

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

                <!-- FILTRO POR FECHA DE FINALIZACIÓN -->

                <div class="monitoreo-filter-field">

                    <label class="monitoreo-label"
                           for="monitoreo_fecha_desde">
                        Finalización desde
                    </label>

                    <input type="date"
                           id="monitoreo_fecha_desde"
                           class="form-control monitoreo-input">

                </div>

                <div class="monitoreo-filter-field">

                    <label class="monitoreo-label"
                           for="monitoreo_fecha_hasta">
                        Finalización hasta
                    </label>

                    <input type="date"
                           id="monitoreo_fecha_hasta"
                           class="form-control monitoreo-input">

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

        <!-- PESTAÑAS DE CONTROL DE SERVICIOS -->
        <nav class="control-tabs"
             id="control_servicios_tabs"
             aria-label="Secciones de control de servicios">

            <button type="button" class="control-tabs__btn is-active"
                    data-control-tab="servicio" aria-pressed="true">
                Servicio
            </button>

            <button type="button" class="control-tabs__btn"
                    data-control-tab="generales" aria-pressed="false">
                Datos generales
            </button>

            <button type="button" class="control-tabs__btn"
                    data-control-tab="custodio1" aria-pressed="false">
                Custodio 1
            </button>

            <button type="button" class="control-tabs__btn"
                    data-control-tab="custodio2" aria-pressed="false">
                Custodio 2
            </button>

            <button type="button" class="control-tabs__btn"
                    data-control-tab="costosis" aria-pressed="false">
                Costo SIS
            </button>

            <button type="button" class="control-tabs__btn"
                    data-control-tab="costocliente" aria-pressed="false">
                Costo Cliente
            </button>

        </nav>

        <!-- Table -->
        <div class="monitoreo-table-wrapper">

            @php
                    $controlColumnas = [
                        'generales' => [
                            'estado_admon' => 'Estado Admon',
                            'ser_compartido' => 'Ser Compartido',
                            'factura_cliente' => '# Factura Cliente',
                            'fecha_envio' => 'Fecha de envío / Subida Portal',
                            'oc_cr' => 'OC / CR',
                            'fecha_vencimiento' => 'Fecha de vencimiento',
                            'fecha_pago' => 'Fecha pago',
                            'sts' => 'STS.',
                            'observaciones' => 'Observaciones',
                        ],
                        'custodio1' => [
                            'fac_cu' => '# Fac CU',
                            'fecha_pago_custodio' => 'Fecha pago',
                            'validado' => 'Validado',
                        ],
                        'custodio2' => [
                            'hrs_estadia_cu' => 'Hrs. estadía CU II',
                            'cosot_hrs_estadia_cu' => 'Costo hrs. estadía CU II',
                            'km_bit' => 'KM BIT',
                            'costo_custodio_dos' => 'Costo ser custodio II',
                            'total_costo' => 'Total costo CU II',
                            'fac_cu_dos' => '# Fac CU',
                            'fecha_pago_cu_dos' => 'Fecha pago',
                            'validado_cu_dos' => 'Validado',
                        ],
                        'costosis' => [
                            'costo' => 'Costo',
                            'total_casetas' => 'Total casetas',
                            'hrs_estadias_bitacora' => 'Hrs. estadía bitácora',
                            'hrs_estadia' => 'Hrs. estadía',
                            'km_exced' => 'KM exced.',
                            'apoyo' => 'Apoyo',
                            'hrs_e_estadia' => 'Hrs. E estadía',
                            'km_exced_dos' => 'KM exced. II',
                            'subtotal_cu' => 'Subtotal CU',
                            'iva' => 'IVA',
                            'regimen' => 'Régimen',
                            'total_factura_custodio' => 'Total factura custodio',
                            'comprobacion' => 'Comprobación',
                        ],
                        'costocliente' => [
                            'costo_servicio_cliente' => 'Costo servicio cliente',
                            'hrs_estadia_cliente' => 'Hrs. estadía cliente',
                            'total_estadia_cliente' => 'Total estadía cliente',
                            'validacion_estadia' => 'Validación estadía',
                            'km_exced_cliente' => 'KM excedente cliente',
                            'km_exced_cliente_precio' => 'KM excedente cliente $',
                            'km_exced_cliente_cobro' => 'KM exc. cobro a cliente',
                            'subtotal_cliente' => 'Subtotal',
                            'iva_cliente' => 'IVA',
                            'total_cliente' => 'Total',
                        ],
                    ];

                    $controlFechas = [
                        'fecha_envio',
                        'fecha_vencimiento',
                        'fecha_pago',
                        'fecha_pago_custodio',
                        'fecha_pago_cu_dos',
                    ];

                    $controlEstados = [
                        1 => 'Sin estatus',
                        2 => 'Facturar',
                        3 => 'Sin costo',
                        4 => 'Sin cobro a cliente',
                        5 => 'Faltan datos',
                        6 => 'Sin costo / Faltan datos',
                    ];
                @endphp

            <table class="monitoreo-table"
                   id="kdatatable_usuarios2">

                <thead>

                    <tr>

                        <th>Bitácora</th>

                        <th>Cliente</th>

                        <th>Folio interno</th>

                        <th class="monitoreo-col-acciones text-center">
                            Acciones
                        </th>

                        <th>Estatus</th>

                        <th>Origen</th>

                        <th>Destino</th>

                        <th>Fecha servicio</th>

                        <th>Custodio</th>

                        <th>Acompañantes</th>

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

                        @foreach($controlColumnas as $grupo => $columnas)
                            @foreach($columnas as $campo => $titulo)
                                <th data-control-group="{{ $grupo }}">
                                    {{ $titulo }}
                                </th>
                            @endforeach
                        @endforeach

                    </tr>

                </thead>

                

                <tbody>

                    @foreach($monitoreo as $unid)

                    @php $control = $controlPorServicio->get($unid->id); @endphp

                        <tr data-monitoreo-row
                            data-status-id="{{ $unid->programacion_estatus_id }}"
                            data-fecha-finalizacion="{{ !empty($unid->fechahora_finalizacion) && $unid->fechahora_finalizacion !== '0000-00-00 00:00:00' ? date('Y-m-d', strtotime($unid->fechahora_finalizacion)) : '' }}">

                            <td>

                                <div class="monitoreo-bitacora-servicio">
                                    <a href="{{ route('monitoreo.verprogramacionmon', $unid->id) }}"class="monitoreo-folio">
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

                            <td>

                                <span class="monitoreo-client">
                                    {{ $unid->nombre_cliente ?: '-' }}
                                </span>

                            </td>

                            <td>

                                @if(!empty($unid->folio_interno))

                                    <span class="monitoreo-internal-folio">
                                        {{ $unid->folio_interno }}
                                    </span>

                                @else

                                    <span class="monitoreo-empty">
                                        -
                                    </span>

                                @endif

                            </td>

                            <td>

                                <div class="monitoreo-row-actions">

                                    <!-- <a href="{{ route('monitoreo.verprogramacionmon', $unid->id) }}"
                                       class="monitoreo-action"
                                       title="Ver programación">

                                        <i class="flaticon-eye"></i>

                                    </a> -->

                                    <a href="{{ route('controlserv.editarcontrolservicios', $unid->id) }}"
                                       class="monitoreo-action"
                                       title="Editar Servicio">

                                        <i class="flaticon-presentation-1"></i>

                                    </a>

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
                                        }}">
                                    </span>

                                    <span class="monitoreo-readonly-value">
                                        {{ $unid->estatus_programacion ?: 'Finalizado' }}
                                    </span>

                                </div>

                            </td>

                            <td>

                                <span class="monitoreo-route"
                                      title="{{ $unid->dom_origen }}">

                                    {{ $unid->dom_origen ?: '-' }}

                                </span>

                            </td>

                            <td>

                                <span class="monitoreo-route"
                                      title="{{ $unid->dom_destino }}">

                                    {{ $unid->dom_destino ?: '-' }}

                                </span>

                            </td>

                            <td class="monitoreo-date">

                                @if(!empty($unid->fecha_servicio))
                                    {{ date('d/m/Y H:i', strtotime($unid->fecha_servicio)) }}
                                @else
                                    -
                                @endif

                            </td>

                            <td>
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

                                @elseif((int) $unid->custodio_id === 154)

                                    <div class="monitoreo-custodio monitoreo-custodio--emergente">

                                        <span class="monitoreo-custodio-avatar">
                                            E
                                        </span>

                                        <div class="monitoreo-custodio-emergente-info">

                                            <strong class="monitoreo-custodio-name">

                                                {{ $unid->custodio_emergente ?: 'Custodio emergente' }}

                                            </strong>

                                            <small class="monitoreo-custodio-emergente-label">
                                                Custodio emergente
                                            </small>

                                        </div>

                                    </div>

                                @else

                                    <div class="monitoreo-custodio">

                                        <span class="monitoreo-custodio-avatar">

                                            {{ substr($unid->custodio->nombre_custodio ?? 'S', 0, 1) }}

                                        </span>

                                        <span class="monitoreo-custodio-name">

                                            {{ $unid->custodio->nombre_custodio ?? 'Sin asignar' }}
                                            {{ $unid->custodio->ap_paterno ?? '' }}
                                            @if(!empty($unid->custodio->ap_materno))
                                                {{ strtoupper($unid->custodio->ap_materno) ?? '' }}
                                            @endif 

                                        </span>

                                    </div>

                                @endif

                            </td>

                            <td class="monitoreo-acompanantes-cell">

                                @if((int) $unid->custodio_id === 153)

                                    <span class="monitoreo-no-acompanante">
                                        No aplica
                                    </span>

                                @elseif( $unid->acompanantesProgramacion && $unid->acompanantesProgramacion->count())

                                    <div class="monitoreo-acompanantes-list">

                                        @foreach($unid->acompanantesProgramacion as $acompanante)

                                            @if($acompanante->custodio)

                                                <div class="monitoreo-acompanante-item">

                                                    <span class="monitoreo-acompanante-avatar">

                                                        {{ substr($acompanante->custodio->nombre_custodio ?? 'C', 0, 1) }}

                                                    </span>

                                                    <span class="monitoreo-acompanante-name">

                                                        {{ $acompanante->custodio->nombre_custodio }}
                                                        {{ $acompanante->custodio->ap_paterno }}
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
                                        Sin acompañantes
                                    </span>

                                @endif

                            </td>

                            <td class="monitoreo-date monitoreo-operational-date">

                                @if(!empty($unid->fechahora_llegada_custodio))

                                    {{ date('d/m/Y H:i', strtotime($unid->fechahora_llegada_custodio)) }}

                                @else
                                    -
                                @endif

                            </td>


                            <td class="monitoreo-date monitoreo-operational-date">

                                @if(!empty($unid->fechahora_inicio_trayecto))

                                    {{ date('d/m/Y H:i', strtotime($unid->fechahora_inicio_trayecto)) }}

                                @else
                                    -
                                @endif

                            </td>

                            <td class="monitoreo-date monitoreo-operational-date">

                                @if(!empty($unid->fechahora_llegado_destino))

                                    {{ date('d/m/Y H:i', strtotime($unid->fechahora_llegado_destino)) }}

                                @else
                                    -
                                @endif

                            </td>

                            <td class="monitoreo-date monitoreo-operational-date">

                                @if(!empty($unid->fechahora_finalizacion))

                                    {{ date('d/m/Y H:i', strtotime($unid->fechahora_finalizacion)) }}

                                @else
                                    -
                                @endif

                            </td>

                            <td>

                                <div class="monitoreo-puntualidad-wrapper">

                                    <span class="
                                        monitoreo-puntualidad-dot

                                        @if((int) $unid->estatus_itinerario === 1)
                                            monitoreo-puntualidad-dot--verde

                                        @elseif(!empty($unid->estatus_itinerario))
                                            monitoreo-puntualidad-dot--rojo

                                        @else
                                            monitoreo-puntualidad-dot--gris
                                        @endif
                                    ">
                                    </span>


                                    <span class="monitoreo-readonly-value">

                                        @if(empty($unid->estatus_itinerario))

                                            Sin estatus

                                        @else

                                            {{ $unid->puntualidad_descripcion ?: 'Sin estatus' }}

                                        @endif

                                    </span>

                                </div>

                            </td>

                            <td class="monitoreo-causa">

                                @if(empty($unid->estatus_itinerario) || (int) $unid->estatus_itinerario === 1)
                                    -
                                @else
                                    {{ $unid->puntualidad_causa ?: '-' }}
                                @endif

                            </td>

                            @foreach($controlColumnas as $grupo => $columnas)
                                @foreach($columnas as $campo => $titulo)
                                    @php
                                        $valor = $control ? $control->{$campo} : null;

                                        if ($campo === 'estado_admon' && $valor !== null && $valor !== '') {
                                            $valor = $controlEstados[(int) $valor] ?? $valor;
                                        }

                                        if (
                                            in_array($campo, $controlFechas, true) &&
                                            !empty($valor) &&
                                            $valor !== '0000-00-00'
                                        ) {
                                            $valor = date('d/m/Y', strtotime($valor));
                                        }
                                    @endphp

                                    <td data-control-group="{{ $grupo }}"
                                        title="{{ $valor !== null ? $valor : '' }}">

                                        @if($valor !== null && trim((string) $valor) !== '')
                                            <span class="control-tabs__value">
                                                {{ $valor }}
                                            </span>
                                        @else
                                            <span class="control-tabs__pending">
                                                Por llenar
                                            </span>
                                        @endif

                                    </td>
                                @endforeach
                            @endforeach

                        </tr>

                    @endforeach

                </tbody>

            </table>

            <div id="monitoreo_sin_resultados" class="monitoreo-empty">
			    <i class="la la-search"></i>
			    <strong>Sin coincidencias</strong>
			    <span>
			        No encontramos servicios finalizados con la búsqueda seleccionada.
			    </span>
			</div>

        </div>

        <div class="monitoreo-table-footer">

		    <div id="monitoreo_info"
		         class="monitoreo-table-info">
		    </div>

		    <div id="monitoreo_paginador"
		         class="monitoreo-pagination">
		    </div>

		</div>

    </div>

</div>

@endsection
