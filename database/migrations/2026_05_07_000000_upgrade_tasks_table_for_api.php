<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            if (! Schema::hasColumn('tasks', 'user_id')) {
                $table->foreignId('user_id')->nullable()->after('id')->constrained()->nullOnDelete();
            }

            if (! Schema::hasColumn('tasks', 'status')) {
                $table->string('status', 30)->default('pending')->after('priority');
            }

            if (! Schema::hasColumn('tasks', 'due_at')) {
                $table->timestamp('due_at')->nullable()->after('status');
            }

            if (! Schema::hasColumn('tasks', 'completed_at')) {
                $table->timestamp('completed_at')->nullable()->after('due_at');
            }

            $table->index(['user_id', 'status']);
            $table->index(['user_id', 'due_at']);
        });
    }

    public function down(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            $table->dropIndex(['user_id', 'status']);
            $table->dropIndex(['user_id', 'due_at']);

            if (Schema::hasColumn('tasks', 'user_id')) {
                $table->dropConstrainedForeignId('user_id');
            }

            $table->dropColumn(['status', 'due_at', 'completed_at']);
        });
    }
};
