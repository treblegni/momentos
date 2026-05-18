<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('albums', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->text('description')->nullable();
            $table->foreignId('cover_image_id')->nullable()->constrained('images')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('album_image', function (Blueprint $table) {
            $table->foreignId('album_id')->constrained()->cascadeOnDelete();
            $table->foreignId('image_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('position')->default(0);
            $table->timestamp('created_at')->useCurrent();
            $table->primary(['album_id', 'image_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('album_image');
        Schema::dropIfExists('albums');
    }
};
