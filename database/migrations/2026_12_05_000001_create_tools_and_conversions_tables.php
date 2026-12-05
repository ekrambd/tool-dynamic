<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('tool_conversions');
        Schema::dropIfExists('tools');
        Schema::enableForeignKeyConstraints();

        Schema::create('tools', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('category')->default('PDF Tools');
            $table->string('icon')->nullable();
            $table->text('short_description')->nullable();

            // On-Page SEO Fields
            $table->string('meta_title');
            $table->text('meta_description');
            $table->string('primary_keyword');
            $table->string('secondary_keyword')->nullable();
            $table->string('h1_title');
            $table->string('h2_subtitle')->nullable();
            $table->text('aeo_paragraph')->nullable();

            // Structured Content (JSON)
            $table->json('conversion_steps')->nullable();
            $table->json('faqs')->nullable();
            $table->json('outbound_links')->nullable();

            // Image + Alt Text
            $table->string('featured_image')->nullable();
            $table->string('featured_image_alt')->nullable();

            // Status & Analytics
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->unsignedBigInteger('usage_count')->default(0);
            $table->timestamps();
        });

        Schema::create('tool_conversions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tool_id')->constrained('tools')->cascadeOnDelete();
            $table->string('upload_id')->index();
            $table->string('original_filename');
            $table->unsignedBigInteger('file_size')->default(0);
            $table->enum('status', ['uploading', 'processing', 'completed', 'failed'])->default('uploading');
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tool_conversions');
        Schema::dropIfExists('tools');
    }
};
