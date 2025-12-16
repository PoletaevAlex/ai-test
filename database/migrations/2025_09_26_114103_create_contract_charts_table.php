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
        Schema::create('contract_charts', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->integer('order')->nullable();
            $table->foreignIdFor(\App\Models\Objects\ObjectModel::class, 'object_id');
            $table->foreignIdFor(\App\Models\Objects\Gpr\ContractChart::class, 'parent_id')->nullable();

            $table->decimal('cost', 14,2)->nullable();
            $table->date('start_time')->nullable();
            $table->date('end_time')->nullable();
            $table->date('real_start')->nullable();
            $table->date('real_end')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contract_charts');
    }
};
