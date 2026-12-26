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
        Schema::table('permissions', function (Blueprint $table) {
            $table->boolean('is_active')
                ->default(true)
                ->after('description_bn')
                ->index();
        });

        Schema::create('portal_features', function (Blueprint $table) {
            $table->id();
            $table->string('feature_key', 80)->unique();
            $table->string('parent_key', 80)->nullable()->index();
            $table->string('name_en', 120);
            $table->string('name_bn', 120);
            $table->text('description_en')->nullable();
            $table->text('description_bn')->nullable();
            $table->json('route_patterns')->nullable();
            $table->boolean('default_enabled')->default(true);
            $table->boolean('is_active')->default(true)->index();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('portal_feature_settings', function (Blueprint $table) {
            $table->id();
            $table->string('portal_key', 30)->index();
            $table->foreignId('portal_feature_id')
                ->constrained('portal_features')
                ->cascadeOnDelete();
            $table->boolean('is_enabled')->default(true);
            $table->foreignId('updated_by_system_admin_id')
                ->nullable()
                ->constrained('system_admins')
                ->nullOnDelete();
            $table->timestamps();

            $table->unique(['portal_key', 'portal_feature_id'], 'portal_feature_setting_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('portal_feature_settings');
        Schema::dropIfExists('portal_features');

        Schema::table('permissions', function (Blueprint $table) {
            $table->dropColumn('is_active');
        });
    }
};
