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
        Schema::create('tools', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained();
            $table->foreignId('category_id')->constrained();
            $table->foreignId('subcategory_id')->nullable()->constrained('subcategories');
            $table->string('tool_name')->unique();
            $table->string('tool_slug')->unique();
            $table->string('meta_title');
            $table->text('meta_description');
            $table->string('image')->nullable();
            $table->string('image_alt_text')->nullable();
            $table->string('hash_tags')->nullable();
            $table->string('max_file_size')->nullable();
            $table->enum('file_size_unit', ['mb', 'gb'])->nullable();
            $table->text('blog_text')->nullable();
            $table->string('faq_question_one')->nullable();
            $table->text('faq_question_one_answer')->nullable();
            $table->string('faq_question_two')->nullable();
            $table->text('faq_question_two_answer')->nullable();
            $table->string('faq_question_three')->nullable();
            $table->text('faq_question_three_answer')->nullable();
            $table->string('faq_question_fourth')->nullable();
            $table->text('faq_question_fourth_answer')->nullable();
            $table->string('faq_question_fifth')->nullable();
            $table->text('faq_question_fifth_answer')->nullable();
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tools');
    }
};
