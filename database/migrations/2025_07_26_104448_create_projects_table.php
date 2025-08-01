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
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('project_name');
            $table->integer('total_nilai_kontrak')->default(0);
            $table->integer('percent_material')->default(0);
            $table->integer('harga_material')->default(0);
            $table->integer('percent_jasa')->default(0);
            $table->integer('harga_jasa')->default(0);
            $table->integer('percent_retensi')->default(0);
            $table->integer('harga_retensi')->default(0);
            $table->integer('percent_dp')->default(0);
            $table->integer('harga_dp')->default(0);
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
        Schema::dropIfExists('projects');
    }
};
    