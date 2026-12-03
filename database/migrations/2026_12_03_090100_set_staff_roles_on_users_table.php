<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Role akhir: admin dan operator (role lama "user" menjadi operator)
        DB::table('users')->where('role', 'user')->update(['role' => 'operator']);

        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 20)->default('operator')->change();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 20)->default('user')->change();
        });
    }
};
