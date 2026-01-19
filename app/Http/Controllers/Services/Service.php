<?php
namespace App\Http\Controllers\Services;
use App\Models\Authorization;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Service
{
    public function actions($title)
    {
        $actions = [];

        if (!empty(session()->get('permisos_habilitados'))) {
            foreach (session()->get('permisos_habilitados') as $item) {
                $authorization = Authorization::find($item);
    
                if (empty($authorization)) {
                    return [];
                }
    
                if ($authorization->module->name_module == $title) {
                    $actions['create'] = $authorization->create_permission == 1 ? true : false;
                    $actions['edit'] = $authorization->edit_permission == 1 ? true : false;
                }
            }
        }

        return $actions;
    }

    public function guardarFtp($lugarGuardarArchivo, $photo, $modelo = null, $campo = null, $idModelo = null)
    {
        $instaModelo = $modelo::find($idModelo);
        
        if ($photo instanceof TemporaryUploadedFile) {
            // Guardar el documento_dano_terceros en el servidor FTP
            $nombreDocumento = $photo->getClientOriginalName();
            Storage::disk('ftp')->putFileAs($lugarGuardarArchivo, $photo, $nombreDocumento);
    
            // Renombrar
            $rutaGurdarBD = 'https://www.beesys.net/wp-content/uploads/2025/' . $lugarGuardarArchivo . '/' . $nombreDocumento;

            if (!empty($idModelo && isset($instaModelo->$campo))) {
                $ruta = Str::replace("https://www.beesys.net/wp-content/uploads/2025/", "", $instaModelo->$campo);
                Storage::disk('ftp')->delete($ruta);
            }
        }

        return $rutaGurdarBD;
    }

    public function obtenerNombresTamaños($idSize){
        $tamaño = [1 => ['lugares_grandes_parkings','lugares_grandes_ocupados_parkings'], 2 => ['lugares_peques_parkings','lugares_peques_ocupados_parkings'], 3 => ['lugares_motos_parkings','lugares_motos_ocupados_parkings']];
        return $tamaño[$idSize];
    }
}
