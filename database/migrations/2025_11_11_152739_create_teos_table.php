<?php

use App\Enums\Objects\Design\TeoStatusEnum;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('teos', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(\App\Models\Objects\ObjectModel::class, 'object_id');
            $table->integer('number');
            $table->string('file')->nullable();
            $table->string('file_name')->nullable();
            $table->date('deadline');
            $table->string('status')->default(TeoStatusEnum::LOADED);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('teos');
    }
};
