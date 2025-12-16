<?php

use App\Models\Contracts\Contract;
use App\Models\DataBanks\Customer;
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
        Schema::create('objects', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Customer::class);
            $table->foreignIdFor(Contract::class);
            $table->string('subject');
            $table->string('county');
            $table->string('district');
            $table->string('address');
            $table->string('number');
            $table->date('date');
            $table->decimal('amount');
            $table->date('start_job');
            $table->date('end_job');
            $table->string('file')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('objects');
    }
};
