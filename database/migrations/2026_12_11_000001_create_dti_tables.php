<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('digital_services', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('category')->default('Layanan Lainnya'); // E-Learning, Program, Internal Portal, Layanan Lainnya
            $table->text('short_description');
            $table->text('functions')->nullable();
            $table->string('target_users')->nullable();
            $table->text('access_requirements')->nullable();
            $table->string('app_url');
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('guides', function (Blueprint $table) {
            $table->id();
            $table->foreignId('digital_service_id')->nullable()->constrained('digital_services')->nullOnDelete();
            $table->string('category'); // Panduan Pendaftaran, Panduan Akun, Panduan E-Learning, Panduan Program, Panduan Teknis
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('format')->default('web'); // web, pdf, video
            $table->text('summary')->nullable();
            $table->longText('content')->nullable();
            $table->string('pdf_path')->nullable();
            $table->string('pdf_url')->nullable();
            $table->string('video_url')->nullable();
            $table->unsignedInteger('views_count')->default(0);
            $table->boolean('is_popular')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('faqs', function (Blueprint $table) {
            $table->id();
            $table->string('category')->default('Umum');
            $table->string('question');
            $table->text('answer');
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('system_announcements', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('message');
            $table->string('type')->default('update'); // maintenance, update, outage, access, new_service
            $table->boolean('is_active')->default(true);
            $table->timestamp('starts_at')->nullable();
            $table->timestamp('ends_at')->nullable();
            $table->timestamps();
        });

        Schema::create('contact_channels', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email');
            $table->text('description');
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contact_channels');
        Schema::dropIfExists('system_announcements');
        Schema::dropIfExists('faqs');
        Schema::dropIfExists('guides');
        Schema::dropIfExists('digital_services');
    }
};
