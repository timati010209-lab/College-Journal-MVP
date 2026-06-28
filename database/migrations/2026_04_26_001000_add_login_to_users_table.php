<?php

use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('users', 'login')) {
            return;
        }

        Schema::table('users', function (Blueprint $table) {
            $table->string('login')->nullable()->after('full_name');
        });

        DB::table('users')
            ->orderBy('id')
            ->get()
            ->each(function (object $user): void {
                DB::table('users')
                    ->where('id', $user->id)
                    ->update(['login' => $this->loginFor($user)]);
            });

        Schema::table('users', function (Blueprint $table) {
            $table->unique('login');
        });

        if (DB::connection()->getDriverName() === 'mysql') {
            DB::statement('alter table users modify login varchar(255) not null');
            DB::statement('alter table users modify email varchar(255) null');
        }

        if (DB::connection()->getDriverName() === 'pgsql') {
            DB::statement('alter table users alter column login set not null');
            DB::statement('alter table users alter column email drop not null');
        }
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'login')) {
                $table->dropUnique(['login']);
                $table->dropColumn('login');
            }
        });
    }

    private function loginFor(object $user): string
    {
        return match ($user->email) {
            'admin@college.local' => 'AdminDemo',
            'teacher@college.local' => 'MIvanova',
            'student1@college.local' => 'S000000001',
            'student2@college.local' => 'S000000002',
            'student3@college.local' => 'S000000003',
            default => $this->fallbackLogin($user),
        };
    }

    private function fallbackLogin(object $user): string
    {
        if ($user->role === User::ROLE_STUDENT) {
            return 'S'.str_pad((string) $user->id, 9, '0', STR_PAD_LEFT);
        }

        if ($user->role === User::ROLE_TEACHER) {
            return 'Teacher'.$user->id;
        }

        return 'A'.$user->id;
    }
};
