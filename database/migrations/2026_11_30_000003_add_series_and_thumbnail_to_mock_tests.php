<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('mock_tests')) {
            Schema::table('mock_tests', function (Blueprint $table) {
                if (!Schema::hasColumn('mock_tests', 'parent_id')) {
                    $table->foreignId('parent_id')->nullable()->after('id')->constrained('mock_tests')->cascadeOnDelete();
                }
                if (!Schema::hasColumn('mock_tests', 'chapter_no')) {
                    $table->integer('chapter_no')->nullable()->after('parent_id');
                }
                if (!Schema::hasColumn('mock_tests', 'thumbnail_image')) {
                    $table->string('thumbnail_image')->nullable()->after('slug');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('mock_tests')) {
            Schema::table('mock_tests', function (Blueprint $table) {
                if (Schema::hasColumn('mock_tests', 'parent_id')) {
                    $table->dropForeign(['parent_id']);
                    $table->dropColumn('parent_id');
                }
                if (Schema::hasColumn('mock_tests', 'chapter_no')) {
                    $table->dropColumn('chapter_no');
                }
                if (Schema::hasColumn('mock_tests', 'thumbnail_image')) {
                    $table->dropColumn('thumbnail_image');
                }
            });
        }
    }
};
