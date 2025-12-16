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
        Schema::create('data_banks', function (Blueprint $table) {
            $table->id();
            $table->integer('number');
            $table->string('position')->comment('Должность');
            $table->string('fio')->comment('ФИО');
            $table->string('county')->comment('округ')->nullable();
            $table->string('district')->comment('Район')->nullable();
            $table->string('address')->comment('Адрес')->nullable();
            $table->string('phone')->comment('общедоступный телефон');
            $table->string('email')->comment('общедоступный телефон');
            $table->string('contact_person')->comment('контактное лицо')->nullable();

            $table->string('organization')->comment('Организация')->nullable();
            $table->string('designation_organization')->comment('Обозначение организации')->nullable();

            $table->string('type');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('data_banks');
    }
};
