<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('skills', function (Blueprint $table) {
            if (! Schema::hasColumn('skills', 'name')) {
                $table->string('name')->after('id');
            }

            if (! Schema::hasColumn('skills', 'description')) {
                $table->text('description')->nullable()->after('name');
            }
        });

        Schema::table('projects', function (Blueprint $table) {
            if (! Schema::hasColumn('projects', 'title')) {
                $table->string('title')->after('id');
            }

            if (! Schema::hasColumn('projects', 'description')) {
                $table->text('description')->nullable()->after('title');
            }

            if (! Schema::hasColumn('projects', 'link')) {
                $table->string('link')->nullable()->after('description');
            }
        });

        Schema::table('project_progress', function (Blueprint $table) {
            if (! Schema::hasColumn('project_progress', 'title')) {
                $table->string('title')->after('id');
            }

            if (! Schema::hasColumn('project_progress', 'percentage')) {
                $table->unsignedTinyInteger('percentage')->default(0)->after('title');
            }

            if (! Schema::hasColumn('project_progress', 'description')) {
                $table->text('description')->nullable()->after('percentage');
            }
        });

        Schema::table('contacts', function (Blueprint $table) {
            if (! Schema::hasColumn('contacts', 'name')) {
                $table->string('name')->after('id');
            }

            if (! Schema::hasColumn('contacts', 'email')) {
                $table->string('email')->after('name');
            }

            if (! Schema::hasColumn('contacts', 'message')) {
                $table->text('message')->after('email');
            }
        });
    }

    public function down(): void
    {
        Schema::table('skills', function (Blueprint $table) {
            if (Schema::hasColumn('skills', 'name')) {
                $table->dropColumn('name');
            }

            if (Schema::hasColumn('skills', 'description')) {
                $table->dropColumn('description');
            }
        });

        Schema::table('projects', function (Blueprint $table) {
            if (Schema::hasColumn('projects', 'title')) {
                $table->dropColumn('title');
            }

            if (Schema::hasColumn('projects', 'description')) {
                $table->dropColumn('description');
            }

            if (Schema::hasColumn('projects', 'link')) {
                $table->dropColumn('link');
            }
        });

        Schema::table('project_progress', function (Blueprint $table) {
            if (Schema::hasColumn('project_progress', 'title')) {
                $table->dropColumn('title');
            }

            if (Schema::hasColumn('project_progress', 'percentage')) {
                $table->dropColumn('percentage');
            }

            if (Schema::hasColumn('project_progress', 'description')) {
                $table->dropColumn('description');
            }
        });

        Schema::table('contacts', function (Blueprint $table) {
            if (Schema::hasColumn('contacts', 'name')) {
                $table->dropColumn('name');
            }

            if (Schema::hasColumn('contacts', 'email')) {
                $table->dropColumn('email');
            }

            if (Schema::hasColumn('contacts', 'message')) {
                $table->dropColumn('message');
            }
        });
    }
};
