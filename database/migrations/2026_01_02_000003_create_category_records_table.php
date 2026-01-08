<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('category_records')) {
            Schema::create('category_records', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->unsignedBigInteger('user_id');
                $table->unsignedBigInteger('client_id')->nullable();
                $table->unsignedBigInteger('category_id');
                $table->string('record_type', 50);
                $table->json('data');
                $table->timestamps();

                $table->index(['user_id', 'record_type']);
                $table->index(['client_id', 'record_type']);
                $table->index('category_id');

                $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
                $table->foreign('client_id')->references('id')->on('clients')->onDelete('cascade');
                $table->foreign('category_id')->references('id')->on('categories');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('category_records');
    }
};
