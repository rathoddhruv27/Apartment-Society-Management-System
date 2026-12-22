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
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'profile_image')) {
                $table->string('profile_image')->nullable();
            }
            if (!Schema::hasColumn('users', 'custom_instructions_about')) {
                $table->text('custom_instructions_about')->nullable();
            }
            if (!Schema::hasColumn('users', 'custom_instructions_respond')) {
                $table->text('custom_instructions_respond')->nullable();
            }
            if (!Schema::hasColumn('users', 'custom_instructions_enabled')) {
                $table->boolean('custom_instructions_enabled')->default(true);
            }
            if (!Schema::hasColumn('users', 'gemini_api_key')) {
                $table->text('gemini_api_key')->nullable();
            }
            if (!Schema::hasColumn('users', 'openai_api_key')) {
                $table->text('openai_api_key')->nullable();
            }
            if (!Schema::hasColumn('users', 'groq_api_key')) {
                $table->text('groq_api_key')->nullable();
            }
            if (!Schema::hasColumn('users', 'deepseek_api_key')) {
                $table->text('deepseek_api_key')->nullable();
            }
            if (!Schema::hasColumn('users', 'anthropic_api_key')) {
                $table->text('anthropic_api_key')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'profile_image',
                'custom_instructions_about',
                'custom_instructions_respond',
                'custom_instructions_enabled',
                'gemini_api_key',
                'openai_api_key',
                'groq_api_key',
                'deepseek_api_key',
                'anthropic_api_key',
            ]);
        });
    }
};
