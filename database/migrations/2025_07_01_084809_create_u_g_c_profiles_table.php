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
        Schema::create('u_g_c_profiles', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')->references('id')->on('users')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
            $table->unsignedBigInteger('category_id');
            $table->foreign('category_id')->references('id')->on('categories')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
            $table->json('pets')->nullable();
            $table->string('gender')->nullable();
            $table->text('bio')->nullable();
            $table->string('age')->nullable();
            $table->string('diet')->nullable();
            $table->integer('views')->nullable()->default(0);
            $table->string('stripe_account_id')->nullable();
            $table->enum('stripe_account_status', ['Enabled', 'Rejected', 'pending'])->default('pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('u_g_c_profiles');
    }
};
