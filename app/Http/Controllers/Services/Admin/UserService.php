<?php

namespace App\Http\Controllers\Services\Admin;

use App\Models\IdentificationType;
use App\Models\Schedule;
use Spatie\Permission\Models\Role;

class UserService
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
            ['Nombres','name',false,'',['text'],'','',['tabla' => false,'form' => false],false], 
            ['Apellidos','apellido',false,'',['text'],'','',['tabla' => false,'form' => false],false], 
            ['Correo','email',false,'',['email'],'','',['tabla' => false,'form' => false],false], 
            ['Contraseña','password',true,'',['password'],'','',['tabla' => true,'form' => true],false], 
            ['Cédula','cedula',false,'',['text'],'','',['tabla' => false,'form' => false],false], 
            ['Tipo Cédula','identificationType.tipo_cedula_identification_types',false,'id_tipo_cedula',['select'],[IdentificationType::all(),'tipo_cedula_identification_types',false,''],'',['tabla' => false,'form' => false], false], 
            ['Departamento','departamento',false,'',['text'],'','',['tabla' => false,'form' => false],false], 
            ['Fecha Desactivación','fecha_desactivacion',true,'',['datetime-local'],'','',['tabla' => false,'form' => false],false], 
            ['Horario','schedule.horario_schedules',false,'id_horario',['select'],[Schedule::all(),'horario_schedules',false,''],'',['tabla' => false,'form' => false], false], 
            ['Rol','rol',false,'',['select'],[Role::where('id','!=',2)->get(),'name',false,''],'',['tabla' => false,'form' => false],false], 
            ['Sin Vencimiento','sin_vencimiento',false,'',['bool'],[$estadoBool,'name',false,''],'',['tabla' => false,'form' => false],false], 
            ['Activo','activo',false,'',['bool'],[$estadoBool,'name',false,''],'',['tabla' => false,'form' => false],false], 
        ];
        $modelo = 'App\Models\User';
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