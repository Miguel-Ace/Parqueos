<?php

namespace App\Http\Controllers\Services\AccessControl;

use App\Models\Branch;
use App\Models\Parking;

class AccessControlService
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
            ['Control Acceso','control_acceso_access_controls',false,'',['text'],'','',['tabla' => false,'form' => false], false], 
            ['Sucursal','branch.sucursal_branches',false,'id_sucursal_access_controls',['select'],[Branch::all(),'sucursal_branches',false,''],'',['tabla' => false,'form' => false], false], 
            ['Parqueo','parking.parqueo_parkings',false,'id_parqueo_access_controls',['select'],[Parking::all(),'parqueo_parkings',false,''],'',['tabla' => false,'form' => false], false], 
            ['IP','ip_access_controls',false,'',['text'],'','',['tabla' => false,'form' => false], false], 
            ['Usuario','usuario_access_controls',false,'',['text'],'','',['tabla' => false,'form' => false], false], 
            ['Clave','clave_access_controls',false,'',['text'],'','',['tabla' => false,'form' => false], false], 
            ['Puerto','puerto_access_controls',false,'',['text'],'','',['tabla' => false,'form' => false], false], 
        ];
        $modelo = 'App\Models\AccessControl';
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