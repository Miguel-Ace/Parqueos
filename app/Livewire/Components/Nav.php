<?php

namespace App\Livewire\Components;

use App\Http\Controllers\Services\Config\ConfigService;
use App\Livewire\Actions\Logout;
use App\Models\Authorization;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\Attributes\On; 

class Nav extends Component
{
    // Variable de los modales
    public $isOpenForm = false;

    // ID para edición
    public $editingId = null;

    // Indica que es configuración
    public $isConfig = true;

    // --
    public $nameRolUser;
    public $nameUser;
    public $nameApp;
    public $logoApp;
    public $logoUser;
    public $opciones = [];

    protected ConfigService $service;

    public function mount()
    {
        $idAuthorizations = [];
        $rolUser = Auth::user()->roles->first()->id;
        $rolPersonalizado = $rolUser == 2;
        foreach (Authorization::all() as $key => $permiso) {
            $isRolePermission = $permiso->id_rol_permission == $rolUser && !$permiso->id_user_permission;
            $isUserPermission = $rolPersonalizado && $permiso->id_user_permission;

            if ($isRolePermission || $isUserPermission) {
                $idAuthorizations[$key] = $permiso->id;
            }
        }
        session()->put('permisos_habilitados', $idAuthorizations);

        $this->nameRolUser = Auth::user()->roles->first()->name;

        // [0] Nombre del botón, [1] Icono, [2] Método a usar, [3] Etiqueta html
        $this->opciones = [
            ['Perfil','fa-regular fa-address-card','','a'],
            ['Configuración','fa-solid fa-gear','toggleFormConfig','button'],
            ['Cerrar sesión','fa-solid fa-arrow-right-from-bracket','cerrarSesion','button'],
        ];
    }

    public function render(ConfigService $service)
    {
        $this->nameApp = User::first()->nombre_app;
        $this->logoApp = User::first()->logo_app;
        $this->nameUser = Auth::user()->name;
        $this->logoUser = Auth::user()->logo_user;
        $contenidoTabla = $service->contenidoTabla();
        return view('livewire.components.nav', $contenidoTabla);
    }

    public function cerrarSesion(Logout $logout)
    {
        $logout();
        $this->redirect(route('login'));
    }

    #[On('toggleFormConfig')] 
    public function toggleFormConfig(){
        $this->editingId = User::first()->id;
        $this->isOpenForm = !$this->isOpenForm;
    }

    public function toggleAside(){
        $this->dispatch('toggleAside');
    }
}
