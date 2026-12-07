<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('farmer_applications', function (Blueprint $table) {
            $table->id('id_application');
            $table->foreignId('id_user')
                ->constrained('user', 'id_user')
                ->onDelete('cascade');
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->string('whatsapp_number', 20);
            $table->string('address', 255);
            // Maks 100 karena farm.name_farm juga string(100).
            $table->string('farm_name', 100);
            $table->string('farm_location', 255);
            $table->text('farm_description')->nullable();
            $table->string('farm_photo')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->foreignId('reviewed_by')
                ->nullable()
                ->constrained('admin', 'id_admin')
                ->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();

            $table->index(['id_user', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('farmer_applications');
    }
};
