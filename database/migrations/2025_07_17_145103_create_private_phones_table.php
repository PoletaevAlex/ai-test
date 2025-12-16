<?php

use App\Models\DataBanks\DataBank;
use App\Models\User;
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
        Schema::create('private_phones', function (Blueprint $table) {
            $table->id();
            $table->string('value');
            $table->foreignIdFor(User::class);
            $table->foreignIdFor(DataBank::class);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('private_phones');
    }
};
