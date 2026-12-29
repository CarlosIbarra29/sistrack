@php

    $editable = $vistaRollo === 'interno'
        && (int) auth()->user()->role !== 17
        && (int) $programacion->siaf_status === 1;

    $parametrosRollo = [
        'id_programacion' => $programacion->id,
        'usuario' => auth()->id(),
    ];

@endphp

<section class="monitoreo-panel rollo-panel"
         id="rollo-fotografico">

    {{-- ENCABEZADO --}}

    <div class="monitoreo-panel-header">

        <div>

            <span class="monitoreo-eyebrow">
                EVIDENCIA DEL SERVICIO
            </span>

            <h6>
                ROLLO FOTOGRÁFICO

                <span class="monitoreo-counter">
                    {{ $rolloFotos->count() }}
                </span>
            </h6>

        </div>

        @if($editable)

            <button type="button"
                    class="monitoreo-btn monitoreo-btn--secondary"
                    data-rollo-add>

                <i class="la la-plus"></i>

                Añadir fotografías

            </button>

        @endif

    </div>

    <div class="rollo-body">

        {{-- REGISTRO DE NUEVAS FOTOGRAFÍAS --}}

        @if($editable)

            @if($errors->getBag('rollo')->any())

                <div class="rollo-errors">

                    @foreach($errors->getBag('rollo')->all() as $error)

                        <div>{{ $error }}</div>

                    @endforeach

                </div>

            @endif

            <form id="rollo-form-nuevo"
                  action="{{ \Illuminate\Support\Facades\URL::signedRoute('monitoreo.rollo.guardar', $parametrosRollo) }}"
                  method="post"
                  enctype="multipart/form-data"
                  hidden>

                @csrf

                <div class="rollo-nuevas-header">

                    <strong>Nuevas fotografías</strong>

                    <small>
                        Máximo 10 fotografías por guardado.
                    </small>

                </div>

                <div class="rollo-grid"
                     id="rollo-nuevas">
                </div>

                <div class="rollo-footer">

                    <button type="submit"
                            class="monitoreo-btn monitoreo-btn--primary">

                        <i class="la la-save"></i>

                        Guardar fotografías

                    </button>

                </div>

            </form>

            {{-- PLANTILLA PARA AGREGAR FOTOGRAFÍAS --}}

            <template id="rollo-template">

                <article class="rollo-card rollo-draft">

                    <label class="rollo-drop">

                        <input type="file"
                               data-rollo-file
                               accept="image/jpeg,image/png,image/webp"
                               required>

                        <span data-rollo-text>

                            <i class="la la-cloud-upload"></i>

                            <strong>
                                Selecciona o arrastra
                            </strong>

                            <small>Máximo 5 MB</small>

                        </span>

                        <img data-rollo-preview
                             alt="Vista previa"
                             hidden>

                    </label>

                    <div class="rollo-card-body">

                        <label class="rollo-label">

                            <span>
                                Pie de foto <span class="rollo-requerido">*</span>
                            </span>

                            <input type="text"
                                   class="rollo-input"
                                   data-rollo-caption
                                   maxlength="255"
                                   placeholder="Describe la fotografía..."
                                   pattern=".*\S.*"
                                   required>

                        </label>

                        <small class="rollo-error"
                               data-rollo-error
                               role="alert">
                        </small>

                        <button type="button"
                                class="rollo-btn-eliminar"
                                data-rollo-remove>

                            <i class="la la-trash"></i>

                            Quitar fotografía

                        </button>

                    </div>

                </article>

            </template>

            @php
                $borradoresRollo = array_slice(
                    array_values((array) old('fotos', [])),
                    0,
                    10
                );
            @endphp

            <script type="application/json" id="rollo-borradores">
                @json($borradoresRollo)
            </script>

        @endif


        {{-- FOTOGRAFÍAS REGISTRADAS --}}

        <div class="rollo-grid">

            @forelse($rolloFotos as $foto)

                @php

                    $parametrosFoto = $parametrosRollo + [
                        'id_foto' => $foto->id,
                    ];

                    $urlFoto = \Illuminate\Support\Facades\URL::signedRoute(
                        'monitoreo.rollo.ver',
                        $parametrosFoto + [
                            'vista' => $vistaRollo,
                        ]
                    );

                @endphp

                <article class="rollo-card">

                    <a href="{{ $urlFoto }}"
                       class="rollo-imagen js-rollo-foto"
                       target="_blank"
                       rel="noopener"
                       title="Ampliar fotografía">

                        <img src="{{ $urlFoto }}"
                             alt="{{ $foto->nombre_foto ?: 'Fotografía del servicio' }}"
                             loading="lazy">

                        <span class="rollo-ampliar">
                            <i class="la la-search-plus"></i>
                        </span>

                    </a>

                    <div class="rollo-card-body">

                        <div class="rollo-caption{{ trim((string) $foto->nombre_foto) === '' ? ' rollo-caption-pendiente' : '' }}">

                            {{ trim((string) $foto->nombre_foto) !== '' ? $foto->nombre_foto : 'Sin pie de foto' }}

                        </div>

                        <small class="rollo-fecha">

                            <i class="la la-calendar"></i>

                            {{ date('d/m/Y H:i', strtotime($foto->created_at)) }}

                        </small>

                        @if($editable)

                            <div class="rollo-acciones">

                                {{-- EDITAR --}}

                                <details class="rollo-edicion">

                                    <summary class="monitoreo-btn monitoreo-btn--secondary">

                                        <i class="la la-edit"></i>

                                        Editar

                                    </summary>

                                    <form method="post"
                                          enctype="multipart/form-data"
                                          action="{{ \Illuminate\Support\Facades\URL::signedRoute('monitoreo.rollo.editar', $parametrosFoto) }}"
                                          data-rollo-editar>

                                        @csrf

                                        <label class="rollo-label">

                                            <span>
                                                Pie de foto <span class="rollo-requerido">*</span>
                                            </span>

                                            <input type="text"
                                                   class="rollo-input"
                                                   name="nombre_foto"
                                                   maxlength="255"
                                                   value="{{ $foto->nombre_foto }}"
                                                   pattern=".*\S.*"
                                                   required>

                                        </label>

                                        <label class="rollo-drop">

                                            <input type="file"
                                                   name="fotografia"
                                                   data-rollo-file
                                                   accept="image/jpeg,image/png,image/webp">

                                            <span data-rollo-text>

                                                <i class="la la-cloud-upload"></i>

                                                <strong>
                                                    Reemplazar fotografía
                                                </strong>

                                                <small>Opcional</small>

                                            </span>

                                            <img data-rollo-preview
                                                 alt="Nueva fotografía"
                                                 hidden>

                                        </label>

                                        <small class="rollo-error"
                                               data-rollo-error
                                               role="alert">
                                        </small>

                                        <button type="button"
                                                class="monitoreo-btn monitoreo-btn--secondary"
                                                data-rollo-reset>

                                            Conservar foto actual

                                        </button>

                                        <button type="submit"
                                                class="monitoreo-btn monitoreo-btn--primary">

                                            Guardar cambios

                                        </button>

                                    </form>

                                </details>

                                {{-- ELIMINAR --}}

                                <form action="{{ \Illuminate\Support\Facades\URL::signedRoute('monitoreo.rollo.eliminar', $parametrosFoto) }}"
                                      method="post"
                                      data-rollo-delete>

                                    @csrf

                                    <button type="submit"
                                            class="rollo-btn-eliminar">

                                        <i class="la la-trash"></i>

                                        Eliminar

                                    </button>

                                </form>

                            </div>

                        @endif

                    </div>

                </article>

            @empty

                <div class="rollo-vacio">

                    <i class="la la-image"></i>

                    <span>
                        Aún no hay fotografías registradas.
                    </span>

                </div>

            @endforelse

        </div>

    </div>

</section>