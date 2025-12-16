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
        Schema::create('contract_managers', function (Blueprint $table) {
            $table->id();
            $table->integer('number');
            $table->foreignIdFor(\App\Models\Objects\ObjectModel::class, 'object_id');
            $table->integer('manager_id');
            $table->string('manager_type');
            $table->json('array_files')->default('{}');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contract_managers');
    }
};
