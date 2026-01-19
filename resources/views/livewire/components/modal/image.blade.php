<div class="w-full h-screen fixed bg-black/30 top-0 left-0 flex justify-center items-center backdrop-blur-[.2rem] z-10">
    <div class="bg-white px-5 rounded shadow-md w-4/5 max-h-screen xl:w-1/5 text-slate-700 font-semibold overflow-auto">
        <div class="flex justify-between items-center border-b py-2 sticky top-0 bg-white">
            <h2 class="text-2xl">Imagen</h2>
    
            <button 
            wire:click="toggleModal"
            class="font-bold text-xl bg-slate-700 text-white p-2 w-10 h-10 flex justify-center items-center">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>
    
        <img 
            src="{{$temporaryImage}}"
            alt="foto de perfil"
            class="w-full" 
        >
    </div>
</div>