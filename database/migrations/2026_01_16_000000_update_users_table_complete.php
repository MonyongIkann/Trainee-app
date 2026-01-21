<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
       
        if (Schema::hasTable('users')) {
            Schema::table('users', function (Blueprint $table) {
                
                if (!Schema::hasColumn('users', 'password')) {
                    $table->string('password')->nullable()->after('email');
                }
                
                
                if (!Schema::hasColumn('users', 'email_verified_at')) {
                    $table->timestamp('email_verified_at')->nullable()->after('password');
                }
                
                
                if (!Schema::hasColumn('users', 'remember_token')) {
                    $table->rememberToken()->nullable()->after('email_verified_at');
                }
                
                
                if (!Schema::hasColumn('users', 'role')) {
                    $table->enum('role', ['admin', 'user'])->default('user')->after('remember_token');
                }
                
                
                if (!Schema::hasColumn('users', 'username')) {
                    $table->string('username')->unique()->nullable()->after('role');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('users')) {
            Schema::table('users', function (Blueprint $table) {
                if (Schema::hasColumn('users', 'password')) {
                    $table->dropColumn('password');
                }
                if (Schema::hasColumn('users', 'email_verified_at')) {
                    $table->dropColumn('email_verified_at');
                }
                if (Schema::hasColumn('users', 'remember_token')) {
                    $table->dropColumn('remember_token');
                }
                if (Schema::hasColumn('users', 'role')) {
                    $table->dropColumn('role');
                }
                if (Schema::hasColumn('users', 'username')) {
                    $table->dropColumn('username');
                }
            });
        }
    }
};
