<?php

namespace App\Models;

use App\Models\Traits\HasActivityLog;
use Illuminate\Database\Eloquent\Model;

class products extends Model
{
    use HasActivityLog;

    protected $fillable = [
        'category_id',
        'name',
        'price',
        'image',
    ];

    public function category(){
        return $this->belongsTo(category::class,'category_id');
    }

    public function varians(){
        return $this->hasMany(productVarian::class,'product_id');
    }

    public function productDetails()
    {
        return $this->hasMany(productDetail::class, 'product_id');
    }
}
