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
        Schema::table('expertise_files', function (Blueprint $table) {
            $table->renameColumn('category_folder_if', 'category_folder_id');
        });
    }

    public function down(): void
    {
        Schema::table('expertise_files', function (Blueprint $table) {
            $table->renameColumn('category_folder_id', 'category_folder_if');
        });
    }
};
