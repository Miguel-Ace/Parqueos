<div>
    <x-loading-screen />
    
    <div class="flex flex-col xl:flex-row justify-between p-6 font-semibold">
        <h2 class="text-3xl text-center">{{$title}}</h2>
        <p>Gestiona tus reservas de estacionamiento de forma eficiente</p>
    </div>

    <div class="grid xl:grid-cols-3 gap-2 px-5">
        <div class="bg-slate-800 p-6 flex flex-col gap-8">
            <div class="flex justify-between text-2xl font-semibold">
                <h2>Reservas</h2>
            </div>

            <div class="overflow-auto max-h-96 flex flex-col gap-3">
                @if (count($reservas) == 0)
                    <p class="text-2xl text-center uppercase font-bold">Sin Reservas</p>
                @else
                    @foreach ($reservas as $reserva)
                    <div class="bg-white text-slate-700 font-semibold rounded-sm p-5 flex flex-col gap-4 text-xl">
                        <div class="border-b border-slate-400 overflow-auto">
                            <p>
                                <i class="bi bi-geo-alt-fill"></i>
                                <span class="opacity-85">Ubicación</span>
                            </p>

                            <div class="flex gap-1">
                                <p class="opacity-85">Sucursal: </p>
                                <p>{{$reserva->branch->sucursal_branches}}</p>
                            </div>

                            <div class="flex gap-1">
                                <p class="opacity-85">Parqueo: </p>
                                <p>{{$reserva->parking->parqueo_parkings}}</p>
                            </div>

                            @if ($reserva->parking->numerados_parkings)
                            <div class="flex gap-1">
                                <p class="opacity-85">Lugar: </p>
                                <p>{{$reserva->espacio_reservado_reserves}}</p>
                            </div>
                            @endif
                            
                            <div class="flex gap-1">
                                <p class="opacity-85">Tipo: </p>
                                <p>{{$reserva->size->size_sizes}}</p>
                            </div>

                            <div class="flex gap-1">
                                <p class="opacity-85">Dirección: </p>
                                <p>{{$reserva->branch->direccion_branches}}</p>
                            </div>
                        </div>

                        <div class="border-b border-slate-400 overflow-auto">
                            <p>
                                <i class="bi bi-clock-fill"></i>
                                <span class="opacity-85">Horario</span>
                            </p>

                            <div class="flex gap-1">
                                <p class="opacity-85">Entrada: </p>
                                <p>{{$reserva->fecha_hora_inicia_reserves}}</p>
                            </div>

                            <div class="flex gap-1">
                                <p class="opacity-85">Salida: </p>
                                <p>{{$reserva->fecha_hora_final_reserves}}</p>
                            </div>
                        </div>

                        <div class="overflow-auto">
                            <p>
                                <i class="bi bi-car-front-fill"></i>
                                <span class="opacity-85">Vehiculo</span>
                            </p>

                            <div class="flex gap-1">
                                <p class="opacity-85">Marca: </p>
                                <p>{{$reserva->vehicle->marca_vehicle}}</p>
                            </div>

                            <div class="flex gap-1">
                                <p class="opacity-85">Modelo: </p>
                                <p>{{$reserva->vehicle->modelo_vehicle}}</p>
                            </div>

                            <div class="flex gap-1">
                                <p class="opacity-85">Color: </p>
                                <p>{{$reserva->vehicle->color_vehicle}}</p>
                            </div>

                            <div class="flex gap-1">
                                <p class="opacity-85">Tamaño: </p>
                                <p>{{$reserva->size->size_sizes}}</p>
                            </div>
                        </div>

                        <button wire:click='cancelarReserva({{$reserva->id}})' class="bg-red-800 text-white p-2 rounded">
                            <i class="bi bi-trash2-fill"></i>
                            Cancelar Reserva
                        </button>
                    </div>
                    @endforeach
                @endif
            </div>
        </div>

        <div class="xl:col-span-2 bg-slate-800 p-4 text-2xl flex flex-col gap-5 overflow-auto">
            <div class="flex justify-between xl:text-2xl font-semibold">
                <h2>
                    @if ($inicio_reserva && $numero_vista == 1)
                    Seleccionar Horario
                    @endif
                    
                    @if ($iniciar_sucursal && $numero_vista == 2)
                    Seleccionar Sucursal
                    @endif
    
                    @if ($iniciar_parqueo && $numero_vista == 3)
                    Seleccionar Parqueo de Sucursal: "{{$sucursalSeleccionada->sucursal_branches ?? 'vacio'}}"
                    @endif
    
                    @if ($iniciar_vehiculo && $numero_vista == 4)
                    Seleccionar Vehiculo
                    @endif
                </h2>
            </div>

            @if ($inicio_reserva)
                @php
                    $estiloDivButton = 'grid xl:grid-cols-2 gap-3 p-2 overflow-auto max-h-[47vh] xl:text-lg';
                    $estiloButton = 'flex gap-3 bg-white text-slate-700 p-2 rounded w-full hover:opacity-90';
                @endphp

                <div class="flex flex-col xl:grid gap-2 xl:gap-0 xl:grid-cols-4 h-full">
                    <div class="xl:col-span-3 flex flex-col gap-2 justify-between p-2">
                        @if ($inicio_reserva && $numero_vista == 1)
                        <div class="flex flex-col gap-3 justify-center items-center flex-1">
                            <div class="flex flex-col gap-2 w-full xl:w-2/5">
                                <label for="fecha">Día</label>
                                <button wire:click='toggleCalendario' class="px-3 py-2 border rounded text-3xl bg-white text-slate-600 cursor-pointer flex justify-center items-center">
                                    <i class="bi bi-plus-square-dotted"></i>
                                </button>
                                {{-- <input wire:model='fecha' type="date" name="" id="fecha" class="text-slate-700 font-semibold text-lg rounded"> --}}
                            </div>

                            <div class="flex flex-col gap-2 w-full xl:w-2/5">
                                <label for="fecha">Horario</label>
                                <select wire:model='id_horario' name="" id="" class="text-slate-700 font-semibold text-lg rounded">
                                    <option value="" disabled selected>Selecciona</option>
                                    @foreach ($horarios as $horario)
                                    <option value="{{$horario->id}}">{{$horario->horario_schedules}} ({{$horario->horario_entrada_schedules}} - {{$horario->horario_salida_schedules}})</option>
                                    @endforeach
                                </select>
                            </div>
        
                            {{-- <div class="flex flex-col gap-2 w-2/5">
                                <label for="horaInicio">Hora de Inicio</label>
                                <input wire:model='hora_ini' type="time" name="" id="horaInicio" class="text-slate-700 font-semibold text-lg rounded">
                            </div>
        
                            <div class="flex flex-col gap-2 w-2/5">
                                <label for="horaFinal">Hora Final</label>
                                <input wire:model='hora_fin' type="time" name="" id="horaFinal" class="text-slate-700 font-semibold text-lg rounded">
                            </div> --}}
                        </div>
                        @endif

                        @if ($iniciar_sucursal && $numero_vista == 2)
                        <div class="{{$estiloDivButton}}">
                            @foreach ($sucursales as $sucursal)
                                <button wire:key='{{$sucursal->id}}' wire:click='asignarSucursal({{$sucursal->id}})' class="{{$estiloButton}}">
                                    <i class="bi bi-buildings"></i>
                                    <p class="flex flex-col text-left">
                                        <span class="font-semibold">{{$sucursal->sucursal_branches}}</span>
                                        <span>{{$sucursal->direccion_branches}}</span>
                                        <span>Teléfono: {{$sucursal->telefono_branches}}</span>
                                    </p>
                                </button>
                            @endforeach
                        </div>
                        @endif

                        @if ($iniciar_parqueo && $numero_vista == 3)
                        <div class="{{$estiloDivButton}}">
                            @foreach ($sucursales as $sucursal)
                                @if ($sucursal->id == $id_sucursal)
                                    @foreach ($sucursal->parkings as $parqueo)
                                        <button wire:key='{{$parqueo->id}}' wire:click='asignarParqueo({{$parqueo->id}})' class="{{$estiloButton}}">
                                            <i class="bi bi-p-circle"></i>
                                            <p class="flex flex-col text-left">
                                                <span class="font-semibold">{{$parqueo->parqueo_parkings}}</span>
                                                <span>L. Grandes: {{$parqueo->lugares_grandes_parkings}}, <span class="text-green-800 font-bold">Dis: {{lugaresDisponibles($parqueo->lugares_grandes_parkings, $parqueo->lugares_grandes_ocupados_parkings)}}</span></span>
                                                <span>L. Pequeños: {{$parqueo->lugares_peques_parkings}}, <span class="text-green-800 font-bold">Dis: {{lugaresDisponibles($parqueo->lugares_peques_parkings, $parqueo->lugares_peques_ocupados_parkings)}}</span></span>
                                                <span>L. Motos: {{$parqueo->lugares_motos_parkings}}, <span class="text-green-800 font-bold">Dis: {{lugaresDisponibles($parqueo->lugares_motos_parkings, $parqueo->lugares_motos_ocupados_parkings)}}</span></span>
                                            </p>
                                        </button>
                                    @endforeach
                                @endif
                            @endforeach
                        </div>
                        @endif

                        @if ($iniciar_vehiculo && $numero_vista == 4)
                        <div class="{{$estiloDivButton}}">
                            @foreach ($vehiculos as $vehiculo)
                            <button wire:key='{{$vehiculo->id}}' wire:click='asignarVehiculo({{$vehiculo->id}})' class="{{$estiloButton}}">
                                <i class="@if ($vehiculo->size->size_sizes == 'Moto') bi bi-bicycle @else bi bi-car-front-fill @endif"></i>
                                <p class="flex flex-col text-left">
                                    <span class="font-semibold">{{$vehiculo->marca_vehicle}} {{$vehiculo->modelo_vehicle}}</span>
                                    <span>Color: {{$vehiculo->color_vehicle}}</span>
                                    <span>Tamaño: {{$vehiculo->size->size_sizes}}</span>
                                </p>
                            </button>
                            @endforeach
                        </div>
                        @endif

                        <div class="flex flex-col xl:flex-row gap-2">
                            @if ($numero_vista > 1)
                            <button wire:click="{{$siguiente[$numero_vista - 1]}}" class="border rounded p-2 w-full hover:bg-white hover:text-slate-700">
                                <i class="bi bi-arrow-left-short"></i>
                                Anterior 
                            </button>
                            @endif

                            @if ($numero_vista < 4)
                            <button wire:click="{{$siguiente[$numero_vista + 1]}}" class="border rounded p-2 w-full hover:bg-white hover:text-slate-700">
                                Continuar 
                                <i class="bi bi-arrow-right-short"></i>
                            </button>
                            @endif
                        </div>
                    </div>

                    <div class="bg-white text-slate-700 space-y-6 p-4 rounded">
                        <h3 class="w-full text-center font-bold border-b border-slate-400">Resumen de Reserva</h3>

                        <div class="flex items-center gap-4 text-lg">
                            <i class="bi bi-buildings"></i>
                            <div>
                                <p class="opacity-85">Sucursal:</p>
                                <p class="font-semibold">{{$sucursalSeleccionada->sucursal_branches ?? 'vacio'}}</p>
                            </div>
                        </div>

                        <div class="flex items-center gap-4 text-lg">
                            <i class="bi bi-p-circle"></i>
                            <div>
                                <p class="opacity-85">Parqueo:</p>
                                <p class="font-semibold">{{$parqueoSeleccionada->parqueo_parkings ?? 'vacio'}}</p>
                            </div>
                        </div>

                        <div class="flex items-center gap-4 text-lg">
                            <i class="bi bi-car-front"></i>
                            <div>
                                <p class="opacity-85">Vehiculo:</p>
                                <p class="font-semibold">{{$vehiculoleccionada->marca_vehicle ?? 'vacio'}} {{$vehiculoleccionada->modelo_vehicle ?? 'vacio'}}</p>
                            </div>
                        </div>

                        {{-- <div class="flex items-center gap-4 text-lg">
                            <i class="bi bi-bounding-box"></i>
                            <div>
                                <p class="opacity-85">Lugar:</p>
                                <p class="font-semibold">adasasdasdasd</p>
                            </div>
                        </div> --}}

                        <button wire:click='crearReserva' class="text-base w-full bg-slate-800 text-white p-2 rounded font-semibold">
                            <i class="bi bi-check-lg"></i>
                            Confirmar Reserva
                        </button>

                        <button wire:click='cerrarTodo' class="text-base w-full bg-red-800 text-white p-2 rounded font-semibold">
                            <i class="bi bi-x-lg"></i>
                            Cancelar
                        </button>
                    </div>
                </div>
            @else
                <div class="flex justify-center items-center h-full">
                    @if ($rolNameUsuario == 'super admin')
                        <div class="flex flex-col gap-2">
                            <label for="id_empleado">Seleccionar empleado para iniciar reserva</label>
                            <select id="id_empleado" wire:model.live='id_empleado' class="text-slate-700 font-semibold text-lg rounded">
                                <option value="" disabled selected>Seleccionar</option>
                                @foreach ($empleados as $empleado)
                                <option value="{{$empleado->id}}" >{{$empleado->name}} {{$empleado->apellido}}</option>
                                @endforeach
                            </select>
                        </div>
                    @else
                        <button wire:click='iniciarReserva' class="border w-60 p-2 rounded text-nowrap hover:bg-white hover:text-slate-700 hover:transition-all font-semibold">
                            <i class="bi bi-calendar2-plus"></i>
                            Nueva Reserva
                        </button>
                    @endif
                </div>
            @endif
        </div>
    </div>

    @if ($calendar)
        @livewire('components.modal.calendar')
    @endif

    @if ($reservation_detail)
        @livewire('components.modal.reservation-detail')
    @endif
</div>
