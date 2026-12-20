<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('leaves', function (Blueprint $table) {
            // Purono bhul Foreign Key ta tulে dao
            $table->dropForeign(['granted_by']);
            // Ebar users table er sathe jure dao
            $table->foreign('granted_by')->references('id')->on('users')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('leaves', function (Blueprint $table) {
            $table->dropForeign(['granted_by']);
            $table->foreign('granted_by')->references('id')->on('admins');
        });
    }
};
