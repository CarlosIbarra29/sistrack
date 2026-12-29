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

use App\Models\User;
use App\Models\Rol;
use App\Models\RolPermiso;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class ProgramacionController extends Controller
{
    protected $folio;
    public function __construct(Folio $folio)
    {
        $this->middleware('auth');
        $this->folio = $folio;
    }

    public function listadodoprogramacion()
    {
        $data = Cliente::where('siaf_status', 1)->get();
        $tarifario = Tarifario::where('siaf_status', 1)->get();
        $estatus_monitoreo = MonitoreoProgramacion::get();
        $cliente = Cliente::where('siaf_status', 1)->get();
        $custodio = Custodio::where('siaf_status', 1)->get();

        $estatus_programacion_data = EstatusProgramacion::where('estatus_activo', 1)
                    ->where('estatus_pgr', 1)
                    ->get();
        //tipo de documentos en formato json
        $cadenaTipoDocumento = "";
        foreach($custodio as $documento){
            $cadenaTipoDocumento .= '"'.$documento->id.'":"'.$documento->nombre_custodio. " ".$documento->ap_paterno. " ". $documento->ap_materno.'",';
        }
        $cadenaTipoDocumento = '{'.rtrim($cadenaTipoDocumento, ',').'}';

        $programcion = Programacion::select('programacion.id','programacion.folio','programacion.tipo_servicio','pe.estatus_programacion','cli.nombre_cliente','programacion.dom_origen','programacion.dom_destino','programacion.fecha_servicio','programacion.programacion_estatus_id','programacion.op_monitoreo_id','programacion.custodio_id','programacion.folio_interno','programacion.estatus_custodio','programacion.armado_servicio','programacion.custodio_emergente')
        ->with(['custodio','acompanantesProgramacion.custodio'])
        ->leftJoin('programacion_estatus as pe','pe.id','=','programacion.programacion_estatus_id')
        ->leftJoin('cliente as cli','cli.id','=','programacion.cliente_id')
        ->where('programacion.siaf_status', 1)
        ->whereNotIn('programacion.programacion_estatus_id', [6, 7, 10,13])
        ->orderByDesc('programacion.estatus_custodio')
        ->orderBy('programacion.fecha_servicio', 'asc')
        ->orderBy('programacion.id', 'asc')
        ->get();


        return view('programacion.listado-programacion', compact('data', 'programcion', 'estatus_monitoreo','cliente','custodio','cadenaTipoDocumento','estatus_programacion_data'));
    }

    public function programaciondatatable(Request $request)
    {
        $user = User::where('id', auth()->user()->id)->first();
        $permisos = RolPermiso::where('role_id', $user->role)->get();
        $permiso_array = array();
        foreach ($permisos as $key => $value) {
            $permiso_array[] = $value->permission_id;
        }

        $draw = $request->get('draw');
        $start = $request->get("start");
        $rowperpage = $request->get("length"); // Rows display per page

        $columnIndex_arr = $request->get('order');
        $columnName_arr = $request->get('columns');
        $search_arr = $request->get('search');
        $searchValue = $search_arr['value']; // Search value

        // Total records
        $totalRecords = Programacion::select('count(*) as allcount')->count();
        $totalRecordswithFilter = Programacion::select('count(*) as allcount')->where('id', 'like', '%' .$searchValue . '%')->count();

        /* Getting the first element of the array. */
        $order_arr = $columnIndex_arr[0];

        /* Getting the column index of the column that is being sorted. */
        $order_column_index = $order_arr['column'];

        /* Getting the direction of the sort. */
        $order_dir = $order_arr['dir'];

        /* Getting the column name from the array of columns. */
        $order_column_name = $columnName_arr[$order_column_index]['data'];
        $order_column_dir = $order_dir;

        $order_column_dir = $order_column_dir == 'asc' ? 'asc' : 'desc';


        // Fetch records

        $records = Programacion::select('programacion.id','programacion.folio', 'programacion.tipo_servicio', 'pe.estatus_programacion', 'cli.nombre_cliente', 'programacion.dom_origen', 'programacion.dom_destino', 'programacion.fecha_servicio')
            ->leftjoin("programacion_estatus as pe","pe.id","programacion.programacion_estatus_id")
            ->leftjoin("cliente as cli","cli.id","programacion.cliente_id")
            ->where('programacion.siaf_status', 1)
            ->orderBy($order_column_name, $order_column_dir)
            ->skip($start)
            ->take($rowperpage)
            ->get();

        $valor = "No";   
        // Bandera para varlidar si no hay filtros   $valor = "No";
        foreach ($columnName_arr as $indice => $columna){
            if($columna['data']=='name'){
                if (!empty($columna['search']['value'])){
                    $valor = trim($columna['search']['value']);

                    $records = Programacion::select('programacion.id','programacion.folio', 'programacion.tipo_servicio', 'pe.estatus_programacion', 'cli.nombre_cliente', 'programacion.dom_origen', 'programacion.dom_destino', 'programacion.fecha_servicio')
                    ->leftjoin("programacion_estatus as pe","pe.id","programacion.programacion_estatus_id")
                    ->leftjoin("cliente as cli","cli.id","programacion.cliente_id")
                    ->where('programacion.siaf_status', 1)
                    ->where("programacion.cliente_id", $valor)
                    ->orderBy($order_column_name, $order_column_dir)
                    ->skip($start)
                    ->take($rowperpage)
                    ->get();
                }
            }
        }

        if($valor == "No"){
            $records = Programacion::select('programacion.id','programacion.folio', 'programacion.tipo_servicio', 'pe.estatus_programacion', 'cli.nombre_cliente', 'programacion.dom_origen', 'programacion.dom_destino', 'programacion.fecha_servicio')
            ->leftjoin("programacion_estatus as pe","pe.id","programacion.programacion_estatus_id")
            ->leftjoin("cliente as cli","cli.id","programacion.cliente_id")
            ->where('programacion.siaf_status', 1)
            ->orderBy($order_column_name, $order_column_dir)
            ->skip($start)
            ->take($rowperpage)
            ->get();
        }else{
            $totalRecords = count($records);
            $totalRecordswithFilter = count($records);          
        }

        $data_arr = array();
        $pro="";
        foreach($records as $record){

            $data_arr[] = array(
                "id" => $record->id,
                "folio" => $record->folio,
                "tipo_servicio" => $record->tipo_servicio,
                "estatus_programacion" => $record->estatus_programacion,
                "nombre_cliente" => $record->nombre_cliente,
                "dom_origen" => $record->dom_origen,
                "dom_destino" => $record->dom_destino,
                "fecha_servicio" => $record->fecha_servicio,
                'acciones'=>null,
            );
        }

        $response = array(
           "draw" => intval($draw),
           "iTotalRecords" => $totalRecords,
           "iTotalDisplayRecords" => $totalRecordswithFilter,
           "aaData" => $data_arr
        );

        return response()->json($response);
    }

    public function nuevaprogramacion()
    {
        $cliente = Cliente::where('siaf_status', 1)->get();
        $tarifario = Tarifario::where('siaf_status', 1)->get();
        $custodio = Custodio::where('siaf_status', 1)->get();


        //tipo de documentos en formato json
        $cadenaTipoDocumento = "";
        foreach($custodio as $documento){
            $cadenaTipoDocumento .= '"'.$documento->id.'":"'.$documento->nombre_custodio. " ".$documento->ap_paterno. " ". $documento->ap_materno.'",';
        }
        $cadenaTipoDocumento = '{'.rtrim($cadenaTipoDocumento, ',').'}';


        return view('programacion.agregar-programacion', compact('cliente', 'tarifario', 'custodio', 'cadenaTipoDocumento'));
    }

    public function obtenertarifas(Request $request)
    {
        $tarifas = Tarifario::where('siaf_status', 1)->where('cliente_id', $request->id)->get();
        $cadena_tarifa = "";
        foreach ($tarifas as $tar) {
            $cadena_tarifa .= '"' . $tar->id . '":"' ."Origen: ". $tar->origen."- Destino: ".$tar->destino . '",';
        }
        $cadena_tarifa = '{' . rtrim($cadena_tarifa, ',') . '}';
        return response()->json(['success' => $cadena_tarifa]);
    }

    public function guardarprogramacion(Request $request)
    {
        // dd($request);
        $data = [
            'folio' => $this->folio->getFolioProgramacion(),
            'cliente_id' => $request->cliente_id,
            'tarifario_id' => $request->id_tarifa,
            'custodio_id' => $request->custodio_id,
            'programacion_estatus_id' => 1,
            'tipo_servicio' => $request->tipo_servicio,
            'fecha_servicio' => $request->fecha_hora,
            'acompanantes'=> $request->op_custodios,
            'dom_origen' => $request->dom_origen,
            'dom_destino' => $request->dom_destino,
            'observaciones' => $request->observaciones,
            'op_monitoreo_id' => $request->op_monitoreo_id,

            // Nuevo
            'folio_interno' => $request->folio_interno,
            'linea_transportista' => $request->linea_transportista,
            'armado_servicio' => $request->armado_servicio,
            
            'estatus_viaje_id' => 1,
            'siaf_status' =>1,
            'created_at' =>date('Y-m-d H:i:s'),
            'updated_at' =>date('Y-m-d H:i:s'),
            'iduserCreated' =>auth()->user()->id,
            'iduserUpdated' =>auth()->user()->id,
        ];

        $id_programacion= Programacion::insertGetId($data);

        $colIdDocumento = $request->id_documento;
        if($request->op_custodios == 0){
            foreach($request->id_documento as $indice => $archivo)
            {
                $data = [
                    'programacion_id' => $id_programacion,
                    'custodio_id' =>$colIdDocumento[$indice],
                    'created_at' =>date('Y-m-d H:i:s'),
                    'updated_at' =>date('Y-m-d H:i:s')
                ];

                AcompanantesProgramacion::insert($data);
            }
        }

        // $colIdDocumento = $request->id_documento;
        // if($request->op_custodios == 0){
        //     {
                

        //     }
        // }


        session()->flash('success', 'La programación se creo correctamente');
        return redirect()->route('programacion.listadoprogramacion');

    }

    // public function guardarprogramacionnew(Request $request)
    // {
    //     $data = [
    //         'folio' => $this->folio->getFolioProgramacion(),
    //         'cliente_id' => $request->cliente_id,
    //         'custodio_id' => $request->custodio_id,
    //         'tarifario_id' => 1,
    //         'programacion_estatus_id' => $request->programacion_id,
    //         'tipo_servicio' => $request->tipo_servicio,
    //         'fecha_servicio' => $request->fecha_hora,
    //         'acompanantes'=> $request->op_custodios,
    //         'dom_origen' => $request->dom_origen,
    //         'dom_destino' => $request->dom_destino,
    //         'observaciones' => $request->observaciones,
    //         'armado_servicio' => $request->armado_servicio,
    //         'op_monitoreo_id' => 1,
    //         'estatus_viaje_id' => 1,
    //         'siaf_status' =>1,
    //         'created_at' =>date('Y-m-d H:i:s'),
    //         'updated_at' =>date('Y-m-d H:i:s'),
    //         'iduserCreated' =>auth()->user()->id,
    //         'iduserUpdated' =>auth()->user()->id,
    //     ];

    //     $id_programacion= Programacion::insertGetId($data);


    //     $colIdDocumento = $request->id_documento;
    //     if($request->op_custodios == 0){
    //         foreach($request->id_documento as $indice => $archivo)
    //         {
    //             $data = [
    //                 'programacion_id' => $id_programacion,
    //                 'custodio_id' =>$colIdDocumento[$indice],
    //                 'created_at' =>date('Y-m-d H:i:s'),
    //                 'updated_at' =>date('Y-m-d H:i:s')
    //             ];

    //             AcompanantesProgramacion::insert($data);
    //         }
    //     }

    //     session()->flash('success', 'La programación se creo correctamente');
    //     return redirect()->route('programacion.listadoprogramacion');

    // }

    public function guardarprogramacionnew(Request $request)
    {

        if ((int) $request->custodio_id === 271 && (int) $request->input('copiar_servicio', 0) !== 1) {

            $request->merge([
                'armado_servicio' => 2,
                'op_custodios' => 1,
                'id_documento' => [],
            ]);
        }

        $request->validate([
            'cliente_id' => 'required',
            'nuevo_cliente_razon_social' => 'required_if:cliente_id,0|max:255',
            'fecha_hora' => 'nullable|date',
            'custodio_id' => 'required_unless:copiar_servicio,1',
            'custodio_emergente' => 'required_if:custodio_id,154|nullable|string|max:255',
            'copiar_servicio' => 'nullable|in:0,1',
            'cantidad_servicios' => 'required_if:copiar_servicio,1|nullable|integer|min:2|max:50',
            'programacion_id' => 'required',
            'tipo_servicio' => 'required',
            'armado_servicio' => 'required',
            'dom_origen' => 'required',
            'dom_destino' => 'required',

            // Puede venir vacío
            'folio_interno' => 'nullable|max:255',
        ]);

        try {

            DB::beginTransaction();

            $clienteId = $request->cliente_id;

            $creacionMultiple = (int) $request->input('copiar_servicio', 0) === 1;

            $cantidadServicios = $creacionMultiple ? (int) $request->cantidad_servicios : 1;

            $custodioId = $creacionMultiple ? 153 : $request->custodio_id;

            $sinCustodio = ((int) $custodioId === 153);

            $custodioEmergente = ((int) $custodioId === 154);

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

                'folio' => null,
                'cliente_id' => $clienteId,
                'folio_interno' => $creacionMultiple ? null : ($request->filled('folio_interno') ? trim($request->folio_interno) : null),
                'custodio_id' => $custodioId,
                'estatus_custodio' => $estatusCustodio,
                // 'tarifario_id' => 1,
                'programacion_estatus_id' =>$request->programacion_id,
                'tipo_servicio' =>$request->tipo_servicio,
                'fecha_servicio' => $request->filled('fecha_hora') ? Carbon::parse($request->fecha_hora)->format('Y-m-d H:i:s') : null,
                'acompanantes' => $creacionMultiple ? 1 : ($sinCustodio ? 1 : $request->op_custodios),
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
            
            // Insertamos la programación.
            
            // ======================================================
            // CREACIÓN INDIVIDUAL O MÚLTIPLE DE SERVICIOS
            // ======================================================

            for ($numero = 1; $numero <= $cantidadServicios; $numero++) {

                // Cada servicio recibe su propio folio SISP.
                $data['folio'] = $this->folio->getFolioProgramacion();

                // Insertamos una programación independiente.
                $id_programacion = Programacion::insertGetId($data);

                // ==================================================
                // ACOMPAÑANTES
                // Solo se registran en el modo individual.
                // ==================================================

                if (!$creacionMultiple && !$sinCustodio && (int) $request->op_custodios === 0 && !empty($request->id_documento)) {

                    $colIdDocumento = $request->id_documento;

                    foreach ($colIdDocumento as $indice => $custodioIdAcompanante) {

                        $dataAcompanante = [
                            'programacion_id' => $id_programacion,
                            'custodio_id' => $custodioIdAcompanante,
                            'created_at' => date('Y-m-d H:i:s'),
                            'updated_at' => date('Y-m-d H:i:s'),
                        ];

                        AcompanantesProgramacion::insert($dataAcompanante);
                    }
                }
            }

            DB::commit();

            if ($creacionMultiple) {
                session()->flash('success','Se crearon correctamente ' . $cantidadServicios . ' servicios.');
            } else {
                session()->flash('success','La programación se creó correctamente.');
            }

            return redirect()->route('programacion.listadoprogramacion');


        } catch (\Exception $e) {

            DB::rollBack();

            \Log::error('Error al crear programación: ' . $e->getMessage());

            return redirect()->back()
                ->withInput()
                ->with(
                    'error',
                    'Ocurrió un error al crear la programación.'
                );
        }
    }

    public function editarprogramacion($id_programacion)
    {
        $cliente = Cliente::where('siaf_status', 1)->get();
        // $tarifario = Tarifario::where('siaf_status', 1)->get();
        $custodio = Custodio::where('siaf_status', 1)->get();
        $programacion = Programacion::where('id', $id_programacion)->first();
        $acompanantes_pro = AcompanantesProgramacion::where('programacion_id', $id_programacion)->get();
        $estatus_programacion_data = EstatusProgramacion::where('estatus_activo', 1)->get();
        //tipo de documentos en formato json
        $cadenaTipoDocumento = "";
        foreach($custodio as $documento){
            $cadenaTipoDocumento .= '"'.$documento->id.'":"'.$documento->nombre_custodio. " ".$documento->ap_paterno. " ". $documento->ap_materno.'",';
        }
        $cadenaTipoDocumento = '{'.rtrim($cadenaTipoDocumento, ',').'}';


        // return view('programacion.editar-programacion', compact('cliente', 'tarifario', 'custodio', 'cadenaTipoDocumento', 'programacion', 'acompanantes_pro', 'id_programacion','estatus_programacion_data')); 

        return view('programacion.editar-programacion', compact('cliente', 'custodio', 'cadenaTipoDocumento', 'programacion', 'acompanantes_pro', 'id_programacion','estatus_programacion_data'));       
    }

    public function eliminarcustodioprogramacion(Request $request)
    {
        $doc = AcompanantesProgramacion::findOrFail($request->id);
        $estatus = true;
        if ($doc){

            AcompanantesProgramacion::where('id', $request->id)->delete();
        }else{
            $estatus = false;
        }

        return response()->json([
            'estatus' => $estatus,
        ]);       
    }

    public function modificarprogramacion(Request $request)
    {   

        if ((int) $request->custodio_id === 271) {

            $request->merge([
                'armado_servicio' => 2,
                'op_custodios' => 1,
                'id_documento' => [],
            ]);
        }

        $request->validate([
            'cliente_id' => 'required',
            'fecha_hora' => 'nullable|date',
            'custodio_id' => 'required',
            'custodio_emergente' => 'required_if:custodio_id,154|nullable|string|max:255',
            'tipo_servicio' => 'required',
            'armado_servicio' => 'required',
            'dom_origen' => 'required',
            'dom_destino' => 'required',
            'programacion_id' => 'required',
            'folio_interno' => 'nullable|max:255',
        ]);

        $sinCustodio = ((int) $request->custodio_id === 153);
        $custodioEmergente = ((int) $request->custodio_id === 154);

        if ($sinCustodio) {
            $estatusCustodio = 1;
        } elseif ($custodioEmergente) {
            $estatusCustodio = -1;
        } else {
            $estatusCustodio = 0;
        }

        try {

            DB::beginTransaction();

            $data = [
                'cliente_id' => $request->cliente_id,
                'programacion_estatus_id' => $request->programacion_id,
                // 'tarifario_id' => $request->id_tarifa,
                'tarifario_id' => null,
                'custodio_id' => $request->custodio_id,
                'estatus_custodio' => $estatusCustodio,
                'tipo_servicio' => $request->tipo_servicio,
                'fecha_servicio' => $request->filled('fecha_hora') ? Carbon::parse($request->fecha_hora)->format('Y-m-d H:i:s') : null,
                'acompanantes' => $sinCustodio ? 1 : $request->op_custodios,
                'dom_origen' => $request->dom_origen,
                'dom_destino' => $request->dom_destino,
                'observaciones' => $request->observaciones,
                // 'op_monitoreo_id' => $request->op_monitoreo_id,

                // Nuevo
                'folio_interno' => $request->filled('folio_interno') ? trim($request->folio_interno) : null,
                // 'linea_transportista' => $request->linea_transportista,
                'armado_servicio' => $request->armado_servicio,
                'custodio_emergente' => $custodioEmergente ? trim($request->custodio_emergente) : null,
                'siaf_status' =>1,
                'updated_at' =>date('Y-m-d H:i:s'),
                'iduserUpdated' =>auth()->user()->id,
            ];

            $programacion = Programacion::findOrFail($request->id_programacion);

            $programacion->update($data);

            if ($sinCustodio || (int) $request->op_custodios === 1) {

                AcompanantesProgramacion::where('programacion_id',$request->id_programacion)->delete();
            }

            if (!$sinCustodio &&(int) $request->op_custodios === 0 &&!empty($request->id_documento)) {

                foreach ($request->id_documento as $custodioId) {

                    $dataAcompanante = [

                        'programacion_id' =>$request->id_programacion,
                        'custodio_id' =>$custodioId,
                        'created_at' =>date('Y-m-d H:i:s'),
                        'updated_at' =>date('Y-m-d H:i:s'),

                    ];

                    AcompanantesProgramacion::insert($dataAcompanante);
                }
            }

            DB::commit();

            session()->flash('success', 'La programación se modifico correctamente');
            return redirect()->route('programacion.listadoprogramacion');

        } catch (\Exception $e) {

            DB::rollBack();

            \Log::error('Error al modificar programación: ' .$e->getMessage());

            return redirect()
                ->back()
                ->withInput()
                ->with('error','Ocurrió un error al modificar la programación.');
        }
    }

    public function deasactivarprogramacion(Request $request)
    {
        $data = [
            'siaf_status' => 2,
            'iduserUpdated' =>auth()->user()->id,
            'updated_at' =>date('Y-m-d H:i:s')
        ];  
        Programacion::where('id', $request->id)->update($data);

        session()->flash('success', 'La programación se desactivo correctamente');
        return redirect()->route('programacion.listadoprogramacion');
    }

    public function programacioninactivas()
    {
        $programacion = Programacion::select('programacion.id','programacion.folio', 'programacion.tipo_servicio', 'pe.estatus_programacion', 'cli.nombre_cliente', 'programacion.dom_origen', 'programacion.dom_destino', 'programacion.fecha_servicio')
            ->leftjoin("programacion_estatus as pe","pe.id","programacion.programacion_estatus_id")
            ->leftjoin("cliente as cli","cli.id","programacion.cliente_id")
            ->where('programacion.siaf_status', 2)
            ->get();      
        // dd($programacion);
        return view('programacion.listado-programacion-inactivas', compact('programacion'));  
    }

    public function activarprogramacion(Request $request)
    {
        $data = [
            'siaf_status' => 1,
            'iduserUpdated' =>auth()->user()->id,
            'updated_at' =>date('Y-m-d H:i:s')
        ];  
        Programacion::where('id', $request->id)->update($data);

        session()->flash('success', 'La programación se activo correctamente');
        return redirect()->route('programacion.programacioninactivas');        
    }

    public function verprogramacion($id_programacion)
    {
        $cliente = Cliente::where('siaf_status', 1)->get();
        $tarifario = Tarifario::where('siaf_status', 1)->get();
        $custodio = Custodio::where('siaf_status', 1)->get();
        $programacion = Programacion::where('id', $id_programacion)->first();
        $acompanantes_pro = AcompanantesProgramacion::where('programacion_id', $id_programacion)->get();
        //tipo de documentos en formato json
        $cadenaTipoDocumento = "";
        foreach($custodio as $documento){
            $cadenaTipoDocumento .= '"'.$documento->id.'":"'.$documento->nombre_custodio. " ".$documento->ap_paterno. " ". $documento->ap_materno.'",';
        }
        $cadenaTipoDocumento = '{'.rtrim($cadenaTipoDocumento, ',').'}';

        $incidencias = MonitoreoIncidencias::where('programacion_id', $id_programacion)->get();
        $observaciones = ProgramacionObservacion::where('programacion_id', $id_programacion)->get();

        return view('programacion.ver-programacion', compact('cliente', 'tarifario', 'custodio', 'cadenaTipoDocumento', 'programacion', 'acompanantes_pro', 'id_programacion', 'incidencias', 'observaciones'));           
    }

    public function updatemonitoreoajax(Request $request)
    {
        $data = [
            'op_monitoreo_id' =>  $request->id,
            'iduserUpdated' =>auth()->user()->id,
            'updated_at' =>date('Y-m-d H:i:s')
        ];

        Programacion::where('id', $request->id_programacio)->update($data);

        return response()->json(['success']);  
    }

    public function guardarobservacion(Request $request)
    {

            $data = [
                'programacion_id' => $request->id,
                'observacion' => $request->observacion,
                'created_at' =>date('Y-m-d H:i:s'),
                'updated_at' =>date('Y-m-d H:i:s'),
                'iduserCreated' =>auth()->user()->id,
                'iduserUpdated' =>auth()->user()->id,
            ];

            ProgramacionObservacion::insert($data);

            session()->flash('success', 'La observación se creo correctamente');
            return redirect()->route('programacion.listadoprogramacion');
    }

    public function eliminarobservacion(Request $request)
    {

            ProgramacionObservacion::where('id', $request->id)->delete();

            session()->flash('success', 'La observación se elimino correctamente');
            return redirect()->route('programacion.verprogramacion', $request->id_programacion);

    }

    public function editarobservacion(Request $request)
    {

        $data = [
            'observacion' => $request->observacion,
            'created_at' =>date('Y-m-d H:i:s'),
            'updated_at' =>date('Y-m-d H:i:s'),
            'iduserCreated' =>auth()->user()->id,
            'iduserUpdated' =>auth()->user()->id,
        ];

        ProgramacionObservacion::where('id', $request->id)->update($data);

            session()->flash('success', 'La observación se edito correctamente');
            return redirect()->route('programacion.verprogramacion', $request->id_programacion);

    }

}