<?php

namespace App\Http\Controllers\Services\Config;

class ConfigService
{
    public function contenidoTabla() {
        // 0 - Nombre para el encabezado de la tabla
        // 1 - Nombre del campo en la base de datos
        // 2 - Si es un campo opcional (true/false)
        // 3 - (Opcional) Nombre del campo relacional
        // 4 - Tipo de campo especial (ej: texto, number, etc.). Si el campo es un file, entonces se debe definir el tipo (image,document,Agregar otros...). Si el campo es un file, entonces se debe definir el tipo (image,document,Agregar otros...)
        // 5 - si el campo es un select o bool en ese caso poner el modelo o el arreglo a iterar, y confirmar si se ocupa modal de selección persolizado
        // 6 - Agregar atributos a los inputs como arreglo (ej: ['min' => '0'])
        // 7 - Ocultar campo en la tabla o formulario (ej: ['tabla' => true,'form' => true])
        // 8 - Hacer filtro por columna (true || false)
        $encabezado_x_campos = [
            ['Nombre','name',false,'',['text'],'','',['tabla' => false,'form' => false],false], 
            ['Correo','email',false,'',['email'],'','',['tabla' => false,'form' => false],false], 
            ['Contraseña','password',false,'',['password'],'','',['tabla' => false,'form' => false],false], 
            ['Nombre de la aplicación','nombre_app',true,'',['text'],'','',['tabla' => false,'form' => false],false], 
            ['Logo (Imagen)','logo_app',true,'',['file','image'],'',['accept' => '.jpg,.jpeg,.png,.gif,.webp'],['tabla' => false,'form' => false],false], 
            // ['Color','color',true,'',['color'],'','',['tabla' => false,'form' => false],false],
        ];
        $modelo = 'App\Models\User';
        $numColumnasForm = 1;
        $anchoForm = 'w-1/5';

        return [
            'encabezado_x_campos' => $encabezado_x_campos,
            'modelo' => $modelo,
            'numColumnasForm' => $numColumnasForm,
            'anchoForm' => $anchoForm,
        ];
    }
}