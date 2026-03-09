<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('contracts', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('collaborator_id');
            $table->enum('contract_type', ['fijo', 'indefinido', 'prestacion de servicios']);
            $table->date('start_date');
            $table->date('end_date')->nullable(true);
            $table->string('position');
            $table->float('salary');
            $table->enum('status', ['activado', 'finalizado', 'terminacion anticipada']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contracts');
    }
};
