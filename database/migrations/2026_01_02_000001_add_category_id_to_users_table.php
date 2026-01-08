<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('users')) {
            return;
        }

        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'category_id')) {
                $table->unsignedBigInteger('category_id')->default(1)->after('id');
            }
        });

        DB::table('users')->whereNull('category_id')->update(['category_id' => 1]);

        Schema::table('users', function (Blueprint $table) {
            try {
                $table->foreign('category_id')->references('id')->on('categories');
            } catch (\Exception $e) {
            }

            try {
                $table->index('category_id');
            } catch (\Exception $e) {
            }
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('users')) {
            return;
        }

        Schema::table('users', function (Blueprint $table) {
            try {
                $table->dropForeign(['category_id']);
            } catch (\Exception $e) {
            }

            try {
                $table->dropIndex(['category_id']);
            } catch (\Exception $e) {
            }

            if (Schema::hasColumn('users', 'category_id')) {
                $table->dropColumn('category_id');
            }
        });
    }
};
