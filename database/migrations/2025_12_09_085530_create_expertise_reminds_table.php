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
        Schema::create('expertise_reminds', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(\App\Models\Objects\ObjectModel::class, 'object_id');
            $table->foreignIdFor(\App\Models\User::class, 'user_id');
            $table->unsignedInteger('notification_days');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('expertise_reminds');
    }
};
