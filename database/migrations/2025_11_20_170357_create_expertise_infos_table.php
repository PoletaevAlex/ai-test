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
        Schema::create('expertise_infos', function (Blueprint $table) {
            $table->id();
            $table->string('agreement')->nullable();
            $table->string('file_path')->nullable();
            $table->string('file_name')->nullable();
            $table->date('date')->nullable();
            $table->string('number')->nullable();
            $table->string('address')->nullable();
            $table->string('invoice')->nullable();
            $table->decimal('cost')->nullable();
            $table->json('period')->default('[]');
            $table->json('period_additional')->default('[]');
            $table->foreignIdFor(\App\Models\Objects\ObjectModel::class, 'object_id')->constrained('objects');
            $table->foreignIdFor(\App\Models\DataBanks\DataBank::class, 'expert')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('expertise_infos');
    }
};
