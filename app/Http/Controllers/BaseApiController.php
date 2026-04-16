<?php 

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BaseApiController extends Controller{
    public function responderJson($datos){
        $jsonificado = json_encode($datos);
        echo $jsonificado;
    }
}