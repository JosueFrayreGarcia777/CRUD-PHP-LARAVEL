<?php


namespace App\Services;

use App\Interface\ArticuloServiceInterface;
use Illuminate\Http\Request;
use App\Models\Articulo;
use Illuminate\Support\Facades\Artisan;

class ArticuloService implements ArticuloServiceInterface{
    public function obtenerTodos()
    {   
        return Articulo::with('categoria')->get();
        
    }
    public function obetenerUno($id)
    {
        return Articulo::findOrFail($id);
    }
    public function editar($id, $datos)
    {
        $data = Articulo::findOrFail($id);
        $data->update($datos);
        return $data;
    }
    public function crear($datos)
    {
        return Articulo::create($datos);
    }
    public function eliminar($id)
    {   
        $eliminar = Articulo::findOrFail($id);
        return $eliminar->delete();
    }
}