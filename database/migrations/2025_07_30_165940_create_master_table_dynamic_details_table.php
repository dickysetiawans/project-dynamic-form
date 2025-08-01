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
        Schema::create('master_table_dynamic_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('master_table_dynamic_id')->constrained('master_table_dynamics');
            $table->string('nama_field');
            $table->string('nama_field_caption');
            $table->string('tipe');
            $table->bigInteger('base_on_table_id')->nullable();
            $table->bigInteger('base_on_value_field_id')->nullable();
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
        Schema::dropIfExists('master_table_dynamic_details');
    }
};
