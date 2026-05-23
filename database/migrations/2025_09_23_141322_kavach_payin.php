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
        Schema::create('kavach_payins', function (Blueprint $table) {
            $table->id();
            $table->string('client_txn_id');
            $table->decimal('amount', 10, 2);
            $table->string('cust_name');
            $table->string('cust_email');
            $table->string('cust_mobile');
            $table->string('status')->default('pending'); 
            $table->timestamps(); 
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('kavach_payin');
    }
};
