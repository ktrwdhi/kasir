<?php

namespace App\Models;

use App\Models\Traits\HasActivityLog;
use Illuminate\Database\Eloquent\Model;

class outlet extends Model
{
    use HasActivityLog;
    
    protected $fillable = [
        'uuid',
        'name',
        'address',
    ];

    public function productDetails()
    {
        return $this->hasMany(productDetail::class,'outlet_id');
    }
}
