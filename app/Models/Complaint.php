<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Complaint extends Model
{
    protected $fillable = ['product', 'subject', 'description', 'solution', 'transaction_id','complaint_id', 'status', 'user_id', 'resolve_id'];

    public $with = ['user', 'resolver', 'complaintsubject','complaintreport'];

    public function user(){
        return $this->belongsTo('App\Models\User');
    }

    public function resolver(){
        return $this->belongsTo('App\Models\User', 'resolve_id');
    }
    

    public function complaintreport(){
        return $this->belongsTo('App\Models\Report', 'transaction_id');
    }

    public function complaintsubject(){
        return $this->belongsTo('App\Models\Complaintsubject', 'subject');
    }
}
