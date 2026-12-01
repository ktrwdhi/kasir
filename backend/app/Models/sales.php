<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class sales extends Model
{
    protected $fillable = [
        'user_id',
        'outlet_id',
        'invoice',
        'total',
        'payment',
        'status',
        'cash',
        'change'
    ];

    public function outlet(){
        return $this->belongsTo(outlet::class,'outlet_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function saleDetails()
    {
        return $this->hasMany(sale_detail::class, 'sale_id');
    }
}
