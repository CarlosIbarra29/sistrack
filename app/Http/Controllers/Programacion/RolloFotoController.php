<?php

namespace App\Http\Controllers\Programacion;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Models\Programacion\Programacion;
use App\Models\Programacion\RolloFoto;
use App\Models\Cliente\ClienteUsuario;

class RolloFotoController extends Controller
{
    private function autorizarEdicion(Request $request, $id_programacion)
    {
        abort_if((int) auth()->user()->role === 17, 403);
        abort_unless((string) $request->query('usuario') === (string) auth()->id(),403);

        Programacion::whereKey($id_programacion)->where('siaf_status', 1)->firstOrFail();
    }

    private function almacenarFoto($archivo)
    {
        $ruta = $archivo->store('rollo-fotografico', 'local');

        if (!$ruta) {
            throw new \RuntimeException(
                'No fue posible almacenar la fotografía.'
            );
        }

        return $ruta;
    }

    private function borrarArchivo($ruta)
    {
        if (is_string($ruta) && strpos($ruta, 'rollo-fotografico/') === 0) {
            try {
                Storage::disk('local')->delete($ruta);
            } catch (\Throwable $e) {
                report($e);
            }
        }
    }

    private function volver($id_programacion)
    {
        return redirect()->to(
            route('monitoreo.verprogramacionmon', $id_programacion)
            . '#rollo-fotografico'
        );
    }


    // GUARDAR NUEVAS FOTOGRAFÍAS

    public function guardar(Request $request, $id_programacion)
    {
        $this->autorizarEdicion($request, $id_programacion);

        $datos = $request->validateWithBag('rollo', [
            'fotos' => 'required|array|min:1|max:10',
            'fotos.*.fotografia' =>'required|image|mimes:jpg,jpeg,png,webp|max:5120',
            'fotos.*.nombre_foto' => 'required|string|max:255',
        ]);

        $rutas = [];

        try {

            DB::transaction(function () use ($datos,$id_programacion,&$rutas) {

                foreach ($datos['fotos'] as $foto) {

                    $ruta = $this->almacenarFoto($foto['fotografia']);

                    $rutas[] = $ruta;

                    RolloFoto::create([
                        'programacion_id' => $id_programacion,
                        'fotografia' => $ruta,
                        'nombre_foto' => trim($foto['nombre_foto']),
                        'iduserCreated' => auth()->id(),
                        'iduserUpdated' => auth()->id(),
                    ]);
                }
            });

        } catch (\Throwable $e) {

            foreach ($rutas as $ruta) {
                $this->borrarArchivo($ruta);
            }

            report($e);

            return $this->volver($id_programacion)->withInput()
                ->withErrors([
                    'rollo' => 'No fue posible guardar las fotografías.'
                ], 'rollo');
        }

        return $this->volver($id_programacion)
            ->with('success', 'Fotografías guardadas correctamente.');
    }


    // MODIFICAR FOTOGRAFÍA O PIE DE FOTO

    public function editar(Request $request, $id_programacion, $id_foto)
    {
        $this->autorizarEdicion($request, $id_programacion);

        $datos = $request->validateWithBag('rollo', [
            'fotografia' =>'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'nombre_foto' => 'required|string|max:255',
        ]);

        $rutaNueva = null;
        $rutaAnterior = null;

        try {

            if ($request->hasFile('fotografia')) {

                $rutaNueva = $this->almacenarFoto(
                    $request->file('fotografia')
                );
            }

            DB::transaction(function () use ($datos,$id_programacion,$id_foto,$rutaNueva,&$rutaAnterior) {

                $foto = RolloFoto::where('programacion_id', $id_programacion)->lockForUpdate()->findOrFail($id_foto);

                $rutaAnterior = $foto->fotografia;
                $foto->nombre_foto = trim($datos['nombre_foto']);

                if ($rutaNueva) {
                    $foto->fotografia = $rutaNueva;
                }
                $foto->iduserUpdated = auth()->id();
                $foto->save();
            });

        } catch (\Throwable $e) {

            $this->borrarArchivo($rutaNueva);

            report($e);

            return $this->volver($id_programacion)
                ->withErrors(['rollo' => 'No fue posible modificar la fotografía.'], 'rollo');
        }

        if ($rutaNueva) {
            $this->borrarArchivo($rutaAnterior);
        }

        return $this->volver($id_programacion)
            ->with('success', 'Fotografía modificada correctamente.');
    }


    // ELIMINAR FOTOGRAFÍA

    public function eliminar(Request $request, $id_programacion, $id_foto)
    {
        $this->autorizarEdicion($request, $id_programacion);

        $ruta = null;

        try {

            DB::transaction(function () use ($id_programacion,$id_foto,&$ruta) {

                $foto = RolloFoto::where('programacion_id', $id_programacion)->lockForUpdate()->findOrFail($id_foto);
                $ruta = $foto->fotografia;
                $foto->delete();
            });

        } catch (\Throwable $e) {

            report($e);
            return $this->volver($id_programacion)->withErrors(['rollo' => 'No fue posible eliminar la fotografía.'], 'rollo');
        }

        $this->borrarArchivo($ruta);

        return $this->volver($id_programacion)->with('success', 'Fotografía eliminada correctamente.');
    }


    // VISUALIZAR FOTOGRAFÍA

    public function ver(Request $request, $id_programacion, $id_foto)
    {
        abort_unless((string) $request->query('usuario') === (string) auth()->id(),403);

        $servicio = Programacion::whereKey($id_programacion)->where('siaf_status', 1);

        if ( $request->query('vista') === 'cliente' || (int) auth()->user()->role === 17) {

            $servicio->whereIn('cliente_id',
                ClienteUsuario::query()
                    ->where('users_id', auth()->id())
                    ->select('cliente_id')
            );
        }

        $servicio->firstOrFail();

        $foto = RolloFoto::where('programacion_id', $id_programacion)
            ->findOrFail($id_foto);

        $ruta = $foto->fotografia;

        abort_unless(is_string($ruta) &&strpos($ruta, 'rollo-fotografico/') === 0 &&Storage::disk('local')->exists($ruta),404);

        return Storage::disk('local')->response(
            $ruta,
            null,
            [
                'Cache-Control' => 'private, no-store',
                'X-Content-Type-Options' => 'nosniff',
            ]
        );
    }
}