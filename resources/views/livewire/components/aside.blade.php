@php
    $dashboard = ['nombre' => 'Dashboard', 'icon' => 'bi bi-bar-chart-fill', 'route' => 'dashboard'];

    $isAdmin = true;
    $isModule = true;

    $estiloA = 'w-full p-4 flex items-center justify-start gap-6 text-xl md:text-base 2xl:text-xl border-b border-slate-600 hover:bg-slate-600';
    $estiloSpan = 'bg-slate-800 pl-2 uppercase font-semibold text-sm opacity-70';
@endphp

<aside class="bg-slate-700 text-white @if($isToggleAside) grid @else hidden @endif xl:grid grid-rows-10 h-screen absolute left-0 top-0 w-full xl:static z-10 text-nowrap overflow-auto">
    <div class="flex justify-around xl:justify-center items-center gap-2 p-2">
        @if ($logoApp)
        <div class="w-12">
            <img src="{{$logoApp}}" alt="">
        </div>
        @endif
        <h1 class="font-semibold text-xl md:text-base 2xl:text-xl">{{$nameApp ?? "System"}}</h1>

        <button 
        wire:click="toggleAside"
        class="font-bold text-xl text-white border p-2 rounded xl:hidden">
            <i class="bi bi-x-lg"></i>
        </button>
    </div> 

    {{-- <button class="w-full px-2 py-4 flex items-center justify-center gap-4 text-xl border-y border-slate-600 hover:bg-slate-600">
        <i class="bi bi-list"></i>
    </button> --}}

    <div class="row-span-6 flex flex-col overflow-auto">
        <span class="{{$estiloSpan}}">Gráficos</span>

        <a 
            href="{{ route($dashboard['route']) }}" 
            class="{{$estiloA}}"
        >
            <i class="{{$dashboard['icon']}}"></i>
            <span>{{$dashboard['nombre']}}</span>
        </a>

        @foreach ($permisos as $key => $permiso)
            @php
                $isRolePermission = $permiso->id_rol_permission == $idRoles[0] && !$permiso->id_user_permission;
                $isUserPermission = $idRoles[1] && $permiso->id_user_permission;
            @endphp
        
            @if ($isRolePermission || $isUserPermission)
                @if ($permiso->module->type_module == 'admin')
                    @if ($isAdmin)
                        <span class="{{$estiloSpan}}">Administración</span>
                        {{$isAdmin = false}}
                    @endif
    
                    <a 
                        href="{{ route($permiso->module->route_module) }}" 
                        class="{{$estiloA}}"
                    >
                        <i class="{{ $permiso->module->icon_module }}"></i>
                        <span>{{ $permiso->module->name_module }}</span>
                    </a>
                @endif
    
                @if ($permiso->module->type_module == 'modulo')
                    @if ($isModule)
                        <span class="{{$estiloSpan}}">Módulos</span>
                        {{$isModule = false}}
                    @endif
    
                    <a 
                        href="{{ route($permiso->module->route_module) }}" 
                        class="{{$estiloA}}"
                    >
                        <i class="{{ $permiso->module->icon_module }}"></i>
                        <span>{{ $permiso->module->name_module }}</span>
                    </a>
                @endif
            @endif
        @endforeach
    </div>

    <div class="row-span-3 flex flex-col overflow-auto">
        <span class="{{$estiloSpan}}">General</span>

        @foreach ($opciones as $key => $opcion)
            @if ($opcion[3] == 'a')
                <a 
                    href="{{route('profile')}}"
                    wire:key='{{$key}}'
                    class="{{$estiloA}}"
                >
                    <i class="{{$opcion[1]}}"></i>
                    {{$opcion[0]}}
                </a>
            @elseif ($opcion[3] == 'button')
                <button 
                    x-on:click="show = ! show"
                    wire:key='{{$key}}'
                    wire:click="{{$opcion[2]}}"
                    class="{{$estiloA}}"
                >
                    <i class="{{$opcion[1]}}"></i>
                    {{$opcion[0]}}
                </button>
            @endif
        @endforeach
    </div>

    @if ($isOpenForm)
        @livewire('components.form', compact('encabezado_x_campos','modelo','editingId','numColumnasForm','anchoForm','isConfig'))
    @endif
</aside>