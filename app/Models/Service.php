<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $table = 'global_services';


    public function globalProducts()
    {
        return $this->hasMany(Product::class, 'service_id', 'service_id');
    }
}
