<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('profiles', function (Blueprint $table): void {
            if (! Schema::hasColumn('profiles', 'logo_text')) {
                $table->string('logo_text', 10)
                    ->nullable()
                    ->after('id');
            }

            if (! Schema::hasColumn('profiles', 'display_name')) {
                $table->string('display_name')
                    ->nullable()
                    ->after('full_name');
            }

            if (! Schema::hasColumn('profiles', 'role')) {
                $table->string('role')
                    ->nullable()
                    ->after('display_name');
            }
        });
    }

    public function down(): void
    {
        Schema::table('profiles', function (Blueprint $table): void {
            $columns = [];

            if (Schema::hasColumn('profiles', 'logo_text')) {
                $columns[] = 'logo_text';
            }

            if (Schema::hasColumn('profiles', 'display_name')) {
                $columns[] = 'display_name';
            }

            if (Schema::hasColumn('profiles', 'role')) {
                $columns[] = 'role';
            }

            if ($columns !== []) {
                $table->dropColumn($columns);
            }
        });
    }
};