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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('ugc_creator_id');
            $table->foreign('ugc_creator_id')->references('id')->on('u_g_c_profiles')
                    ->restrictOnDelete()->cascadeOnUpdate();
            $table->string('ad_name');
            $table->string('video_type');
            $table->unsignedBigInteger('video_length_id');
            $table->foreign('video_length_id')->references('id')->on('video_lengths')
                    ->restrictOnDelete()->cascadeOnUpdate();
            $table->string('quantity');
            $table->integer('revision');
            $table->unsignedBigInteger('language_id');
            $table->foreign('language_id')->references('id')->on('languages')->onDelete('restrict')->onUpdate('cascade');
            $table->integer('delivery_length');
            $table->decimal('price',8);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
