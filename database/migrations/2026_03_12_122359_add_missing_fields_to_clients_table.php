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
        Schema::table('clients', function (Blueprint $table) {
            $table->enum('genre', ['femme', 'homme', 'autre'])->nullable();
            $table->string('photo_profil')->nullable();
            $table->boolean('consentement_sms')->default(false);
            $table->boolean('consentement_email')->default(false);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('clients', function (Blueprint $table) {
            $table->dropColumn(['genre', 'photo_profil', 'consentement_sms', 'consentement_email']);
        });
    }
};
