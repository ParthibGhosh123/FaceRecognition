<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('admin_monthly_attendance', function (Blueprint $table) {
            $table->foreign('admin_id', 'fk_admin_monthly_att_users')
                  ->references('id')->on('users')
                  ->onDelete('cascade')->onUpdate('cascade');
        });
    }
    public function down(): void
    {
        Schema::table('admin_monthly_attendance', function (Blueprint $table) {
            $table->dropForeign('fk_admin_monthly_att_users');
        });
    }
};