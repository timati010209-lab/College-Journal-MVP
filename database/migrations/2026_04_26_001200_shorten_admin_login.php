<?php

use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('users')
            ->where('role', User::ROLE_ADMIN)
            ->whereIn('login', ['admin', 'AdminTimur', 'Admin1'])
            ->update(['login' => 'AdminDemo']);
    }

    public function down(): void
    {
        DB::table('users')
            ->where('login', 'AdminDemo')
            ->update(['login' => 'AdminTimur']);
    }
};
