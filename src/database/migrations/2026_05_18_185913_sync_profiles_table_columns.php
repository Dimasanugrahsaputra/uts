<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('profiles')) {
            Schema::create('profiles', function (Blueprint $table) {
                $table->id();
                $table->string('full_name')->nullable();
                $table->string('headline')->nullable();
                $table->text('short_bio')->nullable();
                $table->text('about')->nullable();
                $table->string('email')->nullable();
                $table->string('phone')->nullable();
                $table->string('location')->nullable();
                $table->string('github_url')->nullable();
                $table->string('instagram_url')->nullable();
                $table->string('avatar_path')->nullable();
                $table->timestamps();
            });

            return;
        }

        Schema::table('profiles', function (Blueprint $table) {
            if (! Schema::hasColumn('profiles', 'full_name')) {
                $table->string('full_name')->nullable();
            }

            if (! Schema::hasColumn('profiles', 'headline')) {
                $table->string('headline')->nullable();
            }

            if (! Schema::hasColumn('profiles', 'short_bio')) {
                $table->text('short_bio')->nullable();
            }

            if (! Schema::hasColumn('profiles', 'about')) {
                $table->text('about')->nullable();
            }

            if (! Schema::hasColumn('profiles', 'email')) {
                $table->string('email')->nullable();
            }

            if (! Schema::hasColumn('profiles', 'phone')) {
                $table->string('phone')->nullable();
            }

            if (! Schema::hasColumn('profiles', 'location')) {
                $table->string('location')->nullable();
            }

            if (! Schema::hasColumn('profiles', 'github_url')) {
                $table->string('github_url')->nullable();
            }

            if (! Schema::hasColumn('profiles', 'instagram_url')) {
                $table->string('instagram_url')->nullable();
            }

            if (! Schema::hasColumn('profiles', 'avatar_path')) {
                $table->string('avatar_path')->nullable();
            }

            if (! Schema::hasColumn('profiles', 'created_at')) {
                $table->timestamp('created_at')->nullable();
            }

            if (! Schema::hasColumn('profiles', 'updated_at')) {
                $table->timestamp('updated_at')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('profiles', function (Blueprint $table) {
            $columns = [
                'full_name',
                'headline',
                'short_bio',
                'about',
                'email',
                'phone',
                'location',
                'github_url',
                'instagram_url',
                'avatar_path',
            ];

            foreach ($columns as $column) {
                if (Schema::hasColumn('profiles', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
