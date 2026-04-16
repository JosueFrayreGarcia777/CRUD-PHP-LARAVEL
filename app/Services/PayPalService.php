<?php 

namespace App\Services;

use App\interfaces\PasarelaPagoInterfaz;



class PayPalService implements PasarelaPagoInterfaz{
    public function cobrar($monto){
        return "Cobrado $monto a traves de PayPal";
    }
}