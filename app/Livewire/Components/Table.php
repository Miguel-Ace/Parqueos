<?php

namespace App\Livewire\Components;

use App\Http\Controllers\Services\Service;
use App\Models\Authorization;
use App\Models\User;
use FFI;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use Livewire\Component;
use Livewire\Attributes\On; 
use Livewire\WithPagination;
use Jantinnerezo\LivewireAlert\Facades\LivewireAlert;
use Spatie\Permission\Models\Role;

class Table extends Component
{
    use WithPagination;
    
    public $encabezado_x_campos;
    public $anchoTabla;
    public $modelo;
    public $numPageTabla;
    public $action = [];
    public $fieldsSearch = [];
    public $activeSearch = false;
    public $fieldsRalations = [];

    // Modal
    public $isOpenModalImage = false;
    public $temporaryImage;

    public function mount(Service $service, $encabezado_x_campos, $modelo, $anchoTabla, $numPageTabla, $title = null)
    {
        $this->action = $title ? $service->actions($title) : ['edit' => true];
        $this->modelo = $modelo;
        $this->encabezado_x_campos = $encabezado_x_campos;
        $this->anchoTabla = $anchoTabla;
        $this->numPageTabla = $numPageTabla;
        
        foreach ($encabezado_x_campos as $item) {
            // Agregando los campos para los filtros
            if (Str::contains($item[1], '.')) {
                $this->fieldsSearch[str_replace('.', '-', $item[1])] = null;
            }elseif ($item[4][0] == 'bool') {
                $this->fieldsSearch["$item[1]_boolean"] = null;
            }else{
                $this->fieldsSearch[$item[1]] = null;
            }

            // Validando si algún campo requiere el buscador para luego mostrar en la vista
            if ($item[8]) {
                $this->activeSearch = true;
            }

            // Agregando los nombres de las relaciones por si algún campo depende de otro modelo
            if (Str::contains($item[1], '.')) {
                $this->fieldsRalations[] = Str::before($item[1], '.');
            }
        }
    }

    public function render()
    {
        // Primero construir la consulta
        $query = $this->modelo::query();
        
        // Cargar relaciones
        if (!empty($this->fieldsRalations)) {
            $query->with($this->fieldsRalations);
        }

        // Aplicar búsquedas
        foreach ($this->fieldsSearch as $key => $fieldValue) {
            
            if (Str::contains($key, '-')) {
                $relation = Str::before($key, '-');
                $field = Str::after($key, '-');
                
                $query->when($fieldValue, function($query) use ($fieldValue,$relation,$field) {
                    $query->whereHas($relation, function($consulta) use ($fieldValue,$field) {
                        $consulta->whereRaw("LOWER($field) LIKE ?",['%'.strtolower($fieldValue).'%']);
                    });
                });
            }else{
                $query->when($fieldValue, function($query) use ($key,$fieldValue){
                    if (Str::contains($key, '_boolean')) {
                        $newKey = str_replace('_boolean', '', $key);
                        if ($fieldValue == 'activo') {
                            $query->where($newKey,1);
                        }

                        if ($fieldValue == 'inactivo') {
                            $query->where($newKey,'!=',1);
                        }
                    }else{
                        $query->whereRaw("LOWER($key) LIKE ?",['%'.strtolower($fieldValue).'%']);
                    }
                });
            }
        }

        // Aplicar condiciones específicas del modelo
        if ($this->modelo == "Spatie\Permission\Models\Role") {
            $query->whereNotIn('id',[Role::first()->id,2]);
        }elseif ($this->modelo == "App\Models\User") {
            $query->where('id','!=',1);
        }
        
        // $query->whereHas('office', function($consulta){
        //     $consulta->whereRaw('LOWER(title_office) LIKE ?',['%'.strtolower('lindo').'%']);
        // });
        // $query->when($this->fieldsSearch['office']['title_office'], function($query){
        // });
        

        // FINALMENTE paginar
        $datosTabla = $query->paginate($this->numPageTabla);

        return view('livewire.components.table', compact('datosTabla'));
    }

    #[On('refreshTable')]
    public function refreshTable(){}

    public function openForm($id){
        $this->dispatch('toggleForm', $id);
    }

    public function deleteItem($id, $countDatosTabla){
        if ($this->modelo == 'Spatie\Permission\Models\Role') {
            Authorization::where('id_rol_permission',$id)->delete();
            User::all()->each(function($user) use ($id){
                if ($user->roles->first()->id == $id) {
                    $user->syncRoles('personalizado');
                }
            });
        }

        if ($this->modelo == 'App\Models\User') {
            Authorization::where('id_user_permission',$id)->delete();
            DB::table('model_has_roles')->where('model_id', $id)->delete();
        }

        $this->modelo::destroy($id);

        // Si la paginación no tiene elementos, entonces vuelve a la page #1
        if (count($this->modelo::all()) > 0 && ($countDatosTabla - 1) == 0) {
            $this->resetPage();
        }

        LivewireAlert::title('Eliminado Correctamente')->success()->show();
    }

    public function cambioEstadoBoolean($id, $campo){
        $modelo = $this->modelo::find($id);
        $modelo->$campo = !$modelo->$campo;
        $modelo->save();
        LivewireAlert::title('Actualizado Correctamente')->success()->show();
    }

    #[On('toggleModal')]
    public function toggleModal(){
        $this->isOpenModalImage = false;
    }
    
    public function toggleModalImage($urlImage = null){
        $this->toggleModal();
        $this->temporaryImage = $urlImage;
        $this->isOpenModalImage = true;
    }
}
