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
        Schema::create('additional_agreements', function (Blueprint $table) {
            $table->id();
            $table->integer('number')->default(null)->nullable();
            $table->string('name');
            $table->string('file')->nullable();
            $table->string('file_name')->nullable();
            $table->string('type');
            $table->date('final_date');
            $table->foreignIdFor(ObjectModel::class, 'object_id');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('additional_agreements');
    }
};
