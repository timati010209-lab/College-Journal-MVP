<?php

use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::transaction(function (): void {
            $students = DB::table('users')
                ->where('role', User::ROLE_STUDENT)
                ->orderBy('id')
                ->get(['id']);

            foreach ($students as $index => $student) {
                DB::table('users')
                    ->where('id', $student->id)
                    ->update(['login' => 'S'.str_pad((string) ($index + 1), 9, '0', STR_PAD_LEFT)]);
            }

            DB::table('users')
                ->where('role', User::ROLE_ADMIN)
                ->where(function ($query) {
                    $query->where('login', 'admin')
                        ->orWhere('login', 'Admin1')
                        ->orWhere('id', 1);
                })
                ->update(['login' => 'AdminDemo']);
        });
    }

    public function down(): void
    {
        DB::table('users')
            ->where('login', 'AdminDemo')
            ->update(['login' => 'admin']);
    }
};
