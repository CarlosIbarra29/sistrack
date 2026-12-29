<?php
	use Illuminate\Support\Facades\Route;
	use Illuminate\Support\Facades\Http;
	// use App\Http\Controllers\Programacion\RolloFotoController;

	// P R O G R A M A C I O N
	Route::get('/listado-programacion', [App\Http\Controllers\Programacion\ProgramacionController::class, 'listadodoprogramacion'])->name('programacion.listadoprogramacion');
	Route::post('/programacion-datatable', [App\Http\Controllers\Programacion\ProgramacionController::class, 'programaciondatatable'])->name('programacion.programaciondatatable');
	Route::get('/nueva-programacion', [App\Http\Controllers\Programacion\ProgramacionController::class, 'nuevaprogramacion'])->name('programacion.nuevaprogramacion');
	Route::post('/obtener-tarifas', [App\Http\Controllers\Programacion\ProgramacionController::class, 'obtenertarifas'])->name('programacion.obtenertarifas');
	Route::post('/guardar-programacion', [App\Http\Controllers\Programacion\ProgramacionController::class, 'guardarprogramacion'])->name('programacion.guardarprogramacion'); 
	Route::get('/editar-programacion/{id}', [App\Http\Controllers\Programacion\ProgramacionController::class, 'editarprogramacion'])->name('programacion.editarprogramacion');
	Route::post('/eliminar-custodio-programacion', [App\Http\Controllers\Programacion\ProgramacionController::class, 'eliminarcustodioprogramacion'])->name('programacion.eliminarcustodioprogramacion');
	Route::post('/modificar-programacion', [App\Http\Controllers\Programacion\ProgramacionController::class, 'modificarprogramacion'])->name('programacion.modificarprogramacion');
	Route::post('/desactivar-programacion', [App\Http\Controllers\Programacion\ProgramacionController::class, 'deasactivarprogramacion'])->name('programacion.deasactivarprogramacion');
	Route::get('/catalogo-programacion-inactivos', [App\Http\Controllers\Programacion\ProgramacionController::class, 'programacioninactivas'])->name('programacion.programacioninactivas');
	Route::post('/activar-programacion', [App\Http\Controllers\Programacion\ProgramacionController::class, 'activarprogramacion'])->name('programacion.activarprogramacion');
	Route::get('/ver-programacion/{id}', [App\Http\Controllers\Programacion\ProgramacionController::class, 'verprogramacion'])->name('programacion.verprogramacion');
	Route::post('/update-monitoreo-ajax', [App\Http\Controllers\Programacion\ProgramacionController::class, 'updatemonitoreoajax'])->name('programacion.updatemonitoreoajax');
	Route::post('/guardar-observacion', [App\Http\Controllers\Programacion\ProgramacionController::class, 'guardarobservacion'])->name('programacion.guardarobservacion');
	Route::post('/eliminar-observacion-programacion', [App\Http\Controllers\Programacion\ProgramacionController::class, 'eliminarobservacion'])->name('programacion.eliminarobservacion'); 
	Route::post('/editar-observacion-programacion', [App\Http\Controllers\Programacion\ProgramacionController::class, 'editarobservacion'])->name('programacion.editarobservacion'); 

	// TEMPORAL SE QUITA ARA HACER BIEN EL PROCESO NO EST APUNTANDO A NINGUN CONTROLLER
	Route::get('/nuevo-servicio', [App\Http\Controllers\Programacion\ProgramacionClienteController::class, 'nuevoservicio'])->name('procli.nuevoservicio');
	Route::post('/guardar-servicio-cliente', [App\Http\Controllers\Programacion\ProgramacionClienteController::class, 'guardarserviciocliente'])->name('procli.guardarserviciocliente');
	Route::get('/lista-servicios-cliente', [App\Http\Controllers\Programacion\ProgramacionClienteController::class, 'listaservicios'])->name('procli.listaservicios');
	Route::get('/ver-servicio-cliente/{id}', [App\Http\Controllers\Programacion\ProgramacionClienteController::class, 'verservicio'])->name('procli.verservicio');
	Route::get('/complementar-servicio-cliente/{id}', [App\Http\Controllers\Programacion\ProgramacionClienteController::class, 'complementarservicio'])->name('procli.complementarservicio');
	Route::post('/complementar-servicio', [App\Http\Controllers\Programacion\ProgramacionClienteController::class, 'addcomplementarservicio'])->name('procli.addcomplementarservicio');
	Route::get('/editar-servicio-cliente/{id}', [App\Http\Controllers\Programacion\ProgramacionClienteController::class, 'editarservicio'])->name('procli.editarservicio');
	Route::post('/editar-atendida', [App\Http\Controllers\Programacion\ProgramacionClienteController::class, 'editaratendida'])->name('procli.editaratendida');


	//PROGRAMACION PARA CLIENTES
	
	// LISTA DE MONITOREO PARA CLIENTES - SOLO CONSULTA
	Route::get('/lista-monitoreo-cliente',[App\Http\Controllers\Programacion\ProgramacionClienteController::class,'listadoMonitoreoCliente'])->name('procliadm.nprogramacioncliente');

	Route::get('/ver-monitoreo-cliente/{id}', [App\Http\Controllers\Programacion\ProgramacionClienteController::class, 'verMonitoreoCliente'])->name('procliadm.vermonitoreocliente');

	//GUARDAR PROGRAMACION DESDE MISMA PAGINA
	Route::post('/guardar-programacionnew', [App\Http\Controllers\Programacion\ProgramacionController::class, 'guardarprogramacionnew'])->name('programacion.guardarprogramacionnew'); 

	// M O N I T O R E O
	Route::get('/listado-monitoreo', [App\Http\Controllers\Programacion\MonitoreoController::class, 'listadomonitoreo'])->name('monitoreo.listamonitoreo');
	Route::get('/listado-monitoreo-finalizado',[App\Http\Controllers\Programacion\MonitoreoController::class, 'listadomonitoreofinalizado'])->name('monitoreo.listamonitoreofinalizado');
	Route::post('/monitoreo-datatable', [App\Http\Controllers\Programacion\MonitoreoController::class, 'monitoreodatatable'])->name('monitoreo.monitoreodatatable');	
	Route::get('/modulo-estadias/{id}', [App\Http\Controllers\Programacion\MonitoreoController::class, 'moduloestadias'])->name('monitoreo.moduloestadias');
	Route::post('/guardar-estadia', [App\Http\Controllers\Programacion\MonitoreoController::class, 'guardarestadia'])->name('monitoreo.guardarestadia'); 
	Route::get('/info-estatuspro/{id}', [App\Http\Controllers\Programacion\MonitoreoController::class, 'infoestatuspro'])->name('monitoreo.verprogramacionmon');
	Route::post('/update-estatus', [App\Http\Controllers\Programacion\MonitoreoController::class, 'updateestatus'])->name('monitoreo.updateestatus');
	Route::post('/update-estatus-ajax', [App\Http\Controllers\Programacion\MonitoreoController::class, 'updateestatusajax'])->name('monitoreo.updateestatusajax');
	Route::post('/update-fecha-estadias-ajax',[App\Http\Controllers\Programacion\MonitoreoController::class, 'updatefechaestadiasajax'])->name('monitoreo.updatefechaestadiasajax');
	Route::post('/update-itinerario-ajax',[App\Http\Controllers\Programacion\MonitoreoController::class, 'updateitinerarioajax'])->name('monitoreo.updateitinerarioajax');
	Route::post('/guardar-incidencia', [App\Http\Controllers\Programacion\MonitoreoController::class, 'guardarincidencia'])->name('monitoreo.guardarincidencia'); 
	Route::get('/incidencia-fotografia/{id}',[App\Http\Controllers\Programacion\MonitoreoController::class, 'fotografiaIncidencia'])->middleware(['auth', 'signed'])->name('monitoreo.fotografiaincidencia');

	// REPORTE DEL SERVICIO
	Route::get('/reporte-servicio/{id}',[App\Http\Controllers\Programacion\ReporteServicioController::class, 'generar'])->middleware(['auth', 'signed'])->name('monitoreo.reporteservicio');

	// ROLLO FOTOGRÁFICO
	Route::post('/rollo-fotografico/{id_programacion}/guardar',[App\Http\Controllers\Programacion\RolloFotoController::class, 'guardar'])->middleware(['auth', 'signed'])->name('monitoreo.rollo.guardar');
	Route::post('/rollo-fotografico/{id_programacion}/editar/{id_foto}',[App\Http\Controllers\Programacion\RolloFotoController::class, 'editar'])->middleware(['auth', 'signed'])->name('monitoreo.rollo.editar');
	Route::post('/rollo-fotografico/{id_programacion}/eliminar/{id_foto}',[App\Http\Controllers\Programacion\RolloFotoController::class, 'eliminar'])->middleware(['auth', 'signed'])->name('monitoreo.rollo.eliminar');
	Route::get('/rollo-fotografico/{id_programacion}/ver/{id_foto}',[App\Http\Controllers\Programacion\RolloFotoController::class, 'ver'])->middleware(['auth', 'signed'])->name('monitoreo.rollo.ver');
	
	// C O N T R O L  D E  S E R V I C I O 

	Route::get('/control-servicios', [App\Http\Controllers\Programacion\ControlServiciosController::class, 'listcontrolservicios'])->name('controlserv.listcontrolservicios');
	Route::get('/editar-control-servicios/{id}', [App\Http\Controllers\Programacion\ControlServiciosController::class, 'editarcontrolservicios'])->name('controlserv.editarcontrolservicios');
	Route::post('/guardar-control', [App\Http\Controllers\Programacion\ControlServiciosController::class, 'guardarcontrol'])->name('controlserv.guardarcontrol');
	Route::post('/edit-control', [App\Http\Controllers\Programacion\ControlServiciosController::class, 'editcontrol'])->name('controlserv.editcontrol');