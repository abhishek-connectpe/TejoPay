<?php

namespace App\Models;

use App\Helpers\CommonHelper;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class DMTOutlet extends Model
{

    protected $table = 'dmt_outlets';
    public static $tableName = 'dmt_outlets';
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = ['user_id', 'outlet_id','name','merchant_code','address','mobile','email', 'pan', 'aadhaar', 'latitude', 'longitude', 'consent', 'is_active'];

    public function user()
    {
        return $this->hasOne(User::class, 'id', 'user_id');
    }
   

    public static function updateRecord($cond = [], $data = [])
    {
        if (self::where($cond)->update($data)){
            return true;
        }
        return false;
    }

}
