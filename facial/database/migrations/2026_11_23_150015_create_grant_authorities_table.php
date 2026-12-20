<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('grant_authorities', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('organisation_id');
            $table->unsignedBigInteger('user_id');
            $table->string('authority_type'); // Leave Approve
            $table->text('description')->nullable();
            $table->unsignedBigInteger('granted_by')->nullable();
            $table->string('status')->default('active');
            $table->dateTime('expires_at')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('grant_authorities');
    }
};