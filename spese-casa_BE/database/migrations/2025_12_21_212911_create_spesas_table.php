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
        Schema::create('spese', function (Blueprint $table) {
            $table->id('id_spese');
            $table->bigInteger('id_articoli')->nullable(false);
            $table->bigInteger('id_users')->nullable(false);
            $table->bigInteger('id_gruppi_users')->nullable(false);
            $table->integer('num_quantita')->nullable(false);
            $table->decimal('imp_prezzo')->nullable(false);
            $table->timestamp('data_riferimento')->nullable(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('spese');
    }
};
