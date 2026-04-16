<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use App\Models\Categoria;

class Articulo extends Model {
    protected $fillable = ['nombre','precio','categoria_id'];

    public function categoria(){
        return $this->belongsTo(Categoria::class);
        
    }
}
