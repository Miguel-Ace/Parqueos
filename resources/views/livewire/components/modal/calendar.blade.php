<div class="w-full h-screen fixed bg-black/30 top-0 left-0 flex justify-center items-center backdrop-blur-[.2rem] z-10">
    <div class="bg-white px-5 rounded shadow-md w-full max-h-screen xl:w-4/5 text-slate-700 font-semibold overflow-auto space-y-2">
        <div class="flex justify-between items-center border-b py-2 sticky top-0 bg-white">
            <h2 class="text-2xl">Calendario</h2>
    
            <button 
            wire:click="toggleCalendario"
            class="font-bold text-xl bg-slate-700 text-white p-2 w-10 h-10 flex justify-center items-center">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>
    
        <div>
            <div class="flex gap-2 flex-col xl:flex-row items-center justify-between bg-slate-100 p-2">
                <div>
                    <p class="text-xl">Año: {{$year}}, Mes: {{$name_month}}</p>
                </div>

                <div class="flex gap-2">
                    <div>
                        <select wire:model.live='year' class="w-full py-2 rounded">
                                <option value="" selected disabled>Selecciona Año</option>
                            @for ($i = 0; $i <= 5; $i++)
                                <option wire:key='{{$i}}' value="{{$i + now()->year}}">{{$i + now()->year}}</option>
                            @endfor
                        </select>
                    </div>
    
                    <div>
                        <select wire:model.live='number_month' class="w-full py-2 rounded">
                            <option value="" selected disabled>Selecciona Mes</option>
                            @foreach ($array_name_month as $key => $item)
                            <option wire:key='{{$item}}' value="{{$key}}">{{$item}}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <div class="my-4">
                <div class="grid grid-cols-7">
                    @foreach ($array_name_day as $item)
                    <p wire:key='{{$item}}' class="text-center text-xl p-1">
                        <span class="hidden sm:inline">{{$item}}</span>
                        <span class="sm:hidden">{{substr($item, 0, 2)}}</span>
                    </p>
                    @endforeach
                </div>

                <div class="grid grid-cols-7">
                    @if ($numberDayStart >= 1)
                        @for ($i = 1; $i <= $numberDayStart - 1; $i++)
                            <span wire:key='{{$i}}' class="border xl:p-6"></span>
                        @endfor
                    @endif

                    @for ($i = 1; $i <= $days_of_the_month; $i++)
                        <button wire:key='{{$i}}' wire:click='pressButton({{$i}})' class="@if(!empty($selected_days[$i]) && $selected_days[$i]['numberMonth'] == $number_month && $selected_days[$i]['year'] == $year) bg-green-800 text-white @endif @if(now()->day == $i && now()->year == $year && now()->month == $number_month) bg-slate-300 @endif border p-2 xl:p-6 hover:bg-slate-700 text-xl hover:text-white">
                            {{$i}}
                        </button>
                    @endfor
                </div>
            </div>
        </div>
    </div>
</div>