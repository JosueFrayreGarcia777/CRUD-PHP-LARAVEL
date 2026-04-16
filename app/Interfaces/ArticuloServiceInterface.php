<?php 

namespace App\Interface;

interface ArticuloServiceInterface{
    public function obtenerTodos();
    public function obetenerUno($id);
    public function editar($id,$datos);
    public function crear($datos);
    public function eliminar($id);
}