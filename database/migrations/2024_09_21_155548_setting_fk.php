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
        Schema::table('blogs', function (Blueprint $table) {
            $table->foreign('user_id')->references('id')->on('users');
            $table->foreign('category')->references('id')->on('categories');
        });

        Schema::table('comments', function (Blueprint $table) {
            $table->foreign('user_id')->references('id')->on('users');
            $table->foreign('blog_id')->references('id')->on('blogs');
        });

        Schema::table('polls', function (Blueprint $table) {
            $table->foreign('blog_id')->references('id')->on('blogs');
        });

        Schema::table('poll_options', function (Blueprint $table) {
            $table->foreign('poll_id')->references('id')->on('polls');
        });

        Schema::table('poll_votes', function (Blueprint $table) {
            $table->foreign('poll_id')->references('id')->on('polls');
            $table->foreign('option_id')->references('id')->on('poll_options');
            $table->foreign('user_id')->references('id')->on('users');
        });
        
        Schema::table('categories', function (Blueprint $table) {
            $table->foreign('creator_id')->references('id')->on('users');
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
