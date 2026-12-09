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
        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'role')) {
                $table->enum('role', ['admin', 'hr', 'mahasiswa'])->default('mahasiswa')->after('password');
            }
            if (! Schema::hasColumn('users', 'status')) {
                $table->enum('status', ['pending', 'active', 'suspended'])->default('pending')->after('role');
            }
            if (! Schema::hasColumn('users', 'failed_logins')) {
                $table->unsignedSmallInteger('failed_logins')->default(0)->after('email_verified_at');
            }
            if (! Schema::hasColumn('users', 'locked_until')) {
                $table->timestamp('locked_until')->nullable()->after('failed_logins');
            }
            if (! Schema::hasColumn('users', 'two_factor_secret')) {
                $table->text('two_factor_secret')->nullable()->after('locked_until');
            }
            if (! Schema::hasColumn('users', 'two_factor_confirmed_at')) {
                $table->timestamp('two_factor_confirmed_at')->nullable()->after('two_factor_secret');
            }
            if (! Schema::hasColumn('users', 'two_factor_recovery_codes')) {
                $table->text('two_factor_recovery_codes')->nullable()->after('two_factor_confirmed_at');
            }
            if (! Schema::hasColumn('users', 'two_factor_last_timestamp')) {
                $table->unsignedBigInteger('two_factor_last_timestamp')->nullable()->after('two_factor_recovery_codes');
            }
            if (! Schema::hasColumn('users', 'password_changed_at')) {
                $table->timestamp('password_changed_at')->nullable()->after('two_factor_last_timestamp');
            }
            if (! Schema::hasColumn('users', 'last_login_at')) {
                $table->timestamp('last_login_at')->nullable()->after('password_changed_at');
            }
            if (! Schema::hasColumn('users', 'last_login_ip')) {
                $table->string('last_login_ip', 45)->nullable()->after('last_login_at');
            }
        });

        if (! Schema::hasIndex('users', 'users_role_status_index')) {
            Schema::table('users', fn (Blueprint $table) => $table->index(['role', 'status']));
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['role', 'status']);
            $table->dropColumn([
                'role',
                'status',
                'failed_logins',
                'locked_until',
                'two_factor_secret',
                'two_factor_confirmed_at',
                'two_factor_recovery_codes',
                'two_factor_last_timestamp',
                'password_changed_at',
                'last_login_at',
                'last_login_ip',
            ]);
        });
    }
};
