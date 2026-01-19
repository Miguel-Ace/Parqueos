<?php

namespace App\Http\Controllers\Services\Branch;
use App\Models\Canton;
use App\Models\District;
use App\Models\Province;

class BranchService
{
    public function contenidoTabla() {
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
            ['Nombre Sucursal','sucursal_branches',false,'',['text'],'','',['tabla' => false,'form' => false], false], 
            ['Provincia','province.provincia_provinces',false,'id_provincia_branches',['select'],[Province::all(),'provincia_provinces',true,'Province'],'',['tabla' => false,'form' => false], false], 
            ['Cantón','canton.canton_cantons',false,'id_canton_branches',['select'],[Canton::all(),'canton_cantons',true,'Canton'],'',['tabla' => false,'form' => false], false], 
            ['Distrito','district.distrito_districts',false,'id_distrito_branches',['select'],[District::all(),'distrito_districts',true,'District'],'',['tabla' => false,'form' => false], false], 
            ['Barrio','barrio_branches',false,'',['text'],'','',['tabla' => false,'form' => false], false], 
            ['Dirección','direccion_branches',false,'',['text'],'','',['tabla' => false,'form' => false], false], 
            ['Teléfono','telefono_branches',false,'',['number'],'','',['tabla' => false,'form' => false], false], 
        ];
        $modelo = 'App\Models\Branch';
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