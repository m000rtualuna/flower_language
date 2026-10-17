<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('favorite_posts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_fk')->constrained('users')->onDelete('cascade');
            $table->foreignId('post_fk')->constrained('posts')->onDelete('cascade');
            $table->unique(['user_fk', 'post_fk']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('favorite_posts');
    }
};
