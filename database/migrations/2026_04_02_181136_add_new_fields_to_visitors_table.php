<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
   public function up(): void
{
    Schema::table('visitors', function (Blueprint $table) {

        if (!Schema::hasColumn('visitors', 'phone_number')) {
            $table->string('phone_number')->nullable()->after('email');
        }

        if (!Schema::hasColumn('visitors', 'floor_level')) {
            $table->string('floor_level')->nullable()->after('building');
        }

        if (!Schema::hasColumn('visitors', 'visit_time')) {
            $table->string('visit_time')->nullable()->after('visit_date');
        }

        if (!Schema::hasColumn('visitors', 'additional_notes')) {
            $table->text('additional_notes')->nullable()->after('purpose');
        }

    });

    // Drop unused columns separately (VERY IMPORTANT)
    Schema::table('visitors', function (Blueprint $table) {

        if (Schema::hasColumn('visitors', 'company')) {
            $table->dropColumn('company');
        }

        if (Schema::hasColumn('visitors', 'address')) {
            $table->dropColumn('address');
        }

    });
}

    public function down(): void
    {
        Schema::table('visitors', function (Blueprint $table) {
            $table->dropColumn([
                'phone_number',
                'floor_level',
                'visit_time',
                'additional_notes',
            ]);
        });
    }
};
