<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_roles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('role_id')->constrained('roles')->cascadeOnDelete();
            $table->timestamp('created_at')->nullable()->useCurrent();
            $table->unique(['user_id', 'role_id']);
        });

        Schema::create('pets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('name', 100);
            $table->string('species', 50)->index();
            $table->string('breed', 100)->nullable();
            $table->string('gender', 20)->default('unknown');
            $table->date('date_of_birth')->nullable();
            $table->decimal('weight', 5, 2)->nullable();
            $table->string('color', 100)->nullable();
            $table->text('description')->nullable();
            $table->string('avatar', 255)->nullable();
            $table->string('status', 50)->default('active')->index();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('pet_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pet_id')->constrained('pets')->cascadeOnDelete();
            $table->string('image_url', 255);
            $table->string('caption', 255)->nullable();
            $table->integer('sort_order')->default(0);
            $table->timestamp('created_at')->nullable()->useCurrent();
        });

        Schema::create('pet_health_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pet_id')->constrained('pets')->cascadeOnDelete();
            $table->string('record_type', 50);
            $table->string('title', 200);
            $table->text('description')->nullable();
            $table->string('clinic_name', 200)->nullable();
            $table->date('record_date')->index();
            $table->date('next_due_date')->nullable()->index();
            $table->string('attachment_url', 255)->nullable();
            $table->timestamps();
        });

        Schema::create('health_reminders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pet_id')->constrained('pets')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('title', 200);
            $table->string('reminder_type', 50);
            $table->dateTime('reminder_date')->index();
            $table->string('repeat_type', 50)->nullable()->default('none');
            $table->text('note')->nullable();
            $table->string('status', 50)->default('pending')->index();
            $table->timestamps();
        });

        Schema::create('post_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('slug', 100)->unique();
            $table->string('description', 255)->nullable();
            $table->string('status', 50)->default('active');
            $table->timestamps();
        });

        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('category_id')->nullable()->constrained('post_categories')->nullOnDelete();
            $table->text('content');
            $table->string('visibility', 50)->default('public');
            $table->string('status', 50)->default('active')->index();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('post_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('post_id')->constrained('posts')->cascadeOnDelete();
            $table->string('image_url', 255);
            $table->integer('sort_order')->default(0);
            $table->timestamp('created_at')->nullable()->useCurrent();
        });

        Schema::create('comments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('post_id')->constrained('posts')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('parent_id')->nullable()->constrained('comments')->cascadeOnDelete();
            $table->text('content');
            $table->string('status', 50)->default('active');
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('post_likes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('post_id')->constrained('posts')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->timestamp('created_at')->nullable()->useCurrent();
            $table->unique(['post_id', 'user_id']);
        });

        Schema::create('follows', function (Blueprint $table) {
            $table->id();
            $table->foreignId('follower_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('following_id')->constrained('users')->cascadeOnDelete();
            $table->timestamp('created_at')->nullable()->useCurrent();
            $table->unique(['follower_id', 'following_id']);
        });

        Schema::create('lost_pet_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('pet_id')->nullable()->constrained('pets')->nullOnDelete();
            $table->string('title', 255);
            $table->text('description');
            $table->string('species', 50);
            $table->string('breed', 100)->nullable();
            $table->string('last_seen_address', 255);
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();
            $table->dateTime('lost_date');
            $table->string('contact_phone', 20);
            $table->decimal('reward', 15, 2)->nullable()->default(0);
            $table->string('status', 50)->default('lost')->index();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('adoption_posts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('pet_id')->nullable()->constrained('pets')->nullOnDelete();
            $table->string('title', 255);
            $table->text('description');
            $table->string('species', 50);
            $table->string('breed', 100)->nullable();
            $table->string('age_description', 100)->nullable();
            $table->string('gender', 20)->default('unknown');
            $table->text('health_status')->nullable();
            $table->text('adoption_conditions')->nullable();
            $table->string('contact_phone', 20);
            $table->string('status', 50)->default('available')->index();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('adoption_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('adoption_post_id')->constrained('adoption_posts')->cascadeOnDelete();
            $table->foreignId('requester_id')->constrained('users')->cascadeOnDelete();
            $table->text('message');
            $table->text('living_conditions')->nullable();
            $table->text('experience')->nullable();
            $table->string('contact_phone', 20);
            $table->string('status', 50)->default('pending')->index();
            $table->text('admin_note')->nullable();
            $table->timestamps();
        });

        Schema::create('conversations', function (Blueprint $table) {
            $table->id();
            $table->string('conversation_type', 50)->default('direct');
            $table->timestamps();
        });

        Schema::create('conversation_members', function (Blueprint $table) {
            $table->id();
            $table->foreignId('conversation_id')->constrained('conversations')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->timestamp('joined_at')->nullable()->useCurrent();
            $table->timestamp('last_read_at')->nullable();
            $table->unique(['conversation_id', 'user_id']);
        });

        Schema::create('messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('conversation_id')->constrained('conversations')->cascadeOnDelete();
            $table->foreignId('sender_id')->constrained('users')->cascadeOnDelete();
            $table->string('message_type', 50)->default('text');
            $table->text('content')->nullable();
            $table->string('attachment_url', 255)->nullable();
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
        });

        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('type', 100);
            $table->string('title', 255);
            $table->text('content');
            $table->json('data')->nullable();
            $table->timestamp('read_at')->nullable()->index();
            $table->timestamp('created_at')->nullable()->useCurrent();
        });

        Schema::create('reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reporter_id')->constrained('users')->cascadeOnDelete();
            $table->string('target_type', 100);
            $table->unsignedBigInteger('target_id');
            $table->string('reason', 255);
            $table->text('description')->nullable();
            $table->string('status', 50)->default('pending')->index();
            $table->foreignId('handled_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('handled_at')->nullable();
            $table->timestamps();
            $table->index(['target_type', 'target_id']);
        });

        Schema::create('pet_store_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('slug', 100)->unique();
            $table->string('description', 255)->nullable();
            $table->string('status', 50)->default('active');
            $table->timestamps();
        });

        Schema::create('pet_stores', function (Blueprint $table) {
            $table->id();
            $table->foreignId('owner_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('category_id')->nullable()->constrained('pet_store_categories')->nullOnDelete();
            $table->string('name', 200);
            $table->text('description')->nullable();
            $table->string('phone', 20);
            $table->string('email', 191)->nullable();
            $table->string('website', 255)->nullable();
            $table->string('address', 255);
            $table->string('province_code', 50);
            $table->string('district_code', 50);
            $table->string('ward_code', 50);
            $table->decimal('latitude', 10, 8);
            $table->decimal('longitude', 11, 8);
            $table->string('opening_hours', 255)->nullable();
            $table->string('status', 50)->default('pending')->index();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('pet_store_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pet_store_id')->constrained('pet_stores')->cascadeOnDelete();
            $table->string('image_url', 255);
            $table->string('caption', 255)->nullable();
            $table->integer('sort_order')->default(0);
            $table->timestamp('created_at')->nullable()->useCurrent();
        });

        Schema::create('pet_store_services', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pet_store_id')->constrained('pet_stores')->cascadeOnDelete();
            $table->string('service_name', 150);
            $table->text('description')->nullable();
            $table->decimal('price_from', 15, 2)->nullable()->default(0);
            $table->decimal('price_to', 15, 2)->nullable()->default(0);
            $table->string('status', 50)->default('active')->index();
            $table->timestamps();
        });

        Schema::create('pet_store_reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pet_store_id')->constrained('pet_stores')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->unsignedTinyInteger('rating');
            $table->text('content')->nullable();
            $table->string('status', 50)->default('active')->index();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        $tables = [
            'pet_store_reviews',
            'pet_store_services',
            'pet_store_images',
            'pet_stores',
            'pet_store_categories',
            'reports',
            'notifications',
            'messages',
            'conversation_members',
            'conversations',
            'adoption_requests',
            'adoption_posts',
            'lost_pet_reports',
            'follows',
            'post_likes',
            'comments',
            'post_images',
            'posts',
            'post_categories',
            'health_reminders',
            'pet_health_records',
            'pet_images',
            'pets',
            'user_roles',
        ];

        foreach ($tables as $table) {
            Schema::dropIfExists($table);
        }
    }
};
