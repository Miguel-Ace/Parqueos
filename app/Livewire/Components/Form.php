<?php

namespace App\Livewire\Components;

use App\Http\Controllers\Services\Service;
use App\Mail\NewUser;
use App\Models\Authorization;
use App\Models\Product;
use App\Models\User;
use App\Models\Utility;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Livewire\Attributes\On; 
use Livewire\Component;
use Jantinnerezo\LivewireAlert\Facades\LivewireAlert;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Spatie\Permission\Models\Role;
use Livewire\WithFileUploads;

class Form extends Component
{
    use WithFileUploads;
    
    public $encabezado_x_campos;
    public $fields = [];
    public $modelo;
    public $editingId = null;
    public $numColumnasForm;
    public $anchoForm;
    public $isConfig;
    public $temporaryImage;
    // Modal
    public $modalActive = false;
    public $modalImage = false;
    // Datos del buscador para los select
    public $modalSelect = false;
    public $search;
    public $modelSearch;
    public $campoSearch;
    public $relationSearch;
    public $nameModalSearch;

    public function mount($encabezado_x_campos, $modelo, $editingId = null, $numColumnasForm, $anchoForm, $isConfig = false)
    {
        $this->isConfig = $isConfig;
        $this->encabezado_x_campos = $encabezado_x_campos;
        $this->modelo = $modelo;
        $this->editingId = $editingId;
        $this->numColumnasForm = $numColumnasForm;
        $this->anchoForm = $anchoForm;

        if ($this->editingId) {
            $this->modelo = $this->modelo::find($this->editingId);
            $this->fields = $this->modelo->toArray();
            if (get_class($this->modelo) == 'App\Models\User' && $this->editingId) {
                $this->fields['rol'] = $this->modelo->roles->first()->id;
            }
        }else{
            $this->modelo = new $this->modelo;
            
            foreach ($encabezado_x_campos as $campo) {
                $fieldName = Str::contains($campo[1], '.') ? $campo[3] : $campo[1];
    
                // Inicializamos cada campo en el arreglo
                $this->fields[$fieldName] = $campo[4][0] === 'text' ? null : '';
            }
        }
    }

    public function rules()
    {
        $rules = [];
        foreach ($this->encabezado_x_campos as $campo) {
            $fieldName = Str::contains($campo[1], '.') ? $campo[3]  : $campo[1];
            $isOptional = $campo[2];
            $tipoCampo = $campo[4][0];

            // Reglas base
            $rules["fields.$fieldName"] = $isOptional ? 'nullable' : 'required';

            // Aquí puedes agregar reglas adicionales según el tipo de campo especial
            if ($tipoCampo === 'email') {
                $rules["fields.$fieldName"] .= '|email';
            }

            if ($tipoCampo === 'url') {
                $rules["fields.$fieldName"] .= '|url';
            }
            // Agrega más condiciones según sea necesario
        }
        return $rules;
    }

    protected $messages = [
        'required' => 'Campo obligatorio.',
        'email' => 'Correo inválido.',
        'url' => 'URL inválida.',
    ];

    public function render()
    {        
        return view('livewire.components.form');
    }

    public function save(Service $service){
        $validated = $this->validate();
        // Agregar formulas si lo requiere

        // Modelo Product
        if (get_class($this->modelo) == 'App\Models\Product') {
            $validated['fields']['img_product'] = $validated['fields']['img_product'] ?? User::find($this->editingId)->img_product;
            
            if ($validated['fields']['img_product'] instanceof TemporaryUploadedFile) {
                $lugarGuardarArchivo = 'Prueba/Images';
                $validated['fields']['img_product'] = $service->guardarFtp($lugarGuardarArchivo, $this->fields['img_product'], 'App\Models\Product', 'img_product', $this->editingId ?? null);
            }
        }

        // Modelo Category
        if (get_class($this->modelo) == 'App\Models\Category') {
            $validated['fields']['img_category'] = $validated['fields']['img_category'] ?? User::find($this->editingId)->img_category;
            
            if ($validated['fields']['img_category'] instanceof TemporaryUploadedFile) {
                $lugarGuardarArchivo = 'Prueba/Images';
                $validated['fields']['img_category'] = $service->guardarFtp($lugarGuardarArchivo, $this->fields['img_category'], 'App\Models\Category', 'img_category', $this->editingId ?? null);
            }
        }

        // Modelo User
        $condicionUser = get_class($this->modelo) == 'App\Models\User';
        if ($condicionUser) {
            if (!$this->editingId) {
                $validated['fields']['password'] = Hash::make(12345678);
                $validated['fields']['fecha_desactivacion'] = $validated['fields']['fecha_desactivacion'] == '' ? null : $validated['fields']['fecha_desactivacion'];
            }

            if (isset($this->fields['logo_app'])) {
                $validated['fields']['logo_app'] = $validated['fields']['logo_app'] ?? User::find($this->editingId)->logo_app;
            }
            
            if (isset($this->fields['logo_app']) && $validated['fields']['logo_app'] instanceof TemporaryUploadedFile) {
                $lugarGuardarArchivo = 'Prueba/LogoApp';
                $validated['fields']['logo_app'] = $service->guardarFtp($lugarGuardarArchivo, $this->fields['logo_app'], 'App\Models\User', 'logo_app', $this->editingId ?? null);
            }
        }

        // Guardar el rol de manera diferente
        if (get_class($this->modelo) == 'Spatie\Permission\Models\Role' && !$this->editingId) {
            Role::create([
                'name' => $validated['fields']['name'],
                'guard_name' => 'web'
            ]);
        }else{
            $this->modelo->fill($validated['fields']);
            $this->modelo->save();

            if ($condicionUser && !$this->editingId) {
                $correo = new NewUser($validated['fields']);
                $emails = ['acevedo51198mac@gmail.com'];
                Mail::to($emails)->send($correo);
            }
        }

        LivewireAlert::title($this->editingId ? 'Actualizado Correctamente' : 'Creado Correctamente')->success()->show();

        // Procesos despues de guardar o editar

        if ($condicionUser && !$this->isConfig) {
            // Asignando el rol nuevo
            $rol = Role::find($validated['fields']['rol'])->name;
            $this->modelo->syncRoles($rol);

            // Borrando las autorizaciones personalizadas
            Authorization::where('id_user_permission',$this->modelo->id)->delete();
        }

        // Si es configuración asignar rol superadmin al usuario creado
        if ($this->isConfig && !$this->editingId) {
            $this->modelo->assignRole('superadmin');
            return redirect()->route('login');
        }

        $this->closeForm();
    }
    
    public function closeForm(){
        if ($this->isConfig) {
            $this->dispatch('toggleFormConfig');
        }else{
            $this->dispatch('refreshTable');
            $this->dispatch('toggleForm');
        }
    }

    public function toggleModalSelect($modelSearch = null, $campoSearch = null, $relationSearch = null, $nameModalSearch = null){
        $this->toggleModal();

        if (!empty($modelSearch)) {
            $modeloCompleto = "App\Models\\$modelSearch";
            $this->modelSearch = $modeloCompleto;
            $this->campoSearch = $campoSearch;
            $this->relationSearch = $relationSearch;
            $this->nameModalSearch = $nameModalSearch;
        }

        $this->modalSelect = true;
    }

    #[On('applySelectValue')]
    public function applySelectValue($id){
        $this->fields[$this->relationSearch] = $id;
        $this->toggleModal();
    }

    public function resetField($field){
        $this->fields[$field] = null;
    }
    
    public function toggleModalImage($fieldImageTemporary){
        $this->toggleModal();
        $this->temporaryImage = $this->fields[$fieldImageTemporary]->temporaryUrl();
        $this->modalImage = true;
    }

    #[On('toggleModal')]
    public function toggleModal(){
        $this->modalActive = !$this->modalActive;
        $this->modalSelect = false;
        $this->modalImage = false;
    }
}
