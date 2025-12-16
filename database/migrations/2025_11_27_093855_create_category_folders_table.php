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
        Schema::create('category_folders', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->integer('sort');
            $table->string('system')->nullable();
            $table->foreignIdFor(\App\Models\Folders\CategoryFolder::class, 'parent_id')->nullable();
            $table->foreignIdFor(\App\Models\Objects\ObjectModel::class, 'object_id')->nullable();
            $table->string('type');
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('system_category_folders', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->integer('sort')->nullable();
            $table->string('type');
            $table->string('system');
            $table->foreignIdFor(\App\Models\Folders\CategoryFolder::class, 'parent_id')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('system_category_folders');
        Schema::dropIfExists('category_folders');
    }
};
