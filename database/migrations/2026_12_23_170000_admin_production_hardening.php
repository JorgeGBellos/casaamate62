<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('is_admin')->default(false)->after('password');
        });

        Schema::table('contact_inquiries', function (Blueprint $table) {
            $table->timestamp('read_at')->nullable()->after('message');
        });

        Schema::table('volunteer_inquiries', function (Blueprint $table) {
            $table->timestamp('read_at')->nullable()->after('month');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('is_admin');
        });

        Schema::table('contact_inquiries', function (Blueprint $table) {
            $table->dropColumn('read_at');
        });

        Schema::table('volunteer_inquiries', function (Blueprint $table) {
            $table->dropColumn('read_at');
        });
    }
};
