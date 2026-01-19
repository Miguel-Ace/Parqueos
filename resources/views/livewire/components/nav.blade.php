<div>
    <x-loading-screen />
    
    <div class="bg-slate-700 text-white flex justify-between p-2 px-6 font-semibold">
        <div class="flex">
            <button wire:click="toggleAside" class="text-5xl xl:hidden">
                <i class="bi bi-list"></i>
            </button>
        </div>

        <div class="flex items-center gap-2">
            <div>
                <span class="text-lg">{{"($nameRolUser)"}}</span>
                <span>{{ $nameUser }}</span>
            </div>

            @if ($logoUser)
            <div class="rounded-full overflow-hidden">
                <img class="w-12 h-12 bg-white" src="{{$logoUser}}" 
                onerror="this.src='{{ asset('img/emptyUser.png') }}'"
                alt="foto de perfil"
                >
            </div>
            @endif
        </div>
    </div>

    {{-- <header class="w-full bg-slate-700 text-white text-2xl font-semibold py-4 px-6 flex items-center justify-between">
        <div class="flex items-center gap-2">
            @if ($logoApp)
            <div class="w-12">
                <img src="{{$logoApp}}" alt="">
            </div>
            @endif
            <h1>{{$nameApp ?? "System"}}</h1>
        </div> 

        <div class="relative" x-data="{ show: false }">
            <div class="flex gap-2">
                <button x-on:click="show = ! show">
                    <span class="text-lg">{{"($nameRolUser)"}}</span>
                    <span>{{ $nameUser }}</span>
                </button>
    
                @if ($logoUser)
                <div class="rounded-full overflow-hidden">
                    <img class="w-12 h-12 bg-white" src="{{$logoUser}}" 
                    onerror="this.src='{{ asset('img/emptyUser.png') }}'"
                    alt="foto de perfil"
                    >
                </div>
                @endif
            </div>

            <div 
            x-show="show"
            class="absolute right-0 bg-white rounded overflow-hidden mt-4">
                @foreach ($opciones as $key => $opcion)
                    @if ($opcion[3] == 'a')
                        <a 
                            href="{{route('profile')}}"
                            wire:key='{{$key}}'
                            class="text-slate-700 whitespace-nowrap border-b border-slate-300 hover:bg-slate-200 px-4 py-3 flex items-center justify-start gap-4 w-full"
                        >
                            <i class="{{$opcion[1]}}"></i>
                            {{$opcion[0]}}
                        </a>
                    @elseif ($opcion[3] == 'button')
                        <button 
                            x-on:click="show = ! show"
                            wire:key='{{$key}}'
                            wire:click="{{$opcion[2]}}"
                            class="text-slate-700 whitespace-nowrap border-b border-slate-300 hover:bg-slate-200 px-4 py-3 flex items-center justify-start gap-4 w-full"
                        >
                            <i class="{{$opcion[1]}}"></i>
                            {{$opcion[0]}}
                        </button>
                    @endif
                @endforeach
            </div>
        </div>
    </header>

    @if ($isOpenForm)
        @livewire('components.form', compact('encabezado_x_campos','modelo','editingId','numColumnasForm','anchoForm','isConfig'))
    @endif --}}
</div>
