<?php

use App\Models\Objects\ObjectModel;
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
        Schema::table('objects', function (Blueprint $table) {
            $table->decimal('length')->nullable();
            $table->decimal('width')->nullable();
            $table->decimal('count_object')->nullable();
            $table->decimal('location')->nullable();
        });
        Schema::create('parameter_towns', function (Blueprint $table) {
            $table->id();
            $table->integer('number');
            $table->foreignIdFor(ObjectModel::class, 'object_id');
            $table->string('name');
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
        Schema::table('objects', function (Blueprint $table) {
            $table->dropColumn(['length','width','count_object','location']);
        });
        Schema::dropIfExists('parameter_towns');
    }
};
