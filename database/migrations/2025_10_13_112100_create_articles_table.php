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
        Schema::create('articles', function (Blueprint $table) {
            $table->id();
            $table->string('title',255);
            $table->string('image',255)->nullable();
            $table->text('description')->nullable();
            $table->unsignedBigInteger('views')->default(0); // عدد الزوار
            $table->string('meta_title',255);
            $table->string('og_title',255);
            $table->string('meta_description',500);
            $table->string('og_description',500);
            $table->string('meta_keywords',255);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('articles');
    }
};
