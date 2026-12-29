<?php

namespace App\Http\Controllers\Programacion;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Cliente\Cliente;
use App\Models\Cliente\ClienteUsuario;
use App\Models\Custodio\Custodio;
use App\Models\Programacion\Programacion;
use App\Models\Programacion\AcompanantesProgramacion;
use App\Models\Programacion\EstatusProgramacion;
use App\Models\Programacion\EstadiasProgramacion;
use App\Models\Programacion\Estatusitinerario;
use App\Models\Programacion\MonitoreoIncidencias;
use App\Models\Programacion\ProgramacionObservacion;
use App\Models\Programacion\RolloFoto;

class ReporteServicioController extends Controller
{
    public function generar(Request $request, $id)
    {
        // Validar que el enlace pertenezca al usuario autenticado
        abort_unless((string) $request->query('usuario') === (string) auth()->id(),403);

        $esCliente = $request->query('vista') === 'cliente' || (int) auth()->user()->role === 17;
        $vistaReporte = $esCliente ? 'cliente' : 'interno';

        // Obtener servicio
        $consulta = Programacion::query() ->whereKey($id) ->where('siaf_status', 1);

        // El cliente solo puede consultar sus servicios asignados
        if ($esCliente) {
            $consulta->whereIn('cliente_id',
                ClienteUsuario::query()
                    ->where('users_id', auth()->id())
                    ->select('cliente_id')
            );
        }

        $programacion = $consulta->firstOrFail();

        $id_programacion = $programacion->id;

        // Cliente
        $clienteActual = Cliente::find($programacion->cliente_id);

        // Custodio
        $custodioActual = Custodio::find($programacion->custodio_id);

        // Estatus
        $estatusActual = EstatusProgramacion::find($programacion->programacion_estatus_id);

        // Acompañantes
        $acompanantes_pro = AcompanantesProgramacion::query()->with('custodio')->where('programacion_id', $id_programacion)->get();

        // Transportes
        $transportes = EstadiasProgramacion::query()->where('programacion_id', $id_programacion)->orderBy('id')->get();

        // Tiempos operativos
        $estadias_info = $transportes->first();

        $puntualidad_info = null;

        if ($estadias_info && $estadias_info->estatus_itinerario) {
            $puntualidad_info = Estatusitinerario::find($estadias_info->estatus_itinerario);
        }

        // Incidencias
        $incidencias = MonitoreoIncidencias::query()->with('userCreated')->where('programacion_id', $id_programacion)->orderByDesc('created_at')->get();

        // Observaciones
        $observaciones = ProgramacionObservacion::query()->with('userCreated')->where('programacion_id', $id_programacion)->orderByDesc('created_at')->get();

        // Rollo fotográfico
        $rolloFotos = RolloFoto::query()->where('programacion_id', $id_programacion)->orderByDesc('id')->get();

        // Construir historial cronológico del servicio
        $bitacora = collect();

        foreach ($incidencias as $registro) {
            $bitacora->push([
                'id' => $registro->id,
                'tipo' => 'Incidencia',
                'descripcion' => $registro->incidencia,
                'fecha' => $registro->created_at,
                'responsable' => $registro->userCreated->name?? 'Sin registrar',
            ]);
        }

        foreach ($observaciones as $registro) {
            $bitacora->push([
                'id' => $registro->id,
                'tipo' => 'Observación',
                'descripcion' => $registro->observacion,
                'fecha' => $registro->created_at,
                'responsable' => $registro->userCreated->name?? 'Sin registrar',
            ]);
        }

        $bitacora = $bitacora
            ->sortByDesc('fecha')
            ->values();

        // Regresar a la vista correspondiente
        $urlRegresar = $esCliente ? route('procliadm.vermonitoreocliente', $id_programacion) : route('monitoreo.verprogramacionmon', $id_programacion);
        $fechaReporte = now()->format('d/m/Y H:i');

        return response()->view('monitoreo.reporte-servicio',
            compact('programacion','clienteActual','custodioActual','estatusActual','acompanantes_pro','transportes','estadias_info','puntualidad_info','incidencias','observaciones','rolloFotos','bitacora','vistaReporte','urlRegresar','fechaReporte')
        )->header('Cache-Control', 'private, no-store');
    }
}