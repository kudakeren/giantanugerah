<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('brands', function (Blueprint $t) {
            $t->id();
            $t->string('slug', 80)->unique();
            $t->string('name', 80);
            $t->string('category_id', 160)->nullable();
            $t->string('category_en', 160)->nullable();
            $t->text('intro_id')->nullable();
            $t->text('intro_en')->nullable();
            $t->string('image', 190)->nullable();
            $t->unsignedSmallInteger('sort')->default(0);
            $t->boolean('active')->default(true);
            $t->timestamps();
        });

        Schema::create('products', function (Blueprint $t) {
            $t->id();
            $t->foreignId('brand_id')->constrained()->cascadeOnDelete();
            $t->string('name_id', 160);
            $t->string('name_en', 160);
            $t->text('summary_id')->nullable();
            $t->text('summary_en')->nullable();
            $t->string('image', 190)->nullable();
            $t->unsignedSmallInteger('sort')->default(0);
            $t->boolean('active')->default(true);
            $t->timestamps();
        });

        Schema::create('slides', function (Blueprint $t) {
            $t->id();
            $t->string('title_id', 160);
            $t->string('title_en', 160);
            $t->string('text_id', 320)->nullable();
            $t->string('text_en', 320)->nullable();
            $t->string('cta_id', 60)->nullable();
            $t->string('cta_en', 60)->nullable();
            $t->string('cta_url', 190)->nullable();
            $t->string('caption', 160)->nullable();
            $t->string('image', 190)->nullable();
            $t->unsignedSmallInteger('sort')->default(0);
            $t->boolean('active')->default(true);
            $t->timestamps();
        });

        Schema::create('services', function (Blueprint $t) {
            $t->id();
            $t->string('title_id', 120);
            $t->string('title_en', 120);
            $t->string('text_id', 320)->nullable();
            $t->string('text_en', 320)->nullable();
            $t->unsignedSmallInteger('sort')->default(0);
            $t->boolean('active')->default(true);
            $t->timestamps();
        });

        Schema::create('articles', function (Blueprint $t) {
            $t->id();
            $t->string('slug', 120)->unique();
            $t->string('title_id', 190);
            $t->string('title_en', 190);
            $t->string('excerpt_id', 320)->nullable();
            $t->string('excerpt_en', 320)->nullable();
            $t->longText('body_id');
            $t->longText('body_en');
            $t->string('image', 190)->nullable();
            $t->timestamp('published_at')->nullable();
            $t->boolean('active')->default(true);
            $t->timestamps();
        });

        Schema::create('clients', function (Blueprint $t) {
            $t->id();
            $t->string('name', 120);
            $t->string('logo', 190)->nullable();
            $t->unsignedSmallInteger('sort')->default(0);
            $t->boolean('active')->default(true);
            $t->timestamps();
        });

        Schema::create('settings', function (Blueprint $t) {
            $t->string('key', 60)->primary();
            $t->text('value')->nullable();
        });

        Schema::create('inquiries', function (Blueprint $t) {
            $t->id();
            $t->string('name', 120);
            $t->string('company', 160);
            $t->string('email', 190);
            $t->string('phone', 40);
            $t->text('notes')->nullable();
            $t->json('items')->nullable();
            $t->string('locale', 2)->default('id');
            $t->string('status', 20)->default('new');
            $t->string('ip_hash', 64)->nullable();
            $t->timestamps();
            $t->index(['status', 'created_at']);
        });

        Schema::table('users', function (Blueprint $t) {
            $t->boolean('is_admin')->default(false)->after('password');
        });
    }

    public function down(): void
    {
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn('is_admin'));
        foreach (['inquiries', 'settings', 'clients', 'articles', 'services', 'slides', 'products', 'brands'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
