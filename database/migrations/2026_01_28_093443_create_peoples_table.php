<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up(): void
    {
        Schema::create('peoples', function (Blueprint $table) {
            $table->id(); // Primary Key and Auto-increment
            $table->string('USERNAME');   
            $table->string('PASSWORD');   
            $table->timestamps(); // in database auto created_at and updated_at
        });
    }
 
    public function down(): void
    {
        Schema::dropIfExists('peoples');
    }
};



