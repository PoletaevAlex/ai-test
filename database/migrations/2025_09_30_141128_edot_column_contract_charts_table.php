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
        Schema::table('contract_charts', function (Blueprint $table) {
            $table->text('name')->change();
        });

        Schema::table('objects', function (Blueprint $table) {
            $table->decimal('design_doc_cost', 14,2)->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('contract_charts', function (Blueprint $table) {
            //
        });
    }
};
