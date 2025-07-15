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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_id');
            
            $table->unsignedBigInteger('ugc_creator_id');
            $table->foreign('ugc_creator_id')->references('id')->on('u_g_c_profiles')
                ->restrictOnDelete()->cascadeOnUpdate();

            $table->unsignedBigInteger('company_id');
            $table->foreign('company_id')->references('id')->on('company_profiles')
                ->restrictOnDelete()->cascadeOnUpdate();

            $table->unsignedBigInteger('video_length_id');
            $table->foreign('video_length_id')->references('id')->on('video_lengths')
                ->restrictOnDelete()->cascadeOnUpdate();

            $table->unsignedBigInteger('video_file_id');
            $table->foreign('video_file_id')->references('id')->on('video_files')
                ->restrictOnDelete()->cascadeOnUpdate();

            $table->decimal('price');
            $table->date('due_date')->nullable();
            $table->enum('payment_status', ['paid', 'unpaid']);
            $table->enum('status', ['in progress', 'pending', 'completed', 'canceled']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
