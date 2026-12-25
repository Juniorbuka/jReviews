<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const SYSTEM_EVENTS = [
        'OnJReviewsCreated',
        'OnJReviewsPublished',
        'OnJReviewsUpdated',
        'OnJReviewsDeleted',
    ];

    public function up(): void
    {
        if (!Schema::hasTable('jreviews')) {
            Schema::create('jreviews', function (Blueprint $table): void {
                $table->id();
                $table->unsignedInteger('rid')->index();
                $table->string('name', 120);
                $table->string('email', 160)->nullable();
                $table->text('review');
                $table->text('reply')->nullable();
                $table->string('image', 255)->nullable();
                $table->unsignedTinyInteger('rate')->default(5)->index();
                $table->boolean('active')->default(false)->index();
                $table->string('ip_hash', 64)->nullable();
                $table->timestamps();

                $table->index(['rid', 'active', 'created_at'], 'jreviews_rid_active_created_idx');
            });
        }

        if (!Schema::hasTable('jreviews_ratings')) {
            Schema::create('jreviews_ratings', function (Blueprint $table): void {
                $table->unsignedInteger('rid')->primary();
                $table->decimal('positive', 10, 2)->default(0);
                $table->decimal('negative', 10, 2)->default(0);
                $table->decimal('sorter', 10, 6)->default(0)->index();
                $table->decimal('rating', 4, 2)->default(0)->index();
                $table->unsignedInteger('total')->default(0)->index();
                $table->timestamp('updated_at')->nullable();
            });
        }

        if (Schema::hasTable('system_eventnames')) {
            foreach (self::SYSTEM_EVENTS as $eventName) {
                $exists = DB::table('system_eventnames')->where('name', $eventName)->exists();
                if (!$exists) {
                    DB::table('system_eventnames')->insert([
                        'name' => $eventName,
                        'service' => 6,
                        'groupname' => 'jReviews',
                    ]);
                }
            }
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('system_eventnames')) {
            DB::table('system_eventnames')
                ->where('groupname', 'jReviews')
                ->whereIn('name', self::SYSTEM_EVENTS)
                ->delete();
        }

        Schema::dropIfExists('jreviews_ratings');
        Schema::dropIfExists('jreviews');
    }
};
