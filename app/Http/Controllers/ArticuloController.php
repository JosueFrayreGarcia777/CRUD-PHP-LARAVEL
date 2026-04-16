<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\BaseApiController;
use App\Models\Articulo;
use App\Interface\ArticuloServiceInterface;
use Symfony\Contracts\Service\Attribute\Required;

class ArticuloController extends BaseApiController
{

    protected $servicio;

    public function __construct(ArticuloServiceInterface $articuloService){
        $this->servicio = $articuloService;
    }
    
    public function index(){
        $articulos = $this->servicio->obtenerTodos();
        return $this->responderJson($articulos);
    }
    public function store(Request $request){
        $validados = $request->validate([
            'nombre'=>'required|string|max:100',
            'precio'=>'required|numeric|between:0,999999999.99',
            'categoria'=>'required|string|max:100'
        ]);
        $this->servicio->crear($validados);
        return $this->responderJson(['mensaje'=>"Articulo creado con exito : $validados"]);
    }
    public function destroy($id){
        $this->servicio->eliminar($id);
        return $this->responderJson(['mensaje'=>'Articulo eliminado con exito ']);
    }
    public function update(Request $request,$id){
        $validados = $request->validate([
            'nombre'=>'required|string|max:100',
            'precio'=>'required|numeric|between:0,999999999.99',
            'categoria'=>'required|string|max:100'
        ]);
        $this->servicio->editar($id,$validados);
        return $this->responderJson(['mensaje'=>"Articulo Actualizado con exito : $validados"]);
    }
}
