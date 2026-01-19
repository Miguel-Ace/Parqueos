<?php

namespace App\Livewire\Pages\Profile;

use App\Http\Controllers\Services\Service;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\WithFileUploads;
use Jantinnerezo\LivewireAlert\Facades\LivewireAlert;

#[Layout('layouts.app')]
class Profile extends Component
{
    use WithFileUploads;

    public $title = 'Perfil';
    public $photo;
    public $mostrarConsejo = false;

    public $fields = [
        'name' => null,
        'email' => null,
        'password' => null,
        'password_confirmation' => null,
    ];

    public function mount(){
        $this->fields = User::find(Auth::id())->toArray();
        $this->fields['current_password'] = null;
    }

    public function rules(){
        return [
            'fields.name' => 'nullable|string|min:3',
            'fields.email' => 'nullable|email|unique:users,email,' . Auth::id(),
            'fields.password' => 'nullable|min:8',
            'fields.password_confirmation' => 'nullable|min:8',
        ];
    }

    protected $messages = [
        'required' => 'Campo obligatorio.',
        'email' => 'Correo inválido.',
        'unique' => 'Correo en uso.',
        'min' => 'Mínimo 8 dígitos.',
    ];

    public function render()
    {
        $fieldsViews = [
            ['Nombre','name','text'],
            ['Correo','email','email'],
            ['Contraseña Anterior','password_confirmation','password'],
            ['Nueva Contraseña','password','password'],
        ];
        return view('livewire.pages.profile.profile', compact('fieldsViews'));
    }

    public function removePhoto(){
        $this->photo = null;
    }

    public function updatePhoto(Service $service){
        $instaUser = User::find(Auth::id());
        $lugarGuardarArchivo = 'Prueba/PhotoUser';
        $instaUser->logo_user = $service->guardarFtp($lugarGuardarArchivo, $this->photo, 'App\Models\User', 'logo_user', Auth::id());
        $instaUser->save();
        $this->photo = null;
        $this->mostrarConsejo = true;
        LivewireAlert::title('Foto Actualizada Correctamente')->success()->show();
    }

    public function save(){
        $validated = $this->validate();
        
        $instaUser = User::find(Auth::id());

        if (!empty($validated['fields']['password_confirmation']) && !Hash::check($validated['fields']['password_confirmation'], $instaUser->password)) {
            LivewireAlert::title('Contraseña anterior no coincide')->info()->show();
            return;
        }

        $instaUser->fill($validated['fields']);
        $instaUser->save();
        LivewireAlert::title('Actualizado Correctamente')->success()->show();
    }
}
