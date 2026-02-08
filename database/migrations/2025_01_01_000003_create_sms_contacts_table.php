<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sms_contacts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('phone_number', 20);
            $table->string('name', 100)->nullable();
            $table->string('email', 100)->nullable();
            $table->json('tags')->nullable();
            $table->boolean('is_active')->default(true);
            $table->boolean('opt_out')->default(false);
            $table->timestamps();
            
            $table->index(['user_id', 'phone_number']);
            $table->index(['user_id', 'is_active']);
            $table->index(['user_id', 'opt_out']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sms_contacts');
    }
};
