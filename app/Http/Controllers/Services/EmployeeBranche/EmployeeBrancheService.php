<?php

namespace App\Http\Controllers\Services\EmployeeBranche;

use App\Models\Branch;
use App\Models\User;

class EmployeeBrancheService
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
            ['Empleado','user.name',false,'id_usuario_employee_branches',['select'],[User::where('id','!=',1)->get(),'name',false,''],'',['tabla' => false,'form' => false], false], 
            ['Sucursal','branch.sucursal_branches',false,'id_sucursal_employee_branches',['select'],[Branch::all(),'sucursal_branches',false,''],'',['tabla' => false,'form' => false], false], 
        ];
        $modelo = 'App\Models\EmployeeBranch';
        $anchoTabla = 'w-full';
        $numPageTabla = 5;
        $numColumnasForm = 1;
        $anchoForm = 'w-1/5';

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