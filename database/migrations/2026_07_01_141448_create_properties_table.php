<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('properties', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('city_id')->constrained()->restrictOnDelete();
            $table->foreignId('property_type_id')->constrained()->restrictOnDelete();

            // Informations générales
            $table->string('title');
            $table->string('slug')->unique();
            $table->longText('description');
            $table->enum('transaction_type', ['vente', 'location']);
            $table->decimal('price', 14, 2);
            $table->string('currency', 3)->default('MAD');
            $table->unsignedInteger('surface')->nullable();
            $table->unsignedTinyInteger('bedrooms')->nullable();
            $table->unsignedTinyInteger('living_rooms')->nullable();
            $table->unsignedTinyInteger('bathrooms')->nullable();
            $table->string('floor')->nullable();
            $table->unsignedSmallInteger('construction_year')->nullable();

            // Localisation
            $table->string('neighborhood')->nullable();
            $table->string('address')->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();

            // Caractéristiques
            $table->boolean('garage')->default(false);
            $table->boolean('garden')->default(false);
            $table->boolean('pool')->default(false);
            $table->boolean('terrace')->default(false);
            $table->boolean('balcony')->default(false);
            $table->boolean('elevator')->default(false);
            $table->boolean('air_conditioning')->default(false);
            $table->boolean('security')->default(false);

            // Publication
            $table->enum('status', ['draft', 'published'])->default('draft');
            $table->boolean('is_active')->default(true);
            $table->boolean('is_featured')->default(false);
            $table->timestamp('published_at')->nullable();
            $table->unsignedInteger('views_count')->default(0);

            // SEO
            $table->string('meta_title')->nullable();
            $table->string('meta_description')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index(['transaction_type', 'status', 'is_active']);
            $table->index(['price']);
            $table->index(['surface']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('properties');
    }
};
