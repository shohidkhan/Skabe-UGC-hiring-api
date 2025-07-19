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
        Schema::create('extra_video_lengths', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('video_quantity_id');
            $table->foreign('video_quantity_id')->references('id')->on('video_quantities')
                    ->cascadeOnDelete()->cascadeOnUpdate();
            $table->string('title');
            $table->integer('percentage');
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('extra_video_lengths');
    }
};
