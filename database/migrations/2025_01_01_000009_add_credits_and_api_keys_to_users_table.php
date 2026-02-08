<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->decimal('sms_credits', 10, 2)->default(0)->after('password');
            $table->string('api_key', 100)->nullable()->after('sms_credits');
            $table->string('api_key_secret', 100)->nullable()->after('api_key');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['sms_credits', 'api_key', 'api_key_secret']);
        });
    }
};
