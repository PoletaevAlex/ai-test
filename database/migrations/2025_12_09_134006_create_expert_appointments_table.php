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
        Schema::create('expert_appointments', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(App\Models\Objects\Expertise\Expert::class, 'expert_id');
            $table->foreignIdFor(App\Models\Objects\ObjectModel::class, 'object_id');
            $table->foreignIdFor(App\Models\User::class, 'user_id');
            $table->dateTime('appointment_date');
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('expert_appointments');
    }
};
