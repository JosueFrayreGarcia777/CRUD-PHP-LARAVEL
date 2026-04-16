<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Articulo;

class Categoria extends Model
{
    //
    public function articulos(){
        return $this->hasMany(Articulo::class);
    }

}
