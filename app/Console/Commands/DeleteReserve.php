<?php

namespace App\Console\Commands;

use App\Http\Controllers\Services\Service;
use App\Models\reserve;
use Carbon\Carbon;
use Illuminate\Console\Command;

class DeleteReserve extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:delete-reserve';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Borra las reservas vencidas';

    /**
     * Execute the console command.
     */
    public function handle(Service $service)
    {
        $reservas = reserve::all();

        foreach ($reservas as $reserva) {
            $horaEntrada = Carbon::parse($reserva->fecha_hora_inicia_reserves);
            $ahora = now();

            // Solo los activos
            if ($reserva->activo_reserves) {
                // si ya pasaron más de 10 minutos → no entra
                if ($ahora->greaterThan($horaEntrada->addMinutes(10))) {
                    // dd("❌ Llegó tarde, acceso denegado");
                    $service->cancelarReserva($reserva->id);
                }
            }
        }
    }
}
