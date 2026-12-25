<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('faqs', function (Blueprint $table) {
            $table->id();
            // Kategori yang masih berisi FAQ tidak boleh dihapus (restrictOnDelete).
            $table->foreignId('faq_category_id')
                ->constrained('faq_categories')
                ->restrictOnDelete();
            $table->string('question');
            $table->string('slug')->unique();
            $table->longText('answer');
            $table->boolean('is_published')->default(false);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index('sort_order');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('faqs');
    }
};
