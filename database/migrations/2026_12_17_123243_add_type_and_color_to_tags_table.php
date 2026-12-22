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
    if (!Schema::hasColumn('tags', 'type')) {
        Schema::table('tags', function (Blueprint $table) {
            $table->string('type')->default('size');
        });
    }

    if (!Schema::hasColumn('tags', 'color')) {
        Schema::table('tags', function (Blueprint $table) {
            $table->string('color')->nullable();
        });
    }
}


    /**
     * Reverse the migrations.
     */
public function down(): void
{
    Schema::table('tags', function (Blueprint $table) {
        $table->dropColumn(['type']);
    });
}

};
