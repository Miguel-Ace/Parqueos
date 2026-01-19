<?php

namespace App\Http\Controllers\Services\Parking;

use App\Models\Branch;

class ParkingService
{
    public function contenidoTabla() {
        $estadoBool = [
            ['id' => 'true', 'name' => 'Si'],
            ['id' => 'false', 'name' => 'No'],
        ];

        // 0 - Nombre para el encabezado de la tabla
        // 1 - Nombre del campo en la base de datos
        // 2 - Si es un campo opcional (true/false)
        // 3 - (Opcional) Nombre del campo relacional
        // 4 - Tipo de campo especial (ej: texto, number, etc.). Si el campo es un file, entonces se debe definir el tipo (image,document,Agregar otros...)
        // 5 - si el campo es un select o bool en ese caso poner el modelo o el arreglo a iterar, y confirmar si se ocupa modal de selección persolizado
        // 6 - Agregar atributos a los inputs como arreglo (ej: ['min' => '0'])
        // 7 - Ocultar campo en la tabla o formulario (ej: ['tabla' => true,'form' => true])
        // 8 - Hacer filtro por columna (true || false)
        $encabezado_x_campos = [
            ['Nombre Parqueo','parqueo_parkings',false,'',['text'],'','',['tabla' => false,'form' => false], false], 
            ['Identificador','identificador_parkings',false,'',['text'],'','',['tabla' => false,'form' => false], false], 
            ['Sucursal','branch.sucursal_branches',false,'id_sucursal_parkings',['select'],[Branch::all(),'sucursal_branches',false,''],'',['tabla' => false,'form' => false], false], 
            ['Lugares Grandes','lugares_grandes_parkings',false,'',['number'],'','',['tabla' => false,'form' => false], false], 
            ['Lugares Pequeños','lugares_peques_parkings',false,'',['number'],'','',['tabla' => false,'form' => false], false], 
            ['Lugares Motos','lugares_motos_parkings',false,'',['number'],'','',['tabla' => false,'form' => false], false], 
            ['Numerado','numerados_parkings',false,'',['bool'],[$estadoBool,'name',false,''],'',['tabla' => false,'form' => false],false], 
        ];
        $modelo = 'App\Models\Parking';
        $anchoTabla = 'w-full';
        $numPageTabla = 5;
        $numColumnasForm = 2;
        $anchoForm = 'w-2/5';

        return [
            'anchoTabla' => $anchoTabla,
            'encabezado_x_campos' => $encabezado_x_campos,
            'modelo' => $modelo,
            'numPageTabla' => $numPageTabla,
            'numColumnasForm' => $numColumnasForm,
            'anchoForm' => $anchoForm,
        ];
    }
}