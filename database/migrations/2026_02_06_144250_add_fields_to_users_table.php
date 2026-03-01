<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('user')->after('email');
            $table->decimal('balance', 15, 2)->default(0)->after('role');
            $table->string('api_id')->nullable()->after('balance');
            $table->string('api_key')->nullable()->after('api_id');
            $table->string('no_whatsapp')->nullable()->after('api_key');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'role',
                'balance',
                'api_id',
                'api_key',
                'no_whatsapp',
            ]);
        });
    }
};
