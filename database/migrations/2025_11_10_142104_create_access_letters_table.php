<?php

use App\Models\DataBanks\DataBank;
use App\Models\DocumentTemplates\DocumentTemplate;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('access_letters', function (Blueprint $table) {
            $table->id();
            $table->integer('number');
            $table->foreignIdFor(\App\Models\Objects\ObjectModel::class, 'object_id');
            $table->string('file')->nullable();
            $table->string('file_name')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('access_letters');
    }
};
