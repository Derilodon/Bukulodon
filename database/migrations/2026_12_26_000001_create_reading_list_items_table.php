<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reading_list_items', function (Blueprint $table) {
            $table->id();
            $table->string('open_library_key', 32)->unique();
            $table->string('title');
            $table->string('authors', 500)->nullable();
            $table->unsignedSmallInteger('first_publish_year')->nullable();
            $table->unsignedBigInteger('cover_id')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reading_list_items');
    }
};
