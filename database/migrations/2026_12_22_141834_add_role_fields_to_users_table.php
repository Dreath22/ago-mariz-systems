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
            $table->string('business_name')->nullable()->after('name');
            $table->string('phone')->nullable()->after('business_name');
            $table->text('address')->nullable()->after('phone');
            $table->enum('role', ['admin', 'staff', 'customer'])->default('customer')->after('password');
            $table->boolean('is_approved')->default(true)->after('role');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['business_name', 'phone', 'address', 'role', 'is_approved']);
        });
    }
};
