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
        Schema::table('design_documentations', function (Blueprint $table) {
            $table->foreignIdFor(\App\Models\User::class)->nullable();
            $table->date('completion_date')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('design_documentations', function (Blueprint $table) {
            $table->dropColumn(['user_id', 'completion_date']);
        });
    }
};
