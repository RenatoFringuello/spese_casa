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
        Schema::create('gruppi_users', function (Blueprint $table) {
            $table->id('id_gruppi_users');
            $table->bigInteger('id_gruppi')->nullable(false);
            $table->bigInteger('id_users')->nullable(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gruppi_users');
    }
};
