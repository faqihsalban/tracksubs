<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('vendors', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->constrained()->cascadeOnDelete();
        });

        // Backfill: assign existing vendors to the earliest user so none is ownerless.
        $earliestUserId = DB::table('users')->orderBy('id')->value('id');

        if ($earliestUserId !== null) {
            DB::table('vendors')->whereNull('user_id')->update(['user_id' => $earliestUserId]);
        }

        // Vendors are unique per user, not globally.
        Schema::table('vendors', function (Blueprint $table) {
            $table->dropUnique('vendors_name_unique');
            $table->unique(['user_id', 'name']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('vendors', function (Blueprint $table) {
            $table->dropUnique(['user_id', 'name']);
            $table->unique('name');
        });

        Schema::table('vendors', function (Blueprint $table) {
            $table->dropConstrainedForeignId('user_id');
        });
    }
};
