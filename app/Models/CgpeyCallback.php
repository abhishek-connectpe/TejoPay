<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CgpeyCallback extends Model
{
    use HasFactory;
    
    protected $table = 'cgpey_callback';
    
    protected $fillable = ['order_id','utr','customer_mobile','amount','message','status','date'];
}
