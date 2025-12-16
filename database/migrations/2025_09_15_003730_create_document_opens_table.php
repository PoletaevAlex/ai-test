<?php

use App\Models\DocumentTemplates\DocumentTemplate;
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
        Schema::create('document_opens', function (Blueprint $table) {
            $table->id();
            $table->integer('number');
            $table->foreignIdFor(DocumentTemplate::class)->nullable();
            $table->foreignIdFor(\App\Models\Objects\ObjectModel::class, 'object_id');
            $table->string('name');
            $table->string('comment')->nullable();
            $table->string('file')->nullable();
            $table->string('file_name')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('document_opens');
    }
};
