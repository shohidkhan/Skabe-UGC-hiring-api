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
        Schema::create('user_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')->references('id')->on('users')
                    ->cascadeOnUpdate()
                    ->restrictOnDelete();
            $table->unsignedBigInteger('currency_id');
            $table->foreign('currency_id')->references('id')->on('currencies')
                    ->cascadeOnUpdate()
                    ->restrictOnDelete();
            $table->unsignedBigInteger('country_id');
            $table->foreign('country_id')->references('id')->on('countries')
                    ->cascadeOnUpdate()
                    ->restrictOnDelete();
            $table->string('address')->nullable();
            $table->string('postal_code')->nullable();
            $table->string('state')->nullable();
            $table->string('description_language')->nullable();
            $table->string('native_language')->nullable();

            $table->date('registration_date')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_details');
    }
};
