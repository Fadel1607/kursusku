<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            if (! Schema::hasColumn('courses', 'cover_path')) {
                $table->string('cover_path')->nullable()->after('description');
            }
            if (! Schema::hasColumn('courses', 'icon_path')) {
                $table->string('icon_path')->nullable()->after('cover_path');
            }
            if (! Schema::hasColumn('courses', 'video_path')) {
                $table->string('video_path')->nullable()->after('icon_path');
            }
        });
    }

    public function down(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            $columns = array_values(array_filter(
                ['cover_path', 'icon_path', 'video_path'],
                fn (string $column) => Schema::hasColumn('courses', $column)
            ));

            if (! empty($columns)) {
                $table->dropColumn($columns);
            }
        });
    }
};
