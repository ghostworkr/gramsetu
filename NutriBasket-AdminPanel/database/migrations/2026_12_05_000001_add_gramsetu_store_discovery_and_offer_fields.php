<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('stores', function (Blueprint $table) {
            if (!Schema::hasColumn('stores', 'village')) $table->string('village', 120)->nullable();
            if (!Schema::hasColumn('stores', 'block')) $table->string('block', 120)->nullable();
            if (!Schema::hasColumn('stores', 'district')) $table->string('district', 120)->nullable();
            if (!Schema::hasColumn('stores', 'state')) $table->string('state', 120)->nullable();
            if (!Schema::hasColumn('stores', 'pincode')) $table->string('pincode', 12)->nullable();
            if (!Schema::hasColumn('stores', 'landmark')) $table->string('landmark', 255)->nullable();
            if (!Schema::hasColumn('stores', 'address_line')) $table->string('address_line', 255)->nullable();
            if (!Schema::hasColumn('stores', 'google_place_id')) $table->string('google_place_id', 255)->nullable();
            if (!Schema::hasColumn('stores', 'google_maps_url')) $table->text('google_maps_url')->nullable();
            if (!Schema::hasColumn('stores', 'business_description')) $table->text('business_description')->nullable();
            if (!Schema::hasColumn('stores', 'public_contact_enabled')) $table->boolean('public_contact_enabled')->default(false);
        });

        Schema::table('items', function (Blueprint $table) {
            if (!Schema::hasColumn('items', 'offer_enabled')) $table->boolean('offer_enabled')->default(false);
            if (!Schema::hasColumn('items', 'offer_label')) $table->string('offer_label', 100)->nullable();
            if (!Schema::hasColumn('items', 'offer_starts_at')) $table->dateTime('offer_starts_at')->nullable();
            if (!Schema::hasColumn('items', 'offer_ends_at')) $table->dateTime('offer_ends_at')->nullable();
        });

        Schema::table('subscription_packages', function (Blueprint $table) {
            if (!Schema::hasColumn('subscription_packages', 'marketing_tier')) $table->string('marketing_tier', 20)->default('starter');
            if (!Schema::hasColumn('subscription_packages', 'marketing_entitlements')) $table->json('marketing_entitlements')->nullable();
        });

        Schema::table('store_subscriptions', function (Blueprint $table) {
            if (!Schema::hasColumn('store_subscriptions', 'marketing_tier')) $table->string('marketing_tier', 20)->default('starter');
            if (!Schema::hasColumn('store_subscriptions', 'marketing_entitlements')) $table->json('marketing_entitlements')->nullable();
        });

        Schema::create('store_marketing_campaigns', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('store_id')->index();
            $table->string('campaign_type', 40);
            $table->string('title', 180);
            $table->text('message')->nullable();
            $table->string('image')->nullable();
            $table->unsignedBigInteger('category_id')->nullable()->index();
            $table->string('target_zone_ids', 500)->nullable();
            $table->dateTime('starts_at')->nullable();
            $table->dateTime('ends_at')->nullable();
            $table->string('status', 20)->default('draft')->index();
            $table->unsignedInteger('impressions')->default(0);
            $table->unsignedInteger('clicks')->default(0);
            $table->json('metadata')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('store_marketing_campaigns');

        foreach (['store_subscriptions' => ['marketing_tier', 'marketing_entitlements'],
                  'subscription_packages' => ['marketing_tier', 'marketing_entitlements'],
                  'items' => ['offer_enabled', 'offer_label', 'offer_starts_at', 'offer_ends_at'],
                  'stores' => ['village', 'block', 'district', 'state', 'pincode', 'landmark', 'address_line', 'google_place_id', 'google_maps_url', 'business_description', 'public_contact_enabled']] as $tableName => $columns) {
            if (!Schema::hasTable($tableName)) continue;
            foreach ($columns as $column) {
                if (Schema::hasColumn($tableName, $column)) {
                    Schema::table($tableName, function (Blueprint $table) use ($column) {
                        $table->dropColumn($column);
                    });
                }
            }
        }
    }
};
