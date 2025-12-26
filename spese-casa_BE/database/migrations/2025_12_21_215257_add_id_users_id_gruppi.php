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
        Schema::table('gruppi_users', function (Blueprint $table) {
            //
            $table->foreign('id_gruppi')
                  ->references('id_gruppi')
                  ->on('gruppi');
            $table->foreign('id_users')
                  ->references('id_users')
                  ->on('users');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('gruppi_users', function (Blueprint $table) {
            //
            $table->dropForeign(['id_users', 'id_gruppi']);
        });
    }
};
