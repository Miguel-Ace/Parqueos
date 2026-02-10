<div class="w-full h-screen fixed bg-black/30 top-0 left-0 flex justify-center items-center backdrop-blur-[.2rem] z-10">
    <div class="bg-white rounded shadow-md w-4/5 max-h-screen xl:w-2/5 text-slate-700 font-semibold overflow-auto">
        <div class="flex justify-between items-center border-b px-5 py-2 sticky top-0 bg-white z-10">
            <h2 class="text-2xl">Resumen Reservas</h2>

            <button 
            wire:click="toggleReservationDetail"
            class="font-bold text-xl bg-slate-700 text-white p-2 w-10 h-10 flex justify-center items-center">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>
    
        @if (count($error_detail) > 0)
            <div class="px-5 flex gap-2 bg-red-100 p-4 text-red-700">
                <i class="bi bi-exclamation-triangle-fill"></i>
                <p>Reservas no creadas:</p>
            </div>

            <div class="space-y-4">
                @foreach ($error_detail as $key => $item)
                    <div wire:key='{{$key}}' class="flex space-x-5 items-center border-b p-5">
                        <div class="bg-red-100 rounded-full w-14 h-14 flex items-center justify-center text-red-700 text-2xl">
                            <i class="bi bi-car-front-fill"></i>
                        </div>

                        <div class="text-lg">
                            <p>{{$item['date']}}</p>
                            <p class="opacity-85">{{$item['message']}}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

        @if (count($success_detail) > 0)
            <div class="px-5 flex gap-2 bg-green-100 p-4 text-green-700">
                <i class="bi bi-check-lg"></i>
                <p>Reservas creadas:</p>
            </div>

            <div class="space-y-4">
                @foreach ($success_detail as $key => $item)
                    <div wire:key='{{$key}}' class="flex space-x-5 items-center border-b p-5">
                        <div class="bg-green-100 rounded-full w-14 h-14 flex items-center justify-center text-green-700 text-2xl">
                            <i class="bi bi-car-front-fill"></i>
                        </div>

                        <div class="text-lg">
                            <p>{{$item['date']}}</p>
                            <p class="opacity-85">-</p>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>