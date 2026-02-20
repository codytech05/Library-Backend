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
        Schema::create('issue_books', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('ISSUE_ID');
            $table->unsignedBigInteger('BOOK_ID');
            $table->timestamps();

            $table->foreign('ISSUE_ID')
                ->references('id')
                ->on('issues')
                ->onDelete('cascade');

            $table->foreign('BOOK_ID')
                ->references('id')
                ->on('books');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('issue_books');
    }
};
