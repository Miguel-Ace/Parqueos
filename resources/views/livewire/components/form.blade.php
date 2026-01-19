@php
    $estiloInputs = "w-full px-3 py-2 border rounded";
    $estiloInputsError = "border-red-500";
@endphp

<div class="w-full h-screen fixed bg-black/30 top-0 left-0 flex justify-center items-center backdrop-blur-[.2rem] z-10">
    <x-loading-screen />
    
    <div class="bg-white px-5 rounded shadow-md w-full {{ 'xl:' . $anchoForm }} text-slate-700 font-semibold {{$modalActive ? 'hidden' : ''}}">
        <div class="flex justify-between items-center border-b py-2">
            <h2 class="text-2xl">{{$isConfig ? 'Configuración' : 'Formulario'}} ({{$editingId ? 'Editar' : 'Crear'}})</h2>
    
            @if (!$isConfig || $isConfig && $editingId)
            <button 
            wire:click="closeForm"
            class="font-bold text-xl bg-slate-700 text-white p-2 w-10 h-10 flex justify-center items-center">
                <i class="bi bi-x-lg"></i>
            </button>
            @endif
        </div>

        <form wire:submit="save" novalidate>
            <div class="grid xl:grid-cols-{{ $numColumnasForm }} gap-2 py-4 max-h-[70vh] overflow-auto">
                @foreach ($encabezado_x_campos as $item)
                    @php
                        $fieldName = Str::contains($item[1], '.') ? $item[3] : $item[1];
                        $campoLower = strtolower($item[0]);
                        // Atributos que comparte los imputs y selects
                        $atributosGeneral = [
                            'wire:model' => "fields.$fieldName",
                            'name' => $campoLower,
                            'id' => $campoLower,
                        ]
                    @endphp

                    @if (!$item[7]['form'])
                    <div wire:key="{{ $item[1] }}" class="mb-4">
                        <div class="flex justify-between items-center">
                            <label for="{{ $campoLower }}" class="block mb-2">{{ $item[0] }}: 
                                @error('fields.'.$fieldName) <span class="text-red-500">{{$message}}</span> @enderror</label
                            >

                            <div>
                                @if ($item[2])
                                <span class="text-sm text-white bg-red-950 px-2 rounded">Opcional</span>
                                @endif
                                <span class="text-sm text-slate-700 border border-slate-700 px-2 rounded">{{$item[4][0]}}</span>
                            </div>
                        </div>

                        @if ($item[4][0] == 'select' || $item[4][0] == 'bool')
                            <div class="flex gap-1">
                                <select 
                                    class="{{$estiloInputs}} @error('fields.'.$fieldName) {{$estiloInputsError}}  @enderror"
                                    {{-- Atributos Principales --}}
                                    @foreach ($atributosGeneral as $key => $valor) {{ $key }} = "{{ $valor }}" @endforeach
                                    {{-- Atributos Extras que vienen desde services --}}
                                    @if ($item[6] != '')
                                        @foreach($item[6] as $key => $value) {{ $key }} = "{{ $value }}" @endforeach
                                    @endif
                                >
                                    <option value="" selected disabled>Seleccione una opción</option>
                                    @foreach ($item[5][0] as $option)
                                        <option value="{{ $option['id'] }}">{{ $option[$item[5][1]] }}</option>
                                    @endforeach
                                </select>
    
                                @if ($item[5][2])
                                <button wire:click.prevent="toggleModalSelect('{{$item[5][3]}}','{{$item[5][1]}}','{{$fieldName}}','{{$item[0]}}')" class="font-bold text-xl bg-slate-700 text-white p-2 w-10 h-10 flex justify-center items-center rounded">
                                    <i class="bi bi-search"></i>
                                </button>
                                @endif
                            </div>
                        @elseif ($item[4][0] == 'file')
                            <div class="flex flex-col items-center">
                                @php
                                    $existFile = $fields[$fieldName] instanceof \Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
                                @endphp

                                <div class="grid @if ($existFile) grid-cols-3 gap-1 @endif w-full">
                                    <label for="{{ $campoLower }}" class="{{$estiloInputs}} bg-slate-600 text-3xl text-white text-center cursor-pointer flex justify-center items-center">
                                        <i class="bi bi-plus-square-dotted"></i>
                                        <input 
                                        type="{{ $item[4][0]}}"
                                        {{-- Atributos Principales --}}
                                        @foreach ($atributosGeneral as $key => $valor) {{ $key }} = "{{ $valor }}" @endforeach
                                        {{-- Atributos Extras que vienen desde services --}}
                                        @if ($item[6] != '')
                                            @foreach($item[6] as $key => $value) {{ $key }} = "{{ $value }}" @endforeach
                                        @endif
                                        hidden>
                                    </label>

                                    @if ($existFile)
                                    <button wire:click.prevent='resetField("{{$fieldName}}")' class="bg-red-700 text-white rounded">
                                        <i class="bi bi-eraser-fill"></i>
                                    </button>
                                    @endif

                                    @if ($existFile && $item[4][1] == 'image')
                                    <button 
                                    wire:click.prevent="toggleModalImage('{{$fieldName}}')"
                                    class="flex justify-center bg-slate-400">
                                        <img 
                                            src="{{$fields[$fieldName]->temporaryUrl()}}"
                                            alt="foto de perfil"
                                            class="w-2/5" 
                                        >
                                    </button>
                                    @elseif ($existFile && $item[4][1] == 'document')
                                    <span class="text-nowrap overflow-auto">{{$fields[$fieldName]->getClientOriginalName()}}</span>
                                    @endif
                                </div>
                            </div>
                        @else
                            <input 
                                type="{{ $item[4][0] }}"
                                class="{{$estiloInputs}} @error('fields.'.$fieldName) {{$estiloInputsError}}  @enderror"
                                {{-- Atributos Principales --}}
                                @foreach ($atributosGeneral as $key => $valor) {{ $key }} = "{{ $valor }}" @endforeach
                                {{-- Atributos Extras que vienen desde services --}}
                                @if ($item[6] != '')
                                    @foreach($item[6] as $key => $value) {{ $key }} = "{{ $value }}" @endforeach
                                @endif
                            />
                        @endif
                    </div>
                    @endif
                @endforeach
            </div>
    
            <button type="submit" class="w-full bg-slate-600 text-white px-4 py-2 mb-3 rounded hover:bg-slate-700">{{$editingId ? 'Actualizar' : 'Guardar'}}</button>
        </form>
    </div>

    @if ($modalActive)
        @if ($modalImage)
            @livewire('components.modal.image', compact('temporaryImage'))
        @endif

        @if ($modalSelect)
            @livewire('components.modal.select', compact('modelSearch', 'campoSearch', 'relationSearch', 'nameModalSearch'))
        @endif
    @endif
</div>
