<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'phone_number')) {
                $table->string('phone_number', 11)->nullable()->after('email');
            }

            if (!Schema::hasColumn('users', 'pending_name')) {
                $table->string('pending_name')->nullable()->after('name');
            }

            if (!Schema::hasColumn('users', 'pending_email')) {
                $table->string('pending_email')->nullable()->after('email');
            }

            if (!Schema::hasColumn('users', 'pending_phone_number')) {
                $table->string('pending_phone_number', 11)->nullable()->after('phone_number');
            }

            if (!Schema::hasColumn('users', 'profile_otp_code')) {
                $table->string('profile_otp_code', 6)->nullable()->after('otp_code');
            }

            if (!Schema::hasColumn('users', 'profile_otp_expires_at')) {
                $table->timestamp('profile_otp_expires_at')->nullable()->after('profile_otp_code');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'phone_number',
                'pending_name',
                'pending_email',
                'pending_phone_number',
                'profile_otp_code',
                'profile_otp_expires_at',
            ]);
        });
    }
};
