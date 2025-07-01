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
        Schema::create('u_g_c_interests', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('ugc_profile_id');
            $table->foreign('ugc_profile_id')->references('id')->on('u_g_c_profiles')
                    ->cascadeOnUpdate()
                    ->restrictOnDelete();
            $table->unsignedBigInteger('interest_id');
            $table->foreign('interest_id')->references('id')->on('interests')
                    ->cascadeOnUpdate()
                    ->restrictOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('u_g_c_interests');
    }
};
