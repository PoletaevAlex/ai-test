<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('design_status_tzks', function (Blueprint $table) {
            $table->boolean('color')->default(false);
        });
        Schema::table('document_dkns', function (Blueprint $table) {
            $table->boolean('color')->default(false);
        });
        Schema::table('estimates', function (Blueprint $table) {
            $table->boolean('color')->default(false);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('design_status_tzks', function (Blueprint $table) {
            $table->dropColumn('color');
        });
        Schema::table('document_dkns', function (Blueprint $table) {
            $table->dropColumn('color');
        });
        Schema::table('estimates', function (Blueprint $table) {
            $table->dropColumn('color');
        });
    }
};
