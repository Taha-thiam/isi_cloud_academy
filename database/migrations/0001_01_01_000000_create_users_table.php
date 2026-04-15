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
        // Table 'users' personnalisée pour ISI Cloud Academy
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('login', 100)->unique();
            $table->string('password');
            $table->string('firstname', 100);
            $table->string('lastname', 100);
            $table->enum('niveau', ['bachelor', 'master', 'admin'])->default('bachelor');
            $table->enum('role', ['student', 'admin'])->default('student');
            $table->string('classe', 150)->nullable();
            $table->unsignedInteger('xp')->default(0);
            $table->unsignedSmallInteger('level')->default(1);
            $table->boolean('active')->default(true);
            $table->rememberToken();
            $table->timestamps();
            $table->softDeletes();

            $table->index('niveau');
            $table->index('role');
            $table->index('classe');
            $table->index('active');
        });

        // Les tables Laravel par défaut ne sont pas nécessaires pour cette application
        // car la gestion de session est faite via le HTML/JS et le login est custom.
        // On peut les omettre ou les garder vides, mais il est plus propre de ne pas les créer.
        // Cependant, si vous voulez garder la table `sessions` de Laravel pour la compatibilité,
        // vous pouvez décommenter la section ci-dessous.

        /*
        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
        */
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        // Schema::dropIfExists('sessions');
    }
};
