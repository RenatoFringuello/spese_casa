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
        Schema::table('users', function (Blueprint $table) {
            //
            $table->renameColumn('id', 'id_users');
            $table->renameColumn('name', 'den_nome');
            $table->renameColumn('email', 'den_email');
        });
    }
    
    /**
     * Reverse the migrations.
    */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            //
            $table->renameColumn('id_users', 'id');
            $table->renameColumn('den_nome', 'name');
            $table->renameColumn('den_email', 'email');
        });
    }
};
