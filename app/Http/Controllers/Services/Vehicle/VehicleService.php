<?php

namespace App\Http\Controllers\Services\Vehicle;

use App\Models\Size;
use App\Models\User;
use App\Models\Vehicle;

class VehicleService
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
            ['Empleado','user.name',false,'id_usuario_vehicle',['select'],[User::where('id','!=',1)->get(),'name',false,''],'',['tabla' => false,'form' => false], false], 
            ['Placa','placa_vehicle',false,'',['text'],'','',['tabla' => false,'form' => false], false], 
            ['Marca','marca_vehicle',false,'',['text'],'','',['tabla' => false,'form' => false], false], 
            ['Modelo','modelo_vehicle',false,'',['text'],'','',['tabla' => false,'form' => false], false], 
            ['Color','color_vehicle',false,'',['text'],'','',['tabla' => false,'form' => false], false], 
            ['Tamaño','size.size_sizes',false,'id_size_vehicle',['select'],[Size::all(),'size_sizes',false,''],'',['tabla' => false,'form' => false], false], 
            ['Datos Reloj','datos_reloj_vehicle',false,'',['text'],'','',['tabla' => false,'form' => false], false], 
            ['Card No','card_no_vehicle',false,'',['text'],'','',['tabla' => false,'form' => false], false], 
            ['Card Estado','card_status_vehicle',false,'',['text'],'','',['tabla' => false,'form' => false], false], 
            ['Card Tipo','card_type_vehicle',false,'',['text'],'','',['tabla' => false,'form' => false], false], 
            ['Card Contraseña','card_password_vehicle',false,'',['text'],'','',['tabla' => false,'form' => false], false], 
            ['Recno','recno_vehicle',false,'',['text'],'','',['tabla' => false,'form' => false], false], 
            ['Principal','principal_vehicle',false,'',['bool'],[$estadoBool,'name',false,''],'',['tabla' => false,'form' => false],false], 
        ];
        $modelo = 'App\Models\Vehicle';
        $anchoTabla = 'w-full';
        $numPageTabla = 5;
        $numColumnasForm = 3;
        $anchoForm = 'w-4/5';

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