<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
       Schema::table('kavach_payins', function (Blueprint $table) {
        $table->string('order_id')->after('status');
        $table->string('txn_id')->after('order_id');
        $table->string('utr')->after('txn_id');
        $table->string('account_no')->after('utr')->nullable();
        $table->string('ifsc')->after('account_no')->nullable();
        $table->string('payer_upi_id')->after('ifsc')->nullable();
        $table->string('payment_mode')->after('payer_upi_id')->nullable();
        $table->string('npcitxn_id')->after('payment_mode')->nullable();
        $table->string('qrtype')->after('npcitxn_id')->nullable();
    });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('kavach_payins', function (Blueprint $table) {
            $table->dropColumn([
            'order_id',
            'txn_id',
            'utr',
            'account_no',
            'ifsc',
            'payer_upi_id',
            'payment_mode',
            'npcitxn_id',
            'qrtype',
        ]);
      });
    }
};
