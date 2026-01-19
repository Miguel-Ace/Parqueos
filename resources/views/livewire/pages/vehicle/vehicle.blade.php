<div>
    <div class="flex justify-between p-6 font-semibold">
        <h2 class="text-3xl">{{$title}}</h2>

        @if ($action['create'] ?? false)
        <button 
        wire:click="toggleForm"
        class="text-2xl border py-1 px-2 rounded-sm hover:bg-slate-700 hover:text-white transition-colors">
            Crear
        </button>
        @endif
    </div>

    @livewire('components.table', compact('encabezado_x_campos','modelo','anchoTabla','numPageTabla','title'))

    @if ($isOpenForm)
        @livewire('components.form', compact('encabezado_x_campos','modelo','editingId','numColumnasForm','anchoForm'))
    @endif
</div>
