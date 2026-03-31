<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Contracts\Auditable;

class Veiculo extends Model implements Auditable
{
    use \OwenIt\Auditing\Auditable;
    protected $table = 'veiculos';
    
    protected $fillable = [
        'id',
        'model',
        'year',
    ];
}
