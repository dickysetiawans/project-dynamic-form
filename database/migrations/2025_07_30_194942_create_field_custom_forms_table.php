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
        Schema::create('field_custom_forms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('custom_id')->constrained('custom_forms');
            $table->string('field_name');
            $table->string('field_caption');
            $table->string('type');
            $table->string('f_readonly');
            $table->string('f_hidden');
            $table->string('f_show_in_list');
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
        Schema::dropIfExists('field_custom_forms');
    }
};
