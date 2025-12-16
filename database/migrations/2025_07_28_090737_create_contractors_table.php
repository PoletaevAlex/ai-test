<?php

use App\Models\DataBanks\Customer;
use App\Models\DataBanks\DataBank;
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
        Schema::create('contracts', function (Blueprint $table) {
            $table->id();
            $table->integer('system_number');
            $table->date('date');
            $table->string('subject');
            $table->string('number');
            $table->foreignIdFor(Customer::class);
            $table->foreignIdFor(DataBank::class);
            $table->date('start_job');
            $table->date('end_job');
            $table->decimal('amount');
            $table->string('file')->nullable();
            $table->string('type')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contracts');
    }
};
