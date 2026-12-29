<?php

namespace App\Http\Controllers\Programacion;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Services\Folio;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Storage;
use App\Models\Cliente\Cliente;
use App\Models\Custodio\Custodio;
use App\Models\Tarifario\Tarifario;
use App\Models\Programacion\Programacion;
use App\Models\Programacion\AcompanantesProgramacion;
use App\Models\Programacion\EstatusProgramacion;
use App\Models\Programacion\FolioProgramacion;
use App\Models\Programacion\EstadiasProgramacion;
use App\Models\Programacion\MonitoreoProgramacion;
use App\Models\Programacion\MonitoreoIncidencias;
use App\Models\Programacion\ProgramacionObservacion;
use App\Models\Programacion\Programacioncliente;
use App\Models\Notificaciones\Notificaciones;
use App\Models\Cliente\ClienteUsuario;
use App\Models\Programacion\RolloFoto;

use App\Models\User;
use App\Models\Rol;
use App\Models\RolPermiso;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class ProgramacionClienteController extends Controller
{
    protected $folio;
    public function __construct(Folio $folio)
    {
        $this->middleware('auth');
        $this->folio = $folio;
    }

    public function listaservicios()
    {
        $role = auth()->user()->role;
        if($role == 17){
    	   $data = Programacioncliente::where('iduserCreated', auth()->user()->id)->get();
        }else{
            $data = Programacioncliente::orderBy('created_at', 'desc')->get();
        }

    
		return view('programacion.cliente.listaservicios', compact('data', 'role') );	
    }

    public function nuevoservicio()
    {
        $role = auth()->user()->role;
        
        if($role == 17){
           $user = auth()->user()->id;
        }else{
            $user = User::where('role', 17)->get();
        }


    	return view('programacion.cliente.nuevoservicio', compact('user', 'role'));
    }

    public function guardarserviciocliente(Request $request)
    {

        $role = auth()->user()->role;
        if($role == 17){
           $user = auth()->user()->id;
        }else{
            $user = $request->user_id;
        }

        $data = [
            'ubicacion_origen' => $request->ubicacion_origen,
            'direccion_origen' => $request->direccion_origen,
            'ubicacion_destino' => $request->ubicacion_destino,
            'direccion_destino' => $request->direccion_destino,
            'fechahora_servicio' => $request->fechahora_servicio,
            'armada' => $request->armada,
            'linea_transporte' => $request->linea_transporte,
            'nombre_operador' => $request->nombre_operador,
            'placas' => $request->placas,
            'numero_telefono' => $request->numero_telefono,
            'observaciones' => $request->observaciones,
            'estatus' => 0,
            'created_at' =>date('Y-m-d H:i:s'),
            'updated_at' =>date('Y-m-d H:i:s'),
            'iduserCreated' => $user,
            'iduserUpdated' =>auth()->user()->id,
        ];  
         // dd($data);
        // Programacioncliente::insert($data);
        $id_programacion = Programacioncliente::insertGetId($data);

        $resumen = $request->direccion_origen. "/ ".$request->direccion_destino. ", Fecha de servicio: ".$request->fechahora_servicio;
        $data_notificacion = [
            'modulo_notificacion' => "Servicio Cliente",
            'resumen' => $resumen,
            'estatus' => 0,
            'op_modulo' => 0,
            'siaf_status_id' => 1,
            'programacion_cliente_id' => $id_programacion,
            'created_at' =>date('Y-m-d H:i:s'),
            'updated_at' =>date('Y-m-d H:i:s'),
            'iduserCreated' =>auth()->user()->id,
            'iduserUpdated' =>auth()->user()->id,
        ];
        Notificaciones::insert($data_notificacion);


        session()->flash('success', 'El servicio se creo correctamente');
        return redirect()->route('procli.nuevoservicio'); 
    }

    public function verservicio($id_servicio)
    {
        $data = Programacioncliente::where('id', $id_servicio)->first();
        $role = auth()->user()->role;
        $cliente = Cliente::where('siaf_status', 1)->get();
        // $tarifario = Tarifario::where('siaf_status', 1)->get();
        $custodio = Custodio::where('siaf_status', 1)->get();
        $estatus_programacion_data = EstatusProgramacion::where('estatus_activo', 1)->where('estatus_pgr', 1)->get();


        if($data->programacion_id == null ){
            $programacion = ""; 
            $acompanantes_pro ="";
        }else{
            $programacion = Programacion::where('id', $data->programacion_id)->first();
            $acompanantes_pro = AcompanantesProgramacion::where('programacion_id', $programacion->id)->get();
        }
        // dd($data);
        return view('programacion.cliente.verservicio', compact('data', 'cliente', 'custodio', 'programacion', 'acompanantes_pro', 'estatus_programacion_data','role'));
    }

    public function complementarservicio($id_servicio)
    {
        $data = Programacioncliente::where('id', $id_servicio)->first();
        $custodio = Custodio::where('siaf_status', 1)->get();
        $cliente = Cliente::where('siaf_status', 1)->get();
        $estatus_programacion_data = EstatusProgramacion::where('estatus_activo', 1)
                    ->where('estatus_pgr', 1)
                    ->get();
        $cadenaTipoDocumento = "";
        foreach($custodio as $documento){
            $cadenaTipoDocumento .= '"'.$documento->id.'":"'.$documento->nombre_custodio. " ".$documento->ap_paterno. " ". $documento->ap_materno.'",';
        }
        $cadenaTipoDocumento = '{'.rtrim($cadenaTipoDocumento, ',').'}';

        return view('programacion.cliente.complementoservicio', compact('data', 'custodio', 'cliente', 'estatus_programacion_data', 'cadenaTipoDocumento'));
    }

    public function addcomplementarservicio(Request $request)
    {


            $clienteId = $request->cliente_id;

            $sinCustodio = ((int) $request->custodio_id === 153);

            $custodioEmergente = ((int) $request->custodio_id === 154);

            if ($sinCustodio) {

                $estatusCustodio = 1;

            } elseif ($custodioEmergente) {

                $estatusCustodio = -1;

            } else {

                $estatusCustodio = 0;
            }

            if ((int) $request->cliente_id === 0) {

                $razonSocial = trim(
                    $request->nuevo_cliente_razon_social
                );

                $nuevoCliente = Cliente::create([
                    'num_list' => $this->folio->getFolioCliente(),
                    'razon_social' => $razonSocial,
                    'nombre_cliente' => $razonSocial,
                    'siaf_status' => 1,
                    'iduserCreated' => auth()->user()->id,
                    'iduserUpdated' => auth()->user()->id,
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s'),
                ]);

                $clienteId = $nuevoCliente->id;
            }

            $data = [

                'folio' => $this->folio->getFolioProgramacion(),
                'cliente_id' => $clienteId,
                'folio_interno' => $request->filled('folio_interno') ? trim($request->folio_interno) : null,
                'custodio_id' => $request->custodio_id,
                'estatus_custodio' => $estatusCustodio,
                // 'tarifario_id' => 1,
                'programacion_estatus_id' =>$request->programacion_id,
                'tipo_servicio' =>$request->tipo_servicio,
                'fecha_servicio' =>$request->fecha_servicio,
                'acompanantes' =>$sinCustodio ? 1 : $request->op_custodios,
                'dom_origen' =>$request->dom_origen,
                'dom_destino' =>$request->dom_destino,
                'observaciones' =>$request->observaciones,
                'armado_servicio' =>$request->armado_servicio,
                'op_monitoreo_id' => 1,
                'estatus_viaje_id' => 1,
                'siaf_status' => 1,
                'custodio_emergente' => $custodioEmergente ? trim($request->custodio_emergente) : null,
                'created_at' =>date('Y-m-d H:i:s'),
                'updated_at' =>date('Y-m-d H:i:s'),
                'iduserCreated' =>auth()->user()->id,
                'iduserUpdated' =>auth()->user()->id,
            ];
             // dd($data);
            // Insertamos la programación.
            $id_programacion = Programacion::insertGetId($data);


             // ACOMPAÑANTES
            if (!$sinCustodio &&(int) $request->op_custodios === 0 && !empty($request->id_documento)) {

                $colIdDocumento = $request->id_documento;

                foreach ($colIdDocumento as $indice => $custodioId) {

                    $dataAcompanante = [
                        'programacion_id' =>$id_programacion,
                        'custodio_id' =>$custodioId,
                        'created_at' =>date('Y-m-d H:i:s'),
                        'updated_at' =>date('Y-m-d H:i:s'),
                    ];

                    AcompanantesProgramacion::insert($dataAcompanante);
                }
            }

            // DB::commit();


        $data = [
            'programacion_id' => $id_programacion,
            // 'estatus' => 1,
            'iduserUpdated' =>auth()->user()->id,
            'updated_at' =>date('Y-m-d H:i:s')
        ];  

        Programacioncliente::where('id', $request->id_servicio_cliente)->update($data);


        session()->flash('success', 'La programación se modifico correctamente');
        return redirect()->route('procli.listaservicios');

    }


    public function editarservicio($id_programacion)
    {
        // dd($id_programacion);
        $cliente = Cliente::where('siaf_status', 1)->get();
        // $tarifario = Tarifario::where('siaf_status', 1)->get();
        $custodio = Custodio::where('siaf_status', 1)->get();
        $programacion = Programacion::where('id', $id_programacion)->first();
        $acompanantes_pro = AcompanantesProgramacion::where('programacion_id', $id_programacion)->get();
        $estatus_programacion_data = EstatusProgramacion::where('estatus_activo', 1)->where('estatus_pgr', 1)->get();
        //tipo de documentos en formato json
        $cadenaTipoDocumento = "";
        foreach($custodio as $documento){
            $cadenaTipoDocumento .= '"'.$documento->id.'":"'.$documento->nombre_custodio. " ".$documento->ap_paterno. " ". $documento->ap_materno.'",';
        }
        $cadenaTipoDocumento = '{'.rtrim($cadenaTipoDocumento, ',').'}';


        return view('programacion.cliente.editarservicio', compact('cliente', 'custodio', 'cadenaTipoDocumento', 'programacion', 'acompanantes_pro', 'id_programacion','estatus_programacion_data'));   

    }

    public function editaratendida(Request $request)
    {
        $data = [
            'estatus' => 1,
            'iduserUpdated' =>auth()->user()->id,
            'updated_at' =>date('Y-m-d H:i:s')
        ];  

        Programacioncliente::where('id', $request->id)->update($data);

        session()->flash('success', 'La programación se modifico correctamente');
        return redirect()->route('procli.listaservicios');
    }

    public function listadoMonitoreoCliente()
    {
        // Usuario autenticado
        $usuarioId = auth()->id();

        // Clientes asignados al usuario
        $clientesAsignados = ClienteUsuario::query()
            ->where('users_id', $usuarioId)
            ->pluck('cliente_id')
            ->unique()
            ->values();

        // Todos los estatus, incluidos los finalizados
        $estatus_programacion = EstatusProgramacion::query()
            ->whereIn(
                'id',
                Programacion::query()
                    ->whereIn('cliente_id', $clientesAsignados)
                    ->where('siaf_status', 1)
                    ->select('programacion_estatus_id')
                    ->distinct()
            )
            ->orderBy('id')
            ->get();

        // Servicios correspondientes a los clientes asignados
        $monitoreo = Programacion::query()
            ->select(
                'programacion.id',
                'programacion.folio_interno',
                'programacion.cliente_id',
                'programacion.tipo_servicio',
                'programacion.armado_servicio',
                'programacion.custodio_id',
                'programacion.custodio_emergente',
                'programacion.programacion_estatus_id',
                'programacion.fecha_servicio',
                'programacion.dom_origen',
                'programacion.dom_destino',
                'pe.estatus_programacion',
                'cli.nombre_cliente',
                'cli.razon_social'
            )
            ->with(['custodio','acompanantesProgramacion.custodio'])
            ->leftJoin( 'programacion_estatus as pe', 'pe.id', '=', 'programacion.programacion_estatus_id')
            ->leftJoin( 'cliente as cli', 'cli.id', '=', 'programacion.cliente_id')
            ->whereIn('programacion.cliente_id', $clientesAsignados)
            ->where('programacion.siaf_status', 1)
            ->orderBy('programacion.fecha_servicio', 'desc')
            ->get();

        return view( 'programacion.cliente.listado-monitoreo-cliente', compact('monitoreo', 'estatus_programacion'));
    }

    public function verMonitoreoCliente($id)
    {
        $programacion = Programacion::query()
            ->whereKey($id)
            ->where('siaf_status', 1)
            ->whereIn('cliente_id', ClienteUsuario::query()
                ->where('users_id', auth()->id())
                ->select('cliente_id'))
            ->firstOrFail();

        $id_programacion = $programacion->id;

        $cliente = Cliente::where('id', $programacion->cliente_id)->get();
        $tarifario = Tarifario::where('id', $programacion->tarifario_id)->get();
        $custodio = Custodio::where('id', $programacion->custodio_id)->get();

        $acompanantes_pro = AcompanantesProgramacion::query()
            ->with('custodio')
            ->where('programacion_id', $id_programacion)
            ->get();

        $transportes = EstadiasProgramacion::query()
            ->where('programacion_id', $id_programacion)
            ->orderBy('id')
            ->get();

        $estadias_info = $transportes->first();
        $puntualidad_info = null;

        if ($estadias_info && !empty($estadias_info->estatus_itinerario)) {
            $puntualidad_info = \App\Models\Programacion\Estatusitinerario::where(
                'id', $estadias_info->estatus_itinerario
            )->first();
        }

        $estatus_programacion = EstatusProgramacion::where('id', $programacion->programacion_estatus_id)->get();
        $incidencias = MonitoreoIncidencias::where( 'programacion_id', $id_programacion)->get();
        $observaciones = ProgramacionObservacion::where('programacion_id', $id_programacion)->get();
        $rolloFotos = RolloFoto::where('programacion_id', $id_programacion)->orderByDesc('id')->get();


        return view('programacion.cliente.info-proestatus-cliente', compact(
            'cliente',
            'tarifario',
            'custodio',
            'programacion',
            'acompanantes_pro',
            'id_programacion',
            'estatus_programacion',
            'incidencias',
            'observaciones',
            'transportes',
            'estadias_info',
            'puntualidad_info',
            'rolloFotos'
        ));
    }



}