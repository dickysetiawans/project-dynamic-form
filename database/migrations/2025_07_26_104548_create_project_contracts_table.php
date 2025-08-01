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
        Schema::create('project_contracts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained('projects');
            $table->decimal('total_value', 18, 2);
            $table->decimal('material_value', 18, 2);
            $table->decimal('service_value', 18, 2);
            $table->decimal('dp_percent', 5, 2);
            $table->decimal('dp_value', 18, 2);
            $table->decimal('retention_percent', 5, 2);
            $table->decimal('retention_value', 18, 2);
            $table->integer('retention_period')->nullable();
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
        Schema::dropIfExists('project_contracts');
    }
};
