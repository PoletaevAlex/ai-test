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
        Schema::create('tep_objects', function (Blueprint $table) {
            $table->id();
            $table->string('address');
            $table->foreignIdFor(ObjectModel::class, 'object_id');
            $table->json('parameters');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tep_objects');
    }
};
