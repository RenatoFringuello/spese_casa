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
        Schema::table('spese', function (Blueprint $table) {
            //
            $table->foreign('id_users')
                  ->references('id_users')
                  ->on('users');
            $table->foreign('id_articoli')
                  ->references('id_articoli')
                  ->on('articoli');
            $table->foreign('id_gruppi_users')
                  ->references('id_gruppi_users')
                  ->on('gruppi_users');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('spese', function (Blueprint $table) {
            //
            $table->dropForeign(['id_users', 'id_articoli', 'id_gruppi_users']);
        });
    }
};
