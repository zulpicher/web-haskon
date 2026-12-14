<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            $table->text('completion_note')->nullable()->after('completed_at');
        });

        Schema::table('task_comments', function (Blueprint $table) {
            $table->boolean('is_system')->default(false)->after('comment');
        });
    }

    public function down(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            $table->dropColumn('completion_note');
        });

        Schema::table('task_comments', function (Blueprint $table) {
            $table->dropColumn('is_system');
        });
    }
};