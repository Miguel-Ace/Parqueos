@php
    $estiloInputs = "w-full px-3 py-2 border rounded text-black";
    $estiloInputsError = "border-red-500";
@endphp
<div>
    <x-loading-screen />
    
    <div class="flex justify-between p-6 font-semibold">
        <h2 class="text-3xl">{{$title}}</h2>
    </div>

    <div class="grid xl:grid-cols-3 gap-2 px-5">
        <div class="bg-slate-800 p-6 flex flex-col items-center gap-8">
            <div class="w-full bg-slate-600 p-2">
                <h2 class="text-xl uppercase">foto de perfil</h2>
            </div>

            @if ($mostrarConsejo)
            <p>* Si la nueva imagen no se muestra, favor recargar la página</p>
            @endif

            <div class="bg-white rounded w-52 h-52 overflow-hidden relative">
                <img 
                    src="@if ($photo) {{$photo->temporaryUrl()}} @else {{auth()->user()->logo_user}} @endif" 
                    onerror="this.src='{{ asset('img/emptyUser.png') }}'"
                    alt="foto de perfil"
                    class="w-full h-full" 
                >

                @if ($photo) 
                <button wire:click='removePhoto' class="absolute top-0 right-0 bg-slate-600 p-2">
                    <i class="bi bi-eraser-fill"></i>
                </button>
                @endif
            </div>

            <label for="photo" class="bg-slate-600 text-4xl p-2 rounded w-1/5 text-center cursor-pointer">
                <i class="bi bi-plus-square-dotted"></i>
                <input type="file" id="photo" wire:model="photo" hidden>
            </label>

            @if ($photo) 
            <button wire:click='updatePhoto' class="bg-slate-600 text-2xl p-2 rounded w-3/5 text-center cursor-pointer">Confirmar cambio</button>
            @endif
        </div>

        <div class="xl:col-span-2 bg-slate-800 p-6 flex flex-col gap-8">
            <div class="w-full bg-slate-600 p-2">
                <h2 class="text-xl uppercase">Información</h2>
            </div>

            <form wire:submit="save" novalidate>
                <div class="grid md:grid-cols-2 gap-2 py-4 max-h-[70vh] overflow-auto">
                    @foreach ($fieldsViews as $field)
                        <div class="mb-4">
                            <div class="flex justify-between items-center">
                                <label for="{{$field[0]}}" class="block mb-2">{{$field[0]}}: 
                                    @error("fields.$field[1]") <span class="text-red-500">{{$message}}</span> @enderror</label
                                >

                                <div>
                                    <span class="text-sm text-white bg-red-950 px-2 rounded">Opcional</span>
                                    <span class="text-sm text-white border border-white px-2 rounded">{{$field[2]}}</span>
                                </div>
                            </div>

                            <input 
                                wire:model='{{"fields.$field[1]"}}'
                                type="{{$field[2]}}"
                                class="{{$estiloInputs}} @error("fields.$field[1]") {{$estiloInputsError}} @enderror"
                                id="{{$field[0]}}"
                            />
                        </div>
                    @endforeach
                </div>

                <button type="submit" class="w-full bg-slate-600 text-white px-4 py-2 mb-3 rounded hover:bg-slate-700">Guardar</button>
            </form>
        </div>
    </div>
</div>