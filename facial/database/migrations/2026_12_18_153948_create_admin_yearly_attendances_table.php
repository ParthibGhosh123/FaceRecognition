<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('admin_yearly_attendances', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('admin_id');
            $table->string('year');
            $table->integer('total_days')->default(365);
            $table->integer('working_days')->default(0);
            $table->integer('present_days')->default(0);
            $table->integer('absent_days')->default(0);
            $table->integer('holiday')->default(0);
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('admin_yearly_attendance');
    }
};