<?php

use App\Models\Objects\Design\Estimate;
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
        Schema::create('estimates', function (Blueprint $table) {
            $table->id();
            $table->string('file_name')->nullable();
            $table->string('file_path')->nullable();
            $table->string('cipher');
            $table->integer('part');
            $table->integer('version');
            $table->string('status');
            $table->date('date_remark')->nullable();
            $table->string('file_remark_name')->nullable();
            $table->string('file_remark_path')->nullable();
            $table->text('remark')->nullable();
            $table->string('status_completed')->nullable();
            $table->boolean('agreed')->default(false);
            $table->foreignIdFor(Estimate::class, 'parent_id')->nullable();
            $table->foreignIdFor(\App\Models\Objects\ObjectModel::class, 'object_id')->constrained('objects');
            $table->boolean('draft')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('estimates');
    }
};
