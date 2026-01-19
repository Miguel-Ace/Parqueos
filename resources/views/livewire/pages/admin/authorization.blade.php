<div>
    <x-loading-screen />
    
    <div class="flex justify-between p-6 font-semibold">
        <h2 class="text-3xl">{{$title}}</h2>
    </div>

    <div class="grid xl:grid-cols-2 gap-2 px-5">
        <div class="bg-slate-800 p-6 flex flex-col gap-8">
            <div class="flex justify-between">
                <button 
                    wire:click='changeAssign'
                    class="bg-slate-600 font-semibold p-2 text-xl rounded border"
                >
                    Cambiar a {{$assignUser ? 'rol' : 'usuario'}}
                </button>

                <div class="text-2xl">
                    <i class="{{$assignUser ? 'bi bi-person-fill' : 'bi bi-rulers'}}"></i>
                </div>
            </div>

            
            @if ($assignUser)
                <div class="flex flex-col gap-4">
                    <label for="user" class="text-2xl font-semibold">Seleccione Usuario</label>
                    <select 
                        wire:model.live='idUser'
                        class="w-full px-3 py-2 border rounded text-black text-2xl"
                        name="user" 
                        id="user"
                    >
                        <option value="" disabled selected>Seleccionar</option>
                        @foreach ($users as $item)
                        <option wire:key='{{$item->id}}' value="{{$item->id}}">{{$item->name}}</option>
                        @endforeach
                    </select>
                </div>
            @else
                <div class="flex flex-col gap-4">
                    <label for="rol" class="text-2xl font-semibold">Seleccione Rol</label>
                    <select 
                        wire:model.live='idRol'
                        class="w-full px-3 py-2 border rounded text-black text-2xl"
                        name="rol" 
                        id="rol"
                    >
                        <option value="" disabled selected>Seleccionar</option>
                        @foreach ($roles as $rol)
                        <option wire:key='{{$rol->id}}' value="{{$rol->id}}">{{$rol->name}}</option>
                        @endforeach
                    </select>
                </div>
            @endif

            @if ($action['create'] ?? false)
                @if ($idRol || $idUser)
                    <div class="flex flex-col gap-4">
                        <span class="bg-slate-700 pl-2 uppercase font-semibold text-md opacity-70">Asignar Módulo</span>

                        <div class="flex flex-col gap-4">
                            <label for="module" class="text-2xl font-semibold">Seleccione Módulo</label>
                            <select 
                                wire:model='idModule'
                                class="w-full px-3 py-2 border rounded text-black text-2xl"
                                name="module" 
                                id="module"
                            >
                                <option value="" disabled selected>Seleccionar</option>
                                @foreach ($modulos as $modulo)
                                <option wire:key='{{$modulo->id}}' value="{{$modulo->id}}">{{$modulo->name_module}}</option>
                                @endforeach
                            </select>
                        </div>

                        <button 
                            wire:click='assign'
                            class="bg-slate-600 font-semibold p-2 text-xl rounded border"
                        >
                            Agregar
                        </button>

                        <button 
                            wire:click='assignAll'
                            class="bg-slate-600 font-semibold p-2 text-xl rounded border"
                        >
                            Agregar todos los módulos
                        </button>
                    </div>
                @endif
            @endif
        </div>

        <div class="bg-slate-800 p-4 text-2xl flex flex-col gap-5 overflow-auto">
            <div class="text-center">
                <p class="text-xl font-semibold bg-slate-700">
                    @if ($assignUser)
                    * Al seleccionar un usuario y confirmar sus permisos, dicho usuario inmediatamente cambia a rol "personalizado".
                    @else
                    * Al seleccionar un rol y confirmar sus permisos, afectara a todos los usuario que tengan dicho rol."
                    @endif
                </p>
            </div>

            @php
                $actionsButons = ['create_permission','edit_permission','all_permission'];
            @endphp

            <div class="overflow-auto max-h-[65vh]">
                @if (count($authorizations) == 0)
                    <h2 class="text-center uppercase font-bold">No tienes módulos relacionados</h2>
                @else
                    <table class="w-full">
                        <thead class="text-center font-semibold">
                            <tr class="">
                                <td class="p-2">Módulo</td>
                                <td class="p-2">Crear</td>
                                <td class="p-2">Editar</td>
                                <td class="p-2">Acceso a todo</td>
                                <td class="p-2"></td>
                            </tr>
                        </thead>
                        <tbody class="text-center font-semibold">
                            @foreach ($authorizations as $authorization)
                            <tr wire:key='{{$authorization->id}}' class="hover:bg-slate-700">
                                <td class="p-2">
                                    {{$authorization->module->name_module}}
                                </td>
                                @foreach ($actionsButons as $item)
                                <td wire:key='{{$item}}' class="p-2">
                                    <div class="flex justify-center">
                                        @if ($action['edit'] ?? false)
                                        <button
                                            wire:click="toggleStatus({{$authorization->id}},'{{$item}}')"
                                            class="bg-white flex w-20 p-1 rounded-full text-3xl {{ $authorization->$item ? 'text-green-900' : 'text-red-900 justify-end'}}">
                                            <i class="bi bi-circle-fill"></i>
                                        </button>
                                        @else
                                        <span class="bg-white rounded px-2 font-semibold {{ $authorization->$item ? 'text-green-900' : 'text-red-900 justify-end'}}">{{$authorization->$item ? 'Activo' : 'Inactivo'}}</span>
                                        @endif
                                    </div>
                                </td>
                                @endforeach

                                @if ($action['edit'] ?? false)
                                <td class="p-2">
                                    <button wire:click="deleteItem({{ $authorization->id }})" class="ml-4"><i class="bi bi-trash"></i></button>
                                </td>
                                @endif
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
        </div>
    </div>
</div>
