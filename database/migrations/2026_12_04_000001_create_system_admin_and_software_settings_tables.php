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
        Schema::create('system_admins', function (Blueprint $table) {
            $table->id();
            // Constant singleton key enforced at DB level to guarantee at most one System Admin account
            $table->string('singleton_key', 32)->default('SYSTEM_ADMIN_SINGLETON')->unique();
            $table->string('name', 150);
            $table->string('email', 150)->unique();
            $table->string('password');
            $table->string('preferred_locale', 10)->default('en');
            $table->timestamp('last_login_at')->nullable();
            $table->string('last_login_ip', 45)->nullable();
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('system_admin_password_reset_tokens', function (Blueprint $table) {
            $table->string('email', 150)->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('software_settings', function (Blueprint $table) {
            $table->id();
            $table->string('singleton_key', 32)->default('DEFAULT_SETTINGS')->unique();
            $table->string('software_name', 150)->nullable();
            $table->string('software_subtitle', 255)->nullable();
            $table->string('primary_color', 20)->default('#75141c');
            $table->string('secondary_color', 20)->default('#d97706');
            $table->string('logo_path', 255)->nullable();
            $table->string('favicon_path', 255)->nullable();
            $table->foreignId('updated_by_system_admin_id')
                ->nullable()
                ->constrained('system_admins')
                ->nullOnDelete();
            $table->timestamps();
        });

        Schema::table('audit_logs', function (Blueprint $table) {
            $table->foreignId('system_admin_id')
                ->nullable()
                ->after('user_id')
                ->constrained('system_admins')
                ->nullOnDelete();
            $table->string('actor_type', 40)
                ->nullable()
                ->after('system_admin_id')
                ->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('audit_logs', function (Blueprint $table) {
            $table->dropConstrainedForeignId('system_admin_id');
            $table->dropColumn('actor_type');
        });

        Schema::dropIfExists('software_settings');
        Schema::dropIfExists('system_admin_password_reset_tokens');
        Schema::dropIfExists('system_admins');
    }
};
