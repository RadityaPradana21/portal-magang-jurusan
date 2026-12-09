<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['admin', 'hr', 'mahasiswa'])->default('mahasiswa')->after('password');
            $table->enum('status', ['pending', 'active', 'suspended'])->default('active')->after('role');
            $table->smallInteger('failed_logins')->unsigned()->default(0);
            $table->timestamp('locked_until')->nullable();
            $table->text('two_factor_secret')->nullable();
            $table->timestamp('two_factor_confirmed_at')->nullable();
            $table->timestamp('password_changed_at')->nullable();
            $table->timestamp('last_login_at')->nullable();
            $table->string('last_login_ip', 45)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'role',
                'status',
                'failed_logins',
                'locked_until',
                'two_factor_secret',
                'two_factor_confirmed_at',
                'password_changed_at',
                'last_login_at',
                'last_login_ip',
            ]);
        });
    }
};
