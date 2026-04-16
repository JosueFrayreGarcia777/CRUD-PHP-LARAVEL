<?php 

namespace App\Interfaces; 

interface PasarelaPagoInterfaz{
    public function cobrar($monto);
}