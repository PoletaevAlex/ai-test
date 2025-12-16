<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('login')->nullable();
            $table->string('image')->nullable();
            $table->string('password');
            $table->string('name');
            $table->date('date_of_birth')->nullable();
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('position')->nullable();
            $table->string('passport_series')->nullable();
            $table->string('passport_issued')->nullable();
            $table->date('passport_date')->nullable();
            $table->string('passport_code')->nullable();
            $table->string('address')->nullable();
            $table->string('comment')->nullable();
            $table->string('active')->default(\App\Enums\ActiveEnum::ACTIVE->value);
            $table->rememberToken();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
