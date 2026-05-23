<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KavachPayin extends Model
{
    use HasFactory;
    
     protected $table = 'kavach_payins';
    
     protected $fillable = ['user_id','client_txn_id','cust_name','cust_email','cust_mobile','amount','status','order_id',
            'txn_id',
            'utr',
            'account_no',
            'ifsc',
            'payer_upi_id',
            'payment_mode',
            'npcitxn_id',
            'qrtype',];
            
        public function business()
            {
                return $this->belongsTo(BusinessInfo::class, 'user_id', 'user_id');
            }
        public function userbankinfo()
            {
                return $this->belongsTo(UserBankInfo::class, 'user_id', 'user_id');
            }

        
}
