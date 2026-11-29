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
        Schema::table('criterias', function (Blueprint $table) {
            $table->boolean('is_for_guru')->default(false)->after('order_index');
        });

        Schema::table('categories', function (Blueprint $table) {
            $table->boolean('is_for_guru')->default(false)->after('description');
        });

        // Set default access for existing criteria/categories previously used by guru
        DB::table('criterias')->where('id', 4)->update(['is_for_guru' => true]);
        DB::table('categories')->whereIn('id', [4, 5])->update(['is_for_guru' => true]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('criterias', function (Blueprint $table) {
            $table->dropColumn('is_for_guru');
        });

        Schema::table('categories', function (Blueprint $table) {
            $table->dropColumn('is_for_guru');
        });
    }
};
