<?php

namespace App\Models;

use App\Models\Traits\HasActivityLog;
use Illuminate\Database\Eloquent\Model;

class productVarian extends Model
{
    use HasActivityLog;
    
    protected $fillable = [
        'product_id',
        'name',
    ];


}
