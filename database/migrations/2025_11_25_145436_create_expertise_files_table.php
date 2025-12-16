<?php

use App\Models\Objects\Expertise\ExpertiseFile;
use App\Models\ReferenceBooks\StatusFile;
use App\Models\User;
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
        Schema::create('expertise_files', function (Blueprint $table) {
            $table->id();
            $table->string('file_name')->nullable();
            $table->string('file_path')->nullable();
            $table->string('cipher');
            $table->integer('part');
            $table->integer('version');
            $table->date('date_close')->nullable();
            $table->foreignIdFor(User::class)->nullable();
            $table->foreignIdFor(StatusFile::class);
            $table->foreignIdFor(\App\Models\Objects\ObjectModel::class, 'object_id');
            $table->foreignIdFor(\App\Models\Folders\CategoryFolder::class, 'category_folder_if')->nullable();
            $table->foreignIdFor(ExpertiseFile::class, 'parent_id')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('expertise_files');
    }
};
