<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['admin', 'student'])->default('student')->after('password');
            $table->string('student_code')->unique()->nullable()->after('role');
            $table->string('phone')->nullable()->after('student_code');
            $table->string('avatar')->nullable()->after('phone');
            $table->unsignedTinyInteger('max_credits')->default(18)->after('avatar');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'student_code', 'phone', 'avatar', 'max_credits']);
        });
    }
};
