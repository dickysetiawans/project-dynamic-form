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
        Schema::create('master_data', function (Blueprint $table) {
            $table->id();
            $table->string('kas');
            $table->string('bank');
            $table->string('piutang_usaha');
            $table->string('piutang_pemegang_saham');
            $table->string('progress_penjualan');
            $table->string('piutang_self_loader');
            $table->string('piutang_karyawan');
            $table->string('piutang_lain_lain');
            $table->string('pengambilan_sementara');            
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
        Schema::dropIfExists('master_data');
    }
};
