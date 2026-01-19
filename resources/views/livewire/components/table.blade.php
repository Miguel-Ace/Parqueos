@php
    $estiloSearch = 'w-full rounded text-black';
    $estiloTh = 'bg-slate-700 border border-gray-300 px-4 py-2 whitespace-nowrap overflow-auto';
    $estiloTd = 'border border-gray-300 px-4 py-2 whitespace-nowrap overflow-auto text-xl md:text-base 2xl:text-xl text-center';
@endphp

<div class="px-6">
    <x-loading-screen />
    
    @if (count($action) == 0)
    <h2 class="text-4xl font-bold text-center">Módulo bloqueado</h2>
    @else
        @if (count($datosTabla) == 0 && !$activeSearch)
            <h2 class="text-4xl font-bold text-center">Sin regístros</h2>
        @else
        <div class="overflow-auto max-h-[60vh]">
            <table class="table-auto {{$anchoTabla}} border-collapse border border-gray-200">
                <thead class="sticky top-0">
                    @if ($activeSearch)
                    <tr>
                        @if ($action['edit'])
                        <th class="{{ $estiloTh }}">&nbsp;</th>
                        @endif
                        
                        @foreach($encabezado_x_campos as $encabezado)
                            @if (!$encabezado[7]['tabla'])
                                @if ($encabezado[8])
                                    <th wire:key="{{ $encabezado[1] }}" class="{{ $estiloTh }}">
                                        @php
                                            $isBool = $encabezado[4][0] == 'bool';
                                            $encabezado = Str::contains($encabezado[1], '.') ? str_replace('.', '-', $encabezado[1]) : $encabezado[1];
                                        @endphp
                                        @if ($isBool)
                                            <select wire:model.live='{{"fieldsSearch.$encabezado"."_boolean"}}' class="{{ $estiloSearch }}">
                                                <option value="">Vacio</option>
                                                <option value="activo">Activo</option>
                                                <option value="inactivo">Inactivo</option>
                                            </select>
                                        @else
                                            <input wire:model.live='{{"fieldsSearch.$encabezado"}}' type="search" class="{{ $estiloSearch }}">
                                        @endif
                                    </th>   
                                @else
                                    <th class="{{ $estiloTh }}">&nbsp;</th>
                                @endif
                            @endif
                        @endforeach
                    </tr>
                    @endif
                    <tr>
                        @if ($action['edit'])
                        <th class="{{ $estiloTh }}">-</th>
                        @endif

                        @foreach($encabezado_x_campos as $encabezado)
                            @if (!$encabezado[7]['tabla'])
                            <th wire:key="{{ $encabezado[1] }}" class="{{ $estiloTh }}">{{ $encabezado[0] }}</th>
                            @endif
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach ($datosTabla as $dato)
                        <tr wire:key="{{ $dato->id }}" class="hover:bg-slate-600">
                            @if ($action['edit'])
                                <td class="{{ $estiloTd }}">
                                    <button wire:click="openForm({{ $dato->id }})"><i class="bi bi-pencil-fill"></i></button>
                                    <button wire:click="deleteItem({{ $dato->id }},{{count($datosTabla)}})" class="ml-4"><i class="bi bi-trash"></i></button>
                                </td>
                            @endif

                            @foreach ($encabezado_x_campos as $campo)
                                @if (!$campo[7]['tabla'])
                                    <td wire:key="{{ $campo[1] }}" class="{{ $estiloTd }}">
                                        @if(Str::contains($campo[1], '.'))
                                            {{ data_get($dato, $campo[1]) }}
                                        @else
                                            @if ($campo[4][0] === 'bool')
                                                <div class="flex justify-center">
                                                    @if ($action['edit'])
                                                    <button
                                                        wire:click="cambioEstadoBoolean('{{$dato->id}}','{{$campo[1]}}')"
                                                        class="bg-white flex w-20 p-1 rounded-full text-3xl {{ $dato->{$campo[1]} ? 'text-green-900' : 'text-red-900 justify-end'}}">
                                                        <i class="bi bi-circle-fill"></i>
                                                    </button>
                                                    @else
                                                    <span class="bg-white rounded px-2 font-semibold {{ $dato->{$campo[1]} ? 'text-green-900' : 'text-red-900 justify-end'}}">
                                                        {{ $dato->{$campo[1]} ? 'Activo' : 'Inactivo'}}
                                                    </span>
                                                    @endif
                                                </div>
                                            @elseif ($campo[4][0] === 'file')
                                                <div class="flex justify-center">
                                                    @if ($campo[4][1] === 'image')
                                                    <button wire:click="toggleModalImage('{{ $dato->{$campo[1]} }}')">
                                                        <img class="w-20" src="{{ $dato->{$campo[1]} }}" alt="">
                                                    </button>
                                                    @elseif ($campo[4][1] === 'document')
                                                    <a href="{{ $dato->{$campo[1]} }}" class="document" target="blank">
                                                        <i class="bi bi-file-earmark-arrow-down-fill"></i>
                                                    </a>
                                                    @endif
                                                </div>
                                            @else
                                                @if ($campo[1] === 'rol')
                                                {{ $dato->roles->first()->name }}
                                                @else
                                                {{ $dato->{$campo[1]} }}
                                                @endif
                                            @endif
                                        @endif
                                    </td>
                                @endif
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        {{ $datosTabla->links() }}
        @endif
    @endif

    @if ($isOpenModalImage)
        @livewire('components.modal.image', compact('temporaryImage'))
    @endif
</div>
