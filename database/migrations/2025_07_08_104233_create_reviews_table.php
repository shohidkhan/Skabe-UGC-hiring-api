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
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('ugc_creator_id');
            $table->foreign('ugc_creator_id')->references('id')->on('u_g_c_profiles')
                ->restrictOnDelete()->cascadeOnUpdate();
            $table->unsignedBigInteger('company_id');
            $table->foreign('company_id')->references('id')->on('company_profiles')
                ->restrictOnDelete()->cascadeOnUpdate();
            $table->integer('rating');
            $table->string('review');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};
