<?php

namespace App\Models;

use App\Models\Traits\HasActivityLog;
use Illuminate\Database\Eloquent\Model;

class category extends Model
{
    use HasActivityLog;
    
    protected $fillable = [
        'name'
    ];

    public function products()
    {
        return $this->hasMany(products::class, 'category_id');
    }
}
