<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class ApiController extends Controller 
{
    // Get
    public function index($model, Request $request) {
        $select = $request->query('select');
        $linkTo = $request->query('linkTo');
        $equalTo = $request->query('equalTo');
        $orderBy = $request->query('orderBy');
        $orderMode = $request->query('orderMode');
        $limit = $request->query('limit');
        $relation = $request->query('relation');
        $search = $request->query('search');
        $between1 = $request->query('between1');
        $between2 = $request->query('between2');
        $filterTo = $request->query('filterTo');
        $inTo = $request->query('inTo');

        $model = "App\Models\\$model";
        
        // Verificar si el modelo existe
        if (!class_exists($model)) {
            return response()->json(['error' => 'Modelo no encontrado'], 404);
        }
        
        $data = $model::with($relation ? explode(',', $relation) : [])
        ->when($select, function($query) use ($select){
            // Lo convierte en un arreglo de string y los separa por ,
            $campos = explode(',', $select);
            $query->select($campos);
        })
        ->when($linkTo && $equalTo, function($query) use ($linkTo,$equalTo){
            $linkToArray = explode(',', $linkTo);
            $equalToArray = explode(',', $equalTo);
            
            // Aplicar cada condición where
            foreach ($linkToArray as $key => $item) {
                if (isset($equalToArray[$key])) {
                    $query->where(trim($item), trim($equalToArray[$key]));
                }
            }
        })
        ->when($linkTo && $search, function($query) use ($linkTo,$search){
            $linkToArray = explode(',', $linkTo);
            $searchToArray = explode(',', $search);
            
            // Aplicar cada condición where
            foreach ($linkToArray as $key => $item) {
                if (isset($searchToArray[$key])) {
                    $query->orWhereRaw("LOWER($item) LIKE ?",['%'.strtolower(trim($searchToArray[$key])).'%']);
                }
            }
        })
        ->when($orderBy && $orderMode, function($query) use ($orderBy,$orderMode){
            $query->OrderBy($orderBy,$orderMode);
        })
        ->when($filterTo && str($inTo), function($query) use ($filterTo,$inTo){
            $query->where($filterTo, $inTo);
        })
        ->when($between1 && $between2, function($query) use ($linkTo, $between1, $between2) {
            $query->whereBetween($linkTo, [$between1, $between2]);
        })
        ->when($limit, function($query) use ($limit){
            $query->paginate($limit);
        })
        ->get();

        return $data;
    }
    
    // Post
    public function create($model, Request $request) {
        $model = "App\Models\\$model";
        
        if (!class_exists($model)) {
            return response()->json(['error' => 'Modelo no encontrado'], 404);
        }

        $data = $request->all();
        $newInsta = empty($data['id']) ? new $model : $model::find($data['id']);
        
        // Aqui validar campos si lo requiere
        if (Str::contains($model, 'User')) {
            if (!empty(User::where('email',$data['email'])->first()) && empty($data['id'])) {
                return response()->json(['error' => 'Ya existe ese email'], 404);
            }

            // Hashear la contraseña si existe
            if (isset($data['password'])) {
                $data['password'] = Hash::make($data['password']);
            }
        }

        $newInsta->fill($data);
        $newInsta->save();

        return response()->json([
            empty($data['id']) ? 'Creado correctamente' : 'Actualizado correctamente',

            Str::contains($model, 'User') && empty($data['id']) ? "Token: ".$newInsta->createToken('api-token')->plainTextToken : '',

            $newInsta
        ],200);
    }

    // Delete
    public function delete($model,$id) {
        $model = "App\Models\\$model";
        
        if (!class_exists($model)) {
            return response()->json(['error' => 'Modelo no encontrado'], 404);
        }

        $modelExist = $model::find($id);

        if (empty($modelExist)) {
            return "El id: '$id' no existe";
        }

        $modelExist->delete();

        return 'Eliminado Correctamente';
    }
}