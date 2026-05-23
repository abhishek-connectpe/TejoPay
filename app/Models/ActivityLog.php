<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    protected $table = 'activity_logs';
    protected $fillable = [
       'url', 'method', 'ip', 'agent', 'user_id', 'type','message', 'updated_by'
    ];
    public function User()
    {
        return $this->belongsTo(User::class);
    }

}
