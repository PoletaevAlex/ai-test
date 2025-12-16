<?php

use App\Models\Contracts\Contract;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('objects', function (Blueprint $table) {
            $table->foreignIdFor(Contract::class)->nullable()->change();
            $table->string('subject')->nullable()->change();
            $table->string('number')->nullable()->change();
            $table->date('date')->nullable()->change();
            $table->decimal('amount', 14,2)->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('objects', function (Blueprint $table) {
            $table->foreignIdFor(Contract::class)->nullable(false)->change();
            $table->string('subject')->nullable(false)->change();
            $table->string('number')->nullable(false)->change();
            $table->date('date')->nullable(false)->change();
            $table->decimal('amount', 14,2)->nullable(false)->change();
        });
    }
};
