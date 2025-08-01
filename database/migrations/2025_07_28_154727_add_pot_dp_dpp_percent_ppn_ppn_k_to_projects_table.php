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
        Schema::table('project_pembayaran_details', function (Blueprint $table) {
            $table->integer('pot_dp')->default(0)->after('harga_pembayaran');
            $table->integer('dpp')->default(0)->after('pot_dp');
            $table->integer('percent_ppn')->default(0)->after('dpp');
            $table->integer('ppn_k')->default(0)->after('percent_ppn');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('project_pembayaran_details', function (Blueprint $table) {
            //
        });
    }
};
