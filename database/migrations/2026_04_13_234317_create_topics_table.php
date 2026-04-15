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
        Schema::create('topics', function (Blueprint $table) {
            $table->id();

            // Clé courte ex: 'cloud_public', 'ec2', 'iam', 's3'...
            $table->string('slug', 60)->unique();

            // Nom affiché ex: "Cloud Public (AWS)"
            $table->string('label', 120);

            // Emoji ex: "☁️"
            $table->string('icon', 10)->nullable();

            // Couleur hex ex: "#2563eb"
            $table->string('color', 20)->nullable();

            $table->boolean('active')->default(true);
            $table->unsignedSmallInteger('sort_order')->default(0);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('topics');
    }
};
