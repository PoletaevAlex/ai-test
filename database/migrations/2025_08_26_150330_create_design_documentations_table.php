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
        Schema::create('design_documentations', function (Blueprint $table) {
            $table->id();
            $table->integer('number');
            $table->string('name');
            $table->date('date')->nullable();
            $table->foreignIdFor(\App\Models\Objects\ObjectModel::class, 'object_id');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('design_documentations');
    }
};
