<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('trainee_tasks')) {
            Schema::table('trainee_tasks', function (Blueprint $table) {
                if (!Schema::hasColumn('trainee_tasks', 'is_confirmed')) {
                    $table->boolean('is_confirmed')->default(false)->after('status');
                }
                if (!Schema::hasColumn('trainee_tasks', 'confirmed_at')) {
                    $table->timestamp('confirmed_at')->nullable()->after('is_confirmed');
                }
            });
        }
    }

    
    public function down(): void
    {
        if (Schema::hasTable('trainee_tasks')) {
            Schema::table('trainee_tasks', function (Blueprint $table) {
                if (Schema::hasColumn('trainee_tasks', 'is_confirmed')) {
                    $table->dropColumn('is_confirmed');
                }
                if (Schema::hasColumn('trainee_tasks', 'confirmed_at')) {
                    $table->dropColumn('confirmed_at');
                }
            });
        }
    }
};
