@if(!empty($incidencia->foto))

    @php

        $urlFoto = \Illuminate\Support\Facades\URL::signedRoute(
            'monitoreo.fotografiaincidencia',
            [
                'id' => $incidencia->id,
                'usuario' => auth()->id(),
                'vista' => $vistaFoto,
            ]
        );

    @endphp

    <a href="{{ $urlFoto }}"
       class="incidencia-foto-miniatura js-incidencia-foto"
       title="Ampliar fotografía"
       target="_blank"
       rel="noopener">

        <img src="{{ $urlFoto }}"
             alt="Fotografía de la incidencia"
             loading="lazy"
             decoding="async">

        <span class="incidencia-foto-ampliar">
            <i class="la la-search-plus"></i>
        </span>

    </a>

@elseif($enTabla ?? false)

    <span class="incidencia-sin-foto">
        Sin foto
    </span>

@endif