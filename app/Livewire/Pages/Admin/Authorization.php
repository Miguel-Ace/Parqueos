<?php

namespace App\Livewire\Pages\Admin;

use App\Http\Controllers\Services\Admin\AuthorizationService;
use App\Http\Controllers\Services\Service;
use App\Models\Authorization as ModelsAuthorization;
use App\Models\Module;
use App\Models\User;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Spatie\Permission\Models\Role;
use Jantinnerezo\LivewireAlert\Facades\LivewireAlert;

#[Layout('layouts.app')]
class Authorization extends Component
{
    public $title = 'Permisos';
    public $action = [];

    // ID para edición
    public $editingId = null;

    public $assignUser = false;
    public $idRol = '';
    public $idUser = '';
    public $idModule = '';

    protected AuthorizationService $service;

    public function render(AuthorizationService $service, Service $service2)
    {
        $this->action = $service2->actions($this->title);

        $roles = Role::where('id','!=',2)->get();
        $users = User::where('id','!=',User::first()->id)->get();
        $modulos = Module::all();
        $authorizations = [];
        if ($this->idRol && $this->idRol !== 2 ) {
            $authorizations = ModelsAuthorization::orderBy('id_module_permission','asc')->where('id_rol_permission',$this->idRol)->get();
        }
        
        if ($this->idUser) {
            $authorizations = ModelsAuthorization::orderBy('id_module_permission','asc')->where('id_rol_permission',2)->where('id_user_permission',$this->idUser)->get();
        }

        return view('livewire.pages.admin.authorization', compact('roles','users','modulos','authorizations'));
    }

    public function changeAssign() {
        $this->assignUser = !$this->assignUser;
        $this->idRol = '';
        $this->idUser = '';
    }

    public function toggleStatus($id, $campo) {
        $authorization = ModelsAuthorization::find($id);

        if ($campo == 'all_permission') {
            $valor = $authorization->all_permission == 1 ? 0 : 1;
            $authorization->edit_permission = $valor;
            $authorization->create_permission = $valor;
            $authorization->all_permission = $valor;
        }else{
            $authorization->$campo = !$authorization->$campo;
        }

        if ($authorization->edit_permission == 1 && $authorization->create_permission == 1) {
            $authorization->all_permission = 1;
        }else{
            $authorization->all_permission = 0;
        }

        $authorization->save();
        // LivewireAlert::title('Actualizado Correctamente')->success()->show();
    }

    public function deleteItem($id) {
        ModelsAuthorization::destroy($id);
        LivewireAlert::title('Módulo Eliminado')->success()->show();
    }

    public function assign() {
        if (empty($this->idModule)) {
            LivewireAlert::title('Seleccione un Módulo')->info()->show();
            return;
        }

        $authorization = new ModelsAuthorization();

        if ($this->idRol) {
            $isExist = ModelsAuthorization::where('id_rol_permission',$this->idRol)->where('id_module_permission',$this->idModule)->first();
            if (!empty($isExist)) {
                LivewireAlert::title('Módulo ya asignado')->info()->show();
                return;
            }
            $authorization->id_rol_permission = $this->idRol;
        }

        if ($this->idUser) {
            $isExist = ModelsAuthorization::where('id_rol_permission',2)
            ->where('id_user_permission',$this->idUser)
            ->where('id_module_permission',$this->idModule)->first();

            if (!empty($isExist)) {
                LivewireAlert::title('Módulo ya asignado')->info()->show();
                return;
            }
            
            $authorization->id_rol_permission = 2;
            $authorization->id_user_permission = $this->idUser;
            
            User::find($this->idUser)->syncRoles(Role::find(2)->name);
        }
        $authorization->id_module_permission = $this->idModule;
        $authorization->save();

        LivewireAlert::title('Módulo Asignado Correctamente')->success()->show();
    }

    public function assignAll(){
        $modulos = Module::all();
        
        if ($this->idRol) {
            ModelsAuthorization::where('id_rol_permission',$this->idRol)->delete();
            foreach ($modulos as $modulo) {
                $newAuthorization = new ModelsAuthorization();
                $newAuthorization->id_rol_permission = $this->idRol;
                $newAuthorization->id_module_permission = $modulo->id;
                $newAuthorization->save();
            }
        }

        if ($this->idUser) {
            ModelsAuthorization::where('id_rol_permission',2)->where('id_user_permission',$this->idUser)->delete();
            User::find($this->idUser)->syncRoles(Role::find(2)->name);
            foreach ($modulos as $modulo) {
                $newAuthorization = new ModelsAuthorization();
                $newAuthorization->id_rol_permission = 2;
                $newAuthorization->id_user_permission = $this->idUser;
                $newAuthorization->id_module_permission = $modulo->id;
                $newAuthorization->save();
            }
        }

        LivewireAlert::title('Módulos Asignados Correctamente')->success()->show();
    }
}
