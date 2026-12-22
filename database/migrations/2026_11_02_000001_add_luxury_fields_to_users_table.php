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
            $table->string('phone')->nullable()->after('email');
            $table->string('role', 30)->default('customer')->after('password');
            $table->string('tier', 50)->default('Privé Silver')->after('role');
            $table->string('avatar')->nullable()->after('tier');
            $table->string('preferred_family')->nullable()->after('avatar');
            $table->decimal('total_spent', 10, 2)->default(0.00)->after('preferred_family');
            $table->string('status', 20)->default('active')->after('total_spent');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'phone',
                'role',
                'tier',
                'avatar',
                'preferred_family',
                'total_spent',
                'status',
            ]);
        });
    }
};

