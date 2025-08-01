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
        Schema::create('general_headers', function (Blueprint $table) {
            $table->id(); 
            $table->foreignId('project_id')->constrained('projects');
            $table->foreignId('master_data_id')->constrained('master_data');
            $table->string('general_name');
            $table->integer('percent_ppnk')->default(0);
            $table->integer('nilai_ppnk')->default(0);
            $table->integer('total')->default(0);
            $table->integer('nilai_total_dp_general_headers')->default(0);
            $table->integer('percent_ppnk_jurnal_dp')->default(0);
            $table->integer('nilai_ppnk_jurnal_dp')->default(0);
            $table->integer('total_jurnal_dp')->default(0);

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
        Schema::dropIfExists('general_headers');
    }
};
